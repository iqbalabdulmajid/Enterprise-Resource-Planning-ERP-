<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Models\Journal;
use App\Modules\Finance\Models\BankReconciliation;
use App\Modules\Finance\Models\BankReconciliationItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BankReconciliationTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $financeUser;
    private Coa $bankCoa;
    private Coa $equityCoa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create(['role' => 'admin']);
        $this->financeUser = User::factory()->create(['role' => 'finance']);

        // Create asset account (Bank) and equity account (Modal)
        $this->bankCoa = Coa::create([
            'code' => '1102',
            'name' => 'Bank Mandiri',
            'type' => 'asset',
            'status' => 'active',
        ]);

        $this->equityCoa = Coa::create([
            'code' => '3101',
            'name' => 'Modal Pemilik',
            'type' => 'equity',
            'status' => 'active',
        ]);
    }

    /**
     * Test index page access.
     */
    public function test_can_access_bank_reconciliation_index(): void
    {
        $response = $this->actingAs($this->financeUser)
            ->get(route('finance.bank-reconciliations.index'));

        $response->assertOk();
    }

    /**
     * Test full bank reconciliation creation, draft updating, and completion workflow.
     */
    public function test_bank_reconciliation_workflow(): void
    {
        // 1. Create journal entries to establish ledger balance (total debit = 10,000,000)
        $j1 = Journal::create(['number' => 'JV-01', 'date' => '2026-05-15', 'status' => 'posted']);
        $j1->items()->createMany([
            ['coa_id' => $this->bankCoa->id, 'debit' => 10000000, 'credit' => 0],
            ['coa_id' => $this->equityCoa->id, 'debit' => 0, 'credit' => 10000000],
        ]);

        // 2. Initialize a draft bank reconciliation
        // Target bank statement ending balance = 10,000,000
        $payload = [
            'coa_id' => $this->bankCoa->id,
            'statement_date' => '2026-05-20',
            'statement_balance' => 10000000.00,
            'notes' => 'Rekonsiliasi Mei 2026',
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.bank-reconciliations.store'), $payload);

        $this->assertDatabaseHas('finance_bank_reconciliations', [
            'coa_id' => $this->bankCoa->id,
            'statement_balance' => 10000000.00,
            'ledger_balance' => 10000000.00,
            'difference' => 0.00, // statement balance (10M) - cleared balance (10M) = 0
            'status' => 'draft',
        ]);

        $reconciliation = BankReconciliation::firstOrFail();
        $this->assertCount(1, $reconciliation->items);

        // 3. Test that updating notes and toggling items works
        // Let's untick the item (set is_cleared = false)
        // Cleared balance should become 0, difference should become 10,000,000
        $item = $reconciliation->items->first();
        $updatePayload = [
            'notes' => 'Updated notes',
            'cleared_items' => [], // empty array means nothing is checked
        ];

        $response = $this->actingAs($this->financeUser)
            ->put(route('finance.bank-reconciliations.update', $reconciliation), $updatePayload);

        $response->assertRedirect(route('finance.bank-reconciliations.show', $reconciliation));
        $this->assertDatabaseHas('finance_bank_reconciliations', [
            'id' => $reconciliation->id,
            'difference' => 10000000.00,
            'notes' => 'Updated notes',
        ]);

        $this->assertDatabaseHas('finance_bank_reconciliation_items', [
            'id' => $item->id,
            'is_cleared' => false,
        ]);

        // 4. Try to complete the reconciliation (should fail because difference is not 0)
        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.bank-reconciliations.complete', $reconciliation));

        $response->assertRedirect(route('finance.bank-reconciliations.show', $reconciliation));
        $response->assertSessionHas('error');
        $this->assertEquals('draft', $reconciliation->fresh()->status);

        // 5. Retick the item (set is_cleared = true) so difference goes back to 0
        $updatePayload = [
            'notes' => 'Final notes',
            'cleared_items' => [$item->id], // tick the item
        ];

        $this->actingAs($this->financeUser)
            ->put(route('finance.bank-reconciliations.update', $reconciliation), $updatePayload);

        $this->assertEquals(0.00, (float)$reconciliation->fresh()->difference);

        // 6. Complete the reconciliation (should succeed now)
        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.bank-reconciliations.complete', $reconciliation));

        $response->assertRedirect(route('finance.bank-reconciliations.index'));
        $response->assertSessionHas('success');
        $this->assertEquals('completed', $reconciliation->fresh()->status);
    }
}

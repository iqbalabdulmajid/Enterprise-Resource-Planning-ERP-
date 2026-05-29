<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Models\Journal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinanceFlowTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $financeUser;
    private User $salesUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create(['role' => 'admin']);
        $this->financeUser = User::factory()->create(['role' => 'finance']);
        $this->salesUser = User::factory()->create(['role' => 'sales']);
    }

    /**
     * Test role-based access control to finance routes.
     */
    public function test_access_is_restricted_by_role(): void
    {
        // Admin and Finance roles should access COA list successfully
        $this->actingAs($this->adminUser)->get(route('finance.coas.index'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('finance.coas.index'))->assertOk();

        // Unauthorized roles (like sales) should be forbidden (403)
        $this->actingAs($this->salesUser)->get(route('finance.coas.index'))->assertStatus(403);
    }

    /**
     * Test Chart of Accounts CRUD operations.
     */
    public function test_coa_crud_flow(): void
    {
        // 1. Create COA
        $payload = [
            'code' => '1101',
            'name' => 'Kas Besar',
            'type' => 'asset',
            'status' => 'active',
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.coas.store'), $payload);

        $response->assertRedirect(route('finance.coas.index'));
        $this->assertDatabaseHas('finance_coas', [
            'code' => '1101',
            'name' => 'Kas Besar',
            'type' => 'asset',
        ]);

        $coa = Coa::where('code', '1101')->firstOrFail();

        // 2. Update COA
        $updatePayload = [
            'code' => '1101-UPD',
            'name' => 'Kas Besar Updated',
            'type' => 'asset',
            'status' => 'active',
        ];

        $response = $this->actingAs($this->financeUser)
            ->put(route('finance.coas.update', $coa), $updatePayload);

        $response->assertRedirect(route('finance.coas.index'));
        $this->assertDatabaseHas('finance_coas', [
            'id' => $coa->id,
            'code' => '1101-UPD',
            'name' => 'Kas Besar Updated',
        ]);

        // 3. Delete COA (should succeed since no children or transactions exist)
        $response = $this->actingAs($this->financeUser)
            ->delete(route('finance.coas.destroy', $coa));

        $response->assertRedirect(route('finance.coas.index'));
        $this->assertDatabaseMissing('finance_coas', ['id' => $coa->id]);
    }

    /**
     * Test that we cannot delete COA if it has sub-accounts or transactions.
     */
    public function test_coa_deletion_restrictions(): void
    {
        // Create parent and child accounts
        $parent = Coa::create([
            'code' => '1000',
            'name' => 'Aset Lancar',
            'type' => 'asset',
            'status' => 'active',
        ]);

        $child = Coa::create([
            'code' => '1101',
            'name' => 'Kas Utama',
            'type' => 'asset',
            'parent_id' => $parent->id,
            'status' => 'active',
        ]);

        // Trying to delete parent should fail and redirect with error
        $response = $this->actingAs($this->financeUser)
            ->delete(route('finance.coas.destroy', $parent));

        $response->assertRedirect(route('finance.coas.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('finance_coas', ['id' => $parent->id]);

        // Now post a transaction to child account
        $equity = Coa::create([
            'code' => '3101',
            'name' => 'Modal',
            'type' => 'equity',
            'status' => 'active',
        ]);

        $journal = Journal::create([
            'number' => 'JV-TEST-001',
            'date' => '2026-05-29',
            'description' => 'Modal Awal',
            'status' => 'posted',
        ]);

        $journal->items()->createMany([
            ['coa_id' => $child->id, 'debit' => 10000, 'credit' => 0],
            ['coa_id' => $equity->id, 'debit' => 0, 'credit' => 10000],
        ]);

        // Trying to delete child account should fail now due to transaction history
        $response = $this->actingAs($this->financeUser)
            ->delete(route('finance.coas.destroy', $child));

        $response->assertRedirect(route('finance.coas.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('finance_coas', ['id' => $child->id]);
    }

    /**
     * Test dynamic Double-Entry Journal Entry creation.
     */
    public function test_journal_creation_double_entry(): void
    {
        $kas = Coa::create([
            'code' => '1101',
            'name' => 'Kas',
            'type' => 'asset',
            'status' => 'active',
        ]);

        $modal = Coa::create([
            'code' => '3101',
            'name' => 'Modal',
            'type' => 'equity',
            'status' => 'active',
        ]);

        // 1. Valid Balanced Journal Entry (Debit = Credit)
        $validPayload = [
            'date' => '2026-05-29',
            'description' => 'Setoran Modal Pemilik',
            'items' => [
                ['coa_id' => $kas->id, 'debit' => 50000000, 'credit' => 0],
                ['coa_id' => $modal->id, 'debit' => 0, 'credit' => 50000000],
            ],
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.journals.store'), $validPayload);

        $response->assertRedirect(route('finance.journals.index'));
        $this->assertDatabaseHas('finance_journals', [
            'description' => 'Setoran Modal Pemilik',
        ]);
        $this->assertDatabaseHas('finance_journal_items', [
            'coa_id' => $kas->id,
            'debit' => 50000000.00,
            'credit' => 0.00,
        ]);

        // 2. Invalid Unbalanced Journal Entry (Debit != Credit)
        $unbalancedPayload = [
            'date' => '2026-05-29',
            'description' => 'Setoran Modal Pemilik Unbalanced',
            'items' => [
                ['coa_id' => $kas->id, 'debit' => 50000000, 'credit' => 0],
                ['coa_id' => $modal->id, 'debit' => 0, 'credit' => 45000000], // mismatch
            ],
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.journals.store'), $unbalancedPayload);

        $response->assertSessionHasErrors(['items']);
        $this->assertDatabaseMissing('finance_journals', [
            'description' => 'Setoran Modal Pemilik Unbalanced',
        ]);
    }

    /**
     * Test Ledger calculations for asset and liability type accounts.
     */
    public function test_ledger_balance_calculations(): void
    {
        $kas = Coa::create([
            'code' => '1101',
            'name' => 'Kas Utama',
            'type' => 'asset', // Asset: debit increases, credit decreases
            'status' => 'active',
        ]);

        $modal = Coa::create([
            'code' => '3101',
            'name' => 'Modal Pemilik',
            'type' => 'equity', // Equity: credit increases, debit decreases
            'status' => 'active',
        ]);

        $beban = Coa::create([
            'code' => '5201',
            'name' => 'Beban Listrik',
            'type' => 'expense', // Expense: debit increases, credit decreases
            'status' => 'active',
        ]);

        // Journal 1: Owner injects capital (Rp 10.000.000)
        // Kas (Debit 10.000.000), Modal (Credit 10.000.000)
        $j1 = Journal::create(['number' => 'JV-01', 'date' => '2026-05-01', 'status' => 'posted']);
        $j1->items()->createMany([
            ['coa_id' => $kas->id, 'debit' => 10000000, 'credit' => 0],
            ['coa_id' => $modal->id, 'debit' => 0, 'credit' => 10000000],
        ]);

        // Journal 2: Paying internet expense (Rp 500.000)
        // Beban (Debit 500.000), Kas (Credit 500.000)
        $j2 = Journal::create(['number' => 'JV-02', 'date' => '2026-05-02', 'status' => 'posted']);
        $j2->items()->createMany([
            ['coa_id' => $beban->id, 'debit' => 500000, 'credit' => 0],
            ['coa_id' => $kas->id, 'debit' => 0, 'credit' => 500000],
        ]);

        $journalService = app(\App\Modules\Finance\Services\JournalService::class);

        // Fetch ledger for Kas (Asset)
        // Balance = +10M (debit) - 500k (credit) = 9.5M
        $kasLedger = $journalService->getLedgerForCoa($kas);
        $this->assertEquals(9500000.00, $kasLedger['ending_balance']);
        $this->assertTrue($kasLedger['is_debit_balance']);

        // Fetch ledger for Modal (Equity)
        // Balance = +10M (credit)
        $modalLedger = $journalService->getLedgerForCoa($modal);
        $this->assertEquals(10000000.00, $modalLedger['ending_balance']);
        $this->assertFalse($modalLedger['is_debit_balance']);
    }
}

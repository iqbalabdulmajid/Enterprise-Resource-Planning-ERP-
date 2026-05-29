<?php

namespace Tests\Feature;

use App\Models\User;
use App\Modules\Finance\Models\Coa;
use App\Modules\Finance\Models\Journal;
use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Supplier;
use App\Modules\Procurement\Models\VendorBill;
use App\Modules\Sales\Models\Invoice;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FinancePaymentsTest extends TestCase
{
    use RefreshDatabase;

    private User $adminUser;
    private User $financeUser;
    private User $salesUser;

    private Coa $cashAccount;
    private Coa $piutangCoa;
    private Coa $hutangCoa;

    private Customer $customer;
    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create(['role' => 'admin']);
        $this->financeUser = User::factory()->create(['role' => 'finance']);
        $this->salesUser = User::factory()->create(['role' => 'sales']);

        // Set up COA accounts
        $this->cashAccount = Coa::create([
            'code' => '1101',
            'name' => 'Kas Utama',
            'type' => 'asset',
            'status' => 'active',
        ]);

        $this->piutangCoa = Coa::create([
            'code' => '1201',
            'name' => 'Piutang Dagang',
            'type' => 'asset',
            'status' => 'active',
        ]);

        $this->hutangCoa = Coa::create([
            'code' => '2101',
            'name' => 'Hutang Usaha',
            'type' => 'liability',
            'status' => 'active',
        ]);

        // Set up Master Customer & Supplier
        $this->customer = Customer::create([
            'code' => 'CUST-001',
            'name' => 'Customer A',
            'status' => 'active',
        ]);

        $this->supplier = Supplier::create([
            'code' => 'SUPP-001',
            'name' => 'Supplier A',
            'status' => 'active',
        ]);
    }

    /**
     * Test role protection for receivables and payables endpoints.
     */
    public function test_payments_access_is_restricted_by_role(): void
    {
        $this->actingAs($this->adminUser)->get(route('finance.receivables.index'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('finance.receivables.index'))->assertOk();
        $this->actingAs($this->salesUser)->get(route('finance.receivables.index'))->assertOk();

        $this->actingAs($this->adminUser)->get(route('finance.payables.index'))->assertOk();
        $this->actingAs($this->financeUser)->get(route('finance.payables.index'))->assertOk();
        $this->actingAs($this->salesUser)->get(route('finance.payables.index'))->assertStatus(403);
    }

    /**
     * Test customer receivable payment flow (partial & full).
     */
    public function test_receivable_payment_processing(): void
    {
        // 1. Create a Sales Invoice of Rp 1.000.000
        $invoice = Invoice::create([
            'number' => 'INV-TEST-01',
            'customer_id' => $this->customer->id,
            'date' => '2026-05-29',
            'due_date' => '2026-06-29',
            'status' => 'unpaid',
            'subtotal' => 1000000.00,
            'tax_amount' => 0.00,
            'total_amount' => 1000000.00,
        ]);

        // 2. Perform a partial payment of Rp 400.000
        $partialPayload = [
            'date' => '2026-05-30',
            'coa_id' => $this->cashAccount->id,
            'amount' => 400000.00,
            'description' => 'Cicilan pertama',
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.receivables.store', $invoice), $partialPayload);

        $response->assertRedirect(route('finance.receivables.index'));
        $response->assertSessionHasNoErrors();

        // Assert invoice status is now partial
        $invoice->refresh();
        $this->assertEquals('partial', $invoice->status);

        // Assert journal entry created
        $this->assertDatabaseHas('finance_journals', [
            'reference_type' => 'sales_invoice_payment',
            'reference_id' => $invoice->id,
            'description' => 'Cicilan pertama',
        ]);
        $journal = Journal::where('reference_type', 'sales_invoice_payment')->where('reference_id', $invoice->id)->firstOrFail();
        $this->assertDatabaseHas('finance_journal_items', [
            'journal_id' => $journal->id,
            'coa_id' => $this->cashAccount->id,
            'debit' => 400000.00,
            'credit' => 0.00,
        ]);
        $this->assertDatabaseHas('finance_journal_items', [
            'journal_id' => $journal->id,
            'coa_id' => $this->piutangCoa->id,
            'debit' => 0.00,
            'credit' => 400000.00,
        ]);

        // 3. Try to pay more than the remaining Rp 600.000 (e.g. Rp 700.000) - should fail validation
        $excessPayload = [
            'date' => '2026-05-31',
            'coa_id' => $this->cashAccount->id,
            'amount' => 700000.00,
            'description' => 'Bayar lebih',
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.receivables.store', $invoice), $excessPayload);

        $response->assertSessionHasErrors(['amount']);

        // 4. Pay exactly the remaining Rp 600.000 - should succeed and mark invoice as paid
        $finalPayload = [
            'date' => '2026-05-31',
            'coa_id' => $this->cashAccount->id,
            'amount' => 600000.00,
            'description' => 'Pelunasan invoice',
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.receivables.store', $invoice), $finalPayload);

        $response->assertRedirect(route('finance.receivables.index'));
        $invoice->refresh();
        $this->assertEquals('paid', $invoice->status);
    }

    /**
     * Test supplier bill payment flow (partial & full).
     */
    public function test_payable_payment_processing(): void
    {
        // 1. Create a Vendor Bill of Rp 1.500.000
        $bill = VendorBill::create([
            'number' => 'BILL-TEST-01',
            'supplier_id' => $this->supplier->id,
            'date' => '2026-05-29',
            'due_date' => '2026-06-29',
            'status' => 'unpaid',
            'subtotal' => 1500000.00,
            'tax_amount' => 0.00,
            'total_amount' => 1500000.00,
        ]);

        // 2. Perform a partial payment of Rp 1.000.000
        $partialPayload = [
            'date' => '2026-05-30',
            'coa_id' => $this->cashAccount->id,
            'amount' => 1000000.00,
            'description' => 'Cicilan supplier',
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.payables.store', $bill), $partialPayload);

        $response->assertRedirect(route('finance.payables.index'));
        $response->assertSessionHasNoErrors();

        // Assert bill status is now partial
        $bill->refresh();
        $this->assertEquals('partial', $bill->status);

        // Assert journal entry created
        $this->assertDatabaseHas('finance_journals', [
            'reference_type' => 'vendor_bill_payment',
            'reference_id' => $bill->id,
            'description' => 'Cicilan supplier',
        ]);
        $journal = Journal::where('reference_type', 'vendor_bill_payment')->where('reference_id', $bill->id)->firstOrFail();
        $this->assertDatabaseHas('finance_journal_items', [
            'journal_id' => $journal->id,
            'coa_id' => $this->hutangCoa->id,
            'debit' => 1000000.00,
            'credit' => 0.00,
        ]);
        $this->assertDatabaseHas('finance_journal_items', [
            'journal_id' => $journal->id,
            'coa_id' => $this->cashAccount->id,
            'debit' => 0.00,
            'credit' => 1000000.00,
        ]);

        // 3. Try to pay more than the remaining Rp 500.000 (e.g. Rp 600.000) - should fail validation
        $excessPayload = [
            'date' => '2026-05-31',
            'coa_id' => $this->cashAccount->id,
            'amount' => 600000.00,
            'description' => 'Bayar lebih',
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.payables.store', $bill), $excessPayload);

        $response->assertSessionHasErrors(['amount']);

        // 4. Pay exactly the remaining Rp 500.000 - should succeed and mark bill as paid
        $finalPayload = [
            'date' => '2026-05-31',
            'coa_id' => $this->cashAccount->id,
            'amount' => 500000.00,
            'description' => 'Pelunasan bill',
        ];

        $response = $this->actingAs($this->financeUser)
            ->post(route('finance.payables.store', $bill), $finalPayload);

        $response->assertRedirect(route('finance.payables.index'));
        $bill->refresh();
        $this->assertEquals('paid', $bill->status);
    }
}

<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Product;
use App\Modules\Sales\Models\Quotation;
use App\Modules\Sales\Models\SalesOrder;
use App\Modules\Sales\Models\Invoice;
use Illuminate\Database\Seeder;

class SalesTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customer = Customer::query()->where('code', 'CUST-001')->first();
        $productA = Product::query()->where('code', 'PRD-001')->first();
        $productB = Product::query()->where('code', 'PRD-002')->first();

        if (!$customer || !$productA || !$productB) {
            return;
        }

        // 1. Quotation
        $quotation = Quotation::query()->updateOrCreate(
            ['number' => 'QT-20260401-0001'],
            [
                'customer_id' => $customer->id,
                'date' => '2026-04-01',
                'expiry_date' => '2026-04-15',
                'status' => 'accepted',
                'subtotal' => 115000,
                'tax_amount' => 12650,
                'total_amount' => 127650,
                'description' => 'Penawaran harga untuk PT Maju Bersama.',
            ]
        );

        $quotation->items()->updateOrCreate(
            ['product_id' => $productA->id],
            [
                'qty' => 1,
                'price' => 15000,
                'tax_rate' => 11.00,
                'tax_amount' => 1650,
                'subtotal' => 15000,
            ]
        );

        $quotation->items()->updateOrCreate(
            ['product_id' => $productB->id],
            [
                'qty' => 2,
                'price' => 50000,
                'tax_rate' => 11.00,
                'tax_amount' => 11000,
                'subtotal' => 100000,
            ]
        );

        // 2. Sales Order
        $salesOrder = SalesOrder::query()->updateOrCreate(
            ['number' => 'SO-20260402-0001'],
            [
                'sales_quotation_id' => $quotation->id,
                'customer_id' => $customer->id,
                'date' => '2026-04-02',
                'status' => 'approved',
                'subtotal' => 115000,
                'tax_amount' => 12650,
                'total_amount' => 127650,
                'description' => 'Pesanan dikonversi dari penawaran QT-20260401-0001.',
            ]
        );

        $salesOrder->items()->updateOrCreate(
            ['product_id' => $productA->id],
            [
                'qty' => 1,
                'price' => 15000,
                'tax_rate' => 11.00,
                'tax_amount' => 1650,
                'subtotal' => 15000,
            ]
        );

        $salesOrder->items()->updateOrCreate(
            ['product_id' => $productB->id],
            [
                'qty' => 2,
                'price' => 50000,
                'tax_rate' => 11.00,
                'tax_amount' => 11000,
                'subtotal' => 100000,
            ]
        );

        // 3. Invoice
        $invoice = Invoice::query()->updateOrCreate(
            ['number' => 'INV-20260403-0001'],
            [
                'sales_order_id' => $salesOrder->id,
                'customer_id' => $customer->id,
                'date' => '2026-04-03',
                'due_date' => '2026-05-03',
                'status' => 'unpaid',
                'subtotal' => 115000,
                'tax_amount' => 12650,
                'total_amount' => 127650,
                'description' => 'Faktur penagihan untuk pesanan SO-20260402-0001.',
            ]
        );

        $invoice->items()->updateOrCreate(
            ['product_id' => $productA->id],
            [
                'qty' => 1,
                'price' => 15000,
                'tax_rate' => 11.00,
                'tax_amount' => 1650,
                'subtotal' => 15000,
            ]
        );

        $invoice->items()->updateOrCreate(
            ['product_id' => $productB->id],
            [
                'qty' => 2,
                'price' => 50000,
                'tax_rate' => 11.00,
                'tax_amount' => 11000,
                'subtotal' => 100000,
            ]
        );
    }
}

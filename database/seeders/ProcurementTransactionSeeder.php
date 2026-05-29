<?php

namespace Database\Seeders;

use App\Modules\Master\Models\Supplier;
use App\Modules\Master\Models\Product;
use App\Modules\Procurement\Models\PurchaseRequest;
use App\Modules\Procurement\Models\Rfq;
use App\Modules\Procurement\Models\PurchaseOrder;
use App\Modules\Procurement\Models\GoodsReceipt;
use App\Modules\Procurement\Models\VendorBill;
use Illuminate\Database\Seeder;

class ProcurementTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $supplier = Supplier::query()->where('code', 'SUP-001')->first();
        $productA = Product::query()->where('code', 'PRD-001')->first();
        $productB = Product::query()->where('code', 'PRD-002')->first();

        if (!$supplier || !$productA || !$productB) {
            return;
        }

        // 1. Purchase Request
        $pr = PurchaseRequest::query()->updateOrCreate(
            ['number' => 'PR-20260401-0001'],
            [
                'date' => '2026-04-01',
                'status' => 'approved',
                'description' => 'Permintaan pembelian bahan baku produksi.',
            ]
        );

        $pr->items()->updateOrCreate(
            ['product_id' => $productA->id],
            [
                'qty' => 10,
                'description' => 'Untuk cadangan stok kertas A4.',
            ]
        );

        $pr->items()->updateOrCreate(
            ['product_id' => $productB->id],
            [
                'qty' => 20,
                'description' => 'Bahan utama produk baru.',
            ]
        );

        // 2. RFQ
        $rfq = Rfq::query()->updateOrCreate(
            ['number' => 'RFQ-20260402-0001'],
            [
                'procurement_request_id' => $pr->id,
                'date' => '2026-04-02',
                'status' => 'completed',
                'description' => 'RFQ untuk PT Sumber Makmur terkait PR-20260401-0001.',
            ]
        );

        $rfq->items()->updateOrCreate(
            ['product_id' => $productA->id],
            ['qty' => 10]
        );

        $rfq->items()->updateOrCreate(
            ['product_id' => $productB->id],
            ['qty' => 20]
        );

        // 3. Purchase Order
        $po = PurchaseOrder::query()->updateOrCreate(
            ['number' => 'PO-20260403-0001'],
            [
                'procurement_request_id' => $pr->id,
                'procurement_rfq_id' => $rfq->id,
                'supplier_id' => $supplier->id,
                'date' => '2026-04-03',
                'status' => 'approved',
                'subtotal' => 1150000,
                'tax_amount' => 126500,
                'total_amount' => 1276500,
                'description' => 'Pesanan resmi dikonversi dari RFQ-20260402-0001.',
            ]
        );

        // For PO, price is $product->price. We'll use 15,000 and 50,000 for productA & productB.
        $po->items()->updateOrCreate(
            ['product_id' => $productA->id],
            [
                'qty' => 10,
                'price' => 15000,
                'tax_rate' => 11.00,
                'tax_amount' => 16500,
                'subtotal' => 150000,
            ]
        );

        $po->items()->updateOrCreate(
            ['product_id' => $productB->id],
            [
                'qty' => 20,
                'price' => 50000,
                'tax_rate' => 11.00,
                'tax_amount' => 110000,
                'subtotal' => 1000000,
            ]
        );

        // 4. Goods Receipt
        $gr = GoodsReceipt::query()->updateOrCreate(
            ['number' => 'GR-20260404-0001'],
            [
                'purchase_order_id' => $po->id,
                'date' => '2026-04-04',
                'status' => 'completed',
                'description' => 'Penerimaan barang dari PO-20260403-0001.',
            ]
        );

        $gr->items()->updateOrCreate(
            ['product_id' => $productA->id],
            ['qty' => 10]
        );

        $gr->items()->updateOrCreate(
            ['product_id' => $productB->id],
            ['qty' => 20]
        );

        // 5. Vendor Bill
        $bill = VendorBill::query()->updateOrCreate(
            ['number' => 'BILL-20260405-0001'],
            [
                'purchase_order_id' => $po->id,
                'supplier_id' => $supplier->id,
                'date' => '2026-04-05',
                'due_date' => '2026-05-05',
                'status' => 'unpaid',
                'subtotal' => 1150000,
                'tax_amount' => 126500,
                'total_amount' => 1276500,
                'description' => 'Tagihan tagihan vendor untuk PO-20260403-0001.',
            ]
        );

        $bill->items()->updateOrCreate(
            ['product_id' => $productA->id],
            [
                'qty' => 10,
                'price' => 15000,
                'tax_rate' => 11.00,
                'tax_amount' => 16500,
                'subtotal' => 150000,
            ]
        );

        $bill->items()->updateOrCreate(
            ['product_id' => $productB->id],
            [
                'qty' => 20,
                'price' => 50000,
                'tax_rate' => 11.00,
                'tax_amount' => 110000,
                'subtotal' => 1000000,
            ]
        );
    }
}

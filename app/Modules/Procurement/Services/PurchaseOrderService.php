<?php

namespace App\Modules\Procurement\Services;

use App\Modules\Procurement\Models\PurchaseOrder;
use App\Modules\Procurement\Models\GoodsReceipt;
use App\Modules\Procurement\Models\VendorBill;
use App\Modules\Procurement\Repositories\PurchaseOrderRepository;
use App\Modules\Procurement\Repositories\GoodsReceiptRepository;
use App\Modules\Procurement\Repositories\VendorBillRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PurchaseOrderService
{
    public function __construct(
        private readonly PurchaseOrderRepository $purchaseOrderRepository,
        private readonly GoodsReceiptRepository $goodsReceiptRepository,
        private readonly VendorBillRepository $vendorBillRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->purchaseOrderRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): PurchaseOrder
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = PurchaseOrder::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'PO-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $subtotal = 0;
            $taxAmount = 0;
            $itemsData = [];

            foreach ($payload['items'] as $item) {
                $qty = (float) $item['qty'];
                $price = (float) $item['price'];
                $taxRate = (float) $item['tax_rate'];

                $itemSubtotal = $qty * $price;
                $itemTax = $itemSubtotal * ($taxRate / 100);

                $subtotal += $itemSubtotal;
                $taxAmount += $itemTax;

                $itemsData[] = [
                    'product_id' => $item['product_id'],
                    'qty' => $qty,
                    'price' => $price,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTax,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $order = $this->purchaseOrderRepository->create([
                'number' => $number,
                'procurement_request_id' => $payload['procurement_request_id'] ?? null,
                'procurement_rfq_id' => $payload['procurement_rfq_id'] ?? null,
                'supplier_id' => $payload['supplier_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? 'draft',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($itemsData as $itemData) {
                $order->items()->create($itemData);
            }

            return $order;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(PurchaseOrder $order, array $payload): PurchaseOrder
    {
        return DB::transaction(function () use ($order, $payload) {
            $subtotal = 0;
            $taxAmount = 0;
            $itemsData = [];

            foreach ($payload['items'] as $item) {
                $qty = (float) $item['qty'];
                $price = (float) $item['price'];
                $taxRate = (float) $item['tax_rate'];

                $itemSubtotal = $qty * $price;
                $itemTax = $itemSubtotal * ($taxRate / 100);

                $subtotal += $itemSubtotal;
                $taxAmount += $itemTax;

                $itemsData[] = [
                    'product_id' => $item['product_id'],
                    'qty' => $qty,
                    'price' => $price,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTax,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $updatedOrder = $this->purchaseOrderRepository->update($order, [
                'procurement_request_id' => $payload['procurement_request_id'] ?? $order->procurement_request_id,
                'procurement_rfq_id' => $payload['procurement_rfq_id'] ?? $order->procurement_rfq_id,
                'supplier_id' => $payload['supplier_id'],
                'date' => $payload['date'],
                'status' => $payload['status'] ?? $order->status,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            $updatedOrder->items()->delete();
            foreach ($itemsData as $itemData) {
                $updatedOrder->items()->create($itemData);
            }

            return $updatedOrder;
        });
    }

    public function delete(PurchaseOrder $order): void
    {
        $this->purchaseOrderRepository->delete($order);
    }

    public function convertToReceipt(PurchaseOrder $order): GoodsReceipt
    {
        return DB::transaction(function () use ($order) {
            $today = now()->format('Ymd');
            $count = GoodsReceipt::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'GR-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $receipt = $this->goodsReceiptRepository->create([
                'number' => $number,
                'purchase_order_id' => $order->id,
                'date' => now()->toDateString(),
                'status' => 'draft',
                'description' => "Penerimaan barang hasil konversi dari PO {$order->number}.",
            ]);

            foreach ($order->items as $item) {
                $receipt->items()->create([
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                ]);
            }

            $this->purchaseOrderRepository->update($order, ['status' => 'completed']);

            return $receipt;
        });
    }

    public function convertToVendorBill(PurchaseOrder $order): VendorBill
    {
        return DB::transaction(function () use ($order) {
            $today = now()->format('Ymd');
            $count = VendorBill::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'BILL-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $bill = $this->vendorBillRepository->create([
                'number' => $number,
                'purchase_order_id' => $order->id,
                'supplier_id' => $order->supplier_id,
                'date' => now()->toDateString(),
                'due_date' => now()->addDays(30)->toDateString(),
                'status' => 'unpaid',
                'subtotal' => $order->subtotal,
                'tax_amount' => $order->tax_amount,
                'total_amount' => $order->total_amount,
                'description' => "Tagihan Vendor hasil konversi dari PO {$order->number}.",
            ]);

            foreach ($order->items as $item) {
                $bill->items()->create([
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                    'price' => $item->price,
                    'tax_rate' => $item->tax_rate,
                    'tax_amount' => $item->tax_amount,
                    'subtotal' => $item->subtotal,
                ]);
            }

            $this->purchaseOrderRepository->update($order, ['status' => 'completed']);

            return $bill;
        });
    }
}

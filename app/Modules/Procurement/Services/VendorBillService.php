<?php

namespace App\Modules\Procurement\Services;

use App\Modules\Procurement\Models\VendorBill;
use App\Modules\Procurement\Repositories\VendorBillRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class VendorBillService
{
    public function __construct(
        private readonly VendorBillRepository $vendorBillRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->vendorBillRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): VendorBill
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = VendorBill::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'BILL-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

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

            $bill = $this->vendorBillRepository->create([
                'number' => $number,
                'purchase_order_id' => $payload['purchase_order_id'] ?? null,
                'supplier_id' => $payload['supplier_id'],
                'date' => $payload['date'],
                'due_date' => $payload['due_date'],
                'status' => $payload['status'] ?? 'draft',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($itemsData as $itemData) {
                $bill->items()->create($itemData);
            }

            return $bill;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(VendorBill $bill, array $payload): VendorBill
    {
        return DB::transaction(function () use ($bill, $payload) {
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

            $updatedBill = $this->vendorBillRepository->update($bill, [
                'purchase_order_id' => $payload['purchase_order_id'] ?? $bill->purchase_order_id,
                'supplier_id' => $payload['supplier_id'],
                'date' => $payload['date'],
                'due_date' => $payload['due_date'],
                'status' => $payload['status'] ?? $bill->status,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            $updatedBill->items()->delete();
            foreach ($itemsData as $itemData) {
                $updatedBill->items()->create($itemData);
            }

            return $updatedBill;
        });
    }

    public function delete(VendorBill $bill): void
    {
        $this->vendorBillRepository->delete($bill);
    }
}

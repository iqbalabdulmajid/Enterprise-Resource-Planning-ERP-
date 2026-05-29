<?php

namespace App\Modules\Procurement\Services;

use App\Modules\Master\Models\Product;
use App\Modules\Procurement\Models\PurchaseRequest;
use App\Modules\Procurement\Models\Rfq;
use App\Modules\Procurement\Models\PurchaseOrder;
use App\Modules\Procurement\Repositories\PurchaseRequestRepository;
use App\Modules\Procurement\Repositories\RfqRepository;
use App\Modules\Procurement\Repositories\PurchaseOrderRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class PurchaseRequestService
{
    public function __construct(
        private readonly PurchaseRequestRepository $purchaseRequestRepository,
        private readonly RfqRepository $rfqRepository,
        private readonly PurchaseOrderRepository $purchaseOrderRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->purchaseRequestRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): PurchaseRequest
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = PurchaseRequest::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'PR-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $request = $this->purchaseRequestRepository->create([
                'number' => $number,
                'date' => $payload['date'],
                'status' => $payload['status'] ?? 'draft',
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($payload['items'] as $item) {
                $request->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                    'description' => $item['description'] ?? null,
                ]);
            }

            return $request;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(PurchaseRequest $request, array $payload): PurchaseRequest
    {
        return DB::transaction(function () use ($request, $payload) {
            $updatedRequest = $this->purchaseRequestRepository->update($request, [
                'date' => $payload['date'],
                'status' => $payload['status'] ?? $request->status,
                'description' => $payload['description'] ?? null,
            ]);

            $updatedRequest->items()->delete();
            foreach ($payload['items'] as $item) {
                $updatedRequest->items()->create([
                    'product_id' => $item['product_id'],
                    'qty' => (float) $item['qty'],
                    'description' => $item['description'] ?? null,
                ]);
            }

            return $updatedRequest;
        });
    }

    public function delete(PurchaseRequest $request): void
    {
        $this->purchaseRequestRepository->delete($request);
    }

    public function convertToRfq(PurchaseRequest $request): Rfq
    {
        return DB::transaction(function () use ($request) {
            $today = now()->format('Ymd');
            $count = Rfq::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'RFQ-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $rfq = $this->rfqRepository->create([
                'number' => $number,
                'procurement_request_id' => $request->id,
                'date' => now()->toDateString(),
                'status' => 'draft',
                'description' => "RFQ hasil konversi dari PR {$request->number}.",
            ]);

            foreach ($request->items as $item) {
                $rfq->items()->create([
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                ]);
            }

            $this->purchaseRequestRepository->update($request, ['status' => 'approved']);

            return $rfq;
        });
    }

    public function convertToPO(PurchaseRequest $request, int $supplierId): PurchaseOrder
    {
        return DB::transaction(function () use ($request, $supplierId) {
            $today = now()->format('Ymd');
            $count = PurchaseOrder::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'PO-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            // First calculate totals by retrieving the product details
            $subtotal = 0;
            $taxAmount = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $product = Product::find($item->product_id);
                $qty = (float) $item->qty;
                $price = $product ? (float) $product->price : 0.00;
                $taxRate = 11.00; // default VAT in app

                $itemSubtotal = $qty * $price;
                $itemTax = $itemSubtotal * ($taxRate / 100);

                $subtotal += $itemSubtotal;
                $taxAmount += $itemTax;

                $itemsData[] = [
                    'product_id' => $item->product_id,
                    'qty' => $qty,
                    'price' => $price,
                    'tax_rate' => $taxRate,
                    'tax_amount' => $itemTax,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $po = $this->purchaseOrderRepository->create([
                'number' => $number,
                'procurement_request_id' => $request->id,
                'supplier_id' => $supplierId,
                'date' => now()->toDateString(),
                'status' => 'draft',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => "PO hasil konversi dari PR {$request->number}.",
            ]);

            foreach ($itemsData as $itemData) {
                $po->items()->create($itemData);
            }

            $this->purchaseRequestRepository->update($request, ['status' => 'approved']);

            return $po;
        });
    }
}

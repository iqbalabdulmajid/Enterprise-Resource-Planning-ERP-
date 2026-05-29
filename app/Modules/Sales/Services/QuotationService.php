<?php

namespace App\Modules\Sales\Services;

use App\Modules\Sales\Models\Quotation;
use App\Modules\Sales\Repositories\QuotationRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class QuotationService
{
    public function __construct(
        private readonly QuotationRepository $quotationRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->quotationRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Quotation
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = Quotation::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'QT-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            // Calculate totals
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

            $quotation = $this->quotationRepository->create([
                'number' => $number,
                'customer_id' => $payload['customer_id'],
                'date' => $payload['date'],
                'expiry_date' => $payload['expiry_date'] ?? null,
                'status' => $payload['status'] ?? 'draft',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($itemsData as $itemData) {
                $quotation->items()->create($itemData);
            }

            return $quotation;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Quotation $quotation, array $payload): Quotation
    {
        return DB::transaction(function () use ($quotation, $payload) {
            // Recalculate totals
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

            $updatedQuotation = $this->quotationRepository->update($quotation, [
                'customer_id' => $payload['customer_id'],
                'date' => $payload['date'],
                'expiry_date' => $payload['expiry_date'] ?? null,
                'status' => $payload['status'] ?? $quotation->status,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            // Sync items
            $updatedQuotation->items()->delete();
            foreach ($itemsData as $itemData) {
                $updatedQuotation->items()->create($itemData);
            }

            return $updatedQuotation;
        });
    }

    public function delete(Quotation $quotation): void
    {
        $this->quotationRepository->delete($quotation);
    }
}

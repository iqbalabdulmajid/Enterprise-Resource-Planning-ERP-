<?php

namespace App\Modules\Sales\Services;

use App\Modules\Sales\Models\SalesOrder;
use App\Modules\Sales\Models\Invoice;
use App\Modules\Sales\Repositories\InvoiceRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class InvoiceService
{
    public function __construct(
        private readonly InvoiceRepository $invoiceRepository,
    ) {
    }

    public function list(): Collection
    {
        return $this->invoiceRepository->getAll();
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function create(array $payload): Invoice
    {
        return DB::transaction(function () use ($payload) {
            $today = now()->format('Ymd');
            $count = Invoice::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'INV-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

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

            $invoice = $this->invoiceRepository->create([
                'number' => $number,
                'sales_order_id' => $payload['sales_order_id'] ?? null,
                'customer_id' => $payload['customer_id'],
                'date' => $payload['date'],
                'due_date' => $payload['due_date'],
                'status' => $payload['status'] ?? 'draft',
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            foreach ($itemsData as $itemData) {
                $invoice->items()->create($itemData);
            }

            if (in_array($invoice->status, ['unpaid', 'paid'])) {
                $this->processStock($invoice);
            }

            return $invoice;
        });
    }

    /**
     * @param array<string, mixed> $payload
     */
    public function update(Invoice $invoice, array $payload): Invoice
    {
        return DB::transaction(function () use ($invoice, $payload) {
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

            $updatedInvoice = $this->invoiceRepository->update($invoice, [
                'customer_id' => $payload['customer_id'],
                'date' => $payload['date'],
                'due_date' => $payload['due_date'],
                'status' => $payload['status'] ?? $invoice->status,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total_amount' => $subtotal + $taxAmount,
                'description' => $payload['description'] ?? null,
            ]);

            $oldStatus = $invoice->status;

            // Sync items
            $updatedInvoice->items()->delete();
            foreach ($itemsData as $itemData) {
                $updatedInvoice->items()->create($itemData);
            }

            if (!in_array($oldStatus, ['unpaid', 'paid']) && in_array($updatedInvoice->status, ['unpaid', 'paid'])) {
                $this->processStock($updatedInvoice);
            }

            return $updatedInvoice;
        });
    }

    public function delete(Invoice $invoice): void
    {
        $this->invoiceRepository->delete($invoice);
    }

    public function convertSalesOrder(SalesOrder $order): Invoice
    {
        return DB::transaction(function () use ($order) {
            $today = now()->format('Ymd');
            $count = Invoice::query()->whereDate('created_at', now()->toDateString())->count();
            $number = 'INV-' . $today . '-' . str_pad($count + 1, 4, '0', STR_PAD_LEFT);

            $invoice = $this->invoiceRepository->create([
                'number' => $number,
                'sales_order_id' => $order->id,
                'customer_id' => $order->customer_id,
                'date' => now()->toDateString(),
                'due_date' => now()->addDays(30)->toDateString(),
                'status' => 'unpaid',
                'subtotal' => $order->subtotal,
                'tax_amount' => $order->tax_amount,
                'total_amount' => $order->total_amount,
                'description' => "Faktur dikonversi otomatis dari pesanan {$order->number}.",
            ]);

            foreach ($order->items as $item) {
                $invoice->items()->create([
                    'product_id' => $item->product_id,
                    'qty' => $item->qty,
                    'price' => $item->price,
                    'tax_rate' => $item->tax_rate,
                    'tax_amount' => $item->tax_amount,
                    'subtotal' => $item->subtotal,
                ]);
            }

            $order->update(['status' => 'completed']);

            if (in_array($invoice->status, ['unpaid', 'paid'])) {
                $this->processStock($invoice);
            }

            return $invoice;
        });
    }

    private function processStock(Invoice $invoice): void
    {
        $warehouse = \App\Modules\Master\Models\Warehouse::query()->where('status', 'active')->first();
        if (!$warehouse) {
            return;
        }

        $invoice->load(['items']);

        foreach ($invoice->items as $item) {
            app(\App\Modules\Inventory\Services\StockService::class)->adjustStock(
                $warehouse->id,
                $item->product_id,
                -((float) $item->qty),
                'Sales Invoice',
                $invoice->id,
                "Goods shipped under invoice {$invoice->number}"
            );
        }
    }
}

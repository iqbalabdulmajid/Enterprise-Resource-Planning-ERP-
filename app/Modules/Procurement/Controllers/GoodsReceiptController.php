<?php

namespace App\Modules\Procurement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Product;
use App\Modules\Procurement\Models\GoodsReceipt;
use App\Modules\Procurement\Requests\StoreGoodsReceiptRequest;
use App\Modules\Procurement\Requests\UpdateGoodsReceiptRequest;
use App\Modules\Procurement\Services\GoodsReceiptService;
use App\Shared\Helpers\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GoodsReceiptController extends Controller
{
    public function __construct(
        private readonly GoodsReceiptService $goodsReceiptService,
    ) {
    }

    public function index(): View
    {
        return view('procurement.receipts.index', [
            'receipts' => $this->goodsReceiptService->list(),
        ]);
    }

    public function create(): View
    {
        return view('procurement.receipts.create', [
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function store(StoreGoodsReceiptRequest $request): RedirectResponse
    {
        $receipt = $this->goodsReceiptService->create($request->validated());
        ActivityLogger::log('CREATE_GOODS_RECEIPT', "Membuat Goods Receipt baru {$receipt->number}");

        return redirect()
            ->route('procurement.receipts.index')
            ->with('success', 'Goods Receipt berhasil ditambahkan.');
    }

    public function show(GoodsReceipt $receipt): View
    {
        $receipt->load(['items.product', 'purchaseOrder']);
        return view('procurement.receipts.show', [
            'receipt' => $receipt,
        ]);
    }

    public function edit(GoodsReceipt $receipt): View
    {
        $receipt->load(['items.product']);
        return view('procurement.receipts.edit', [
            'receipt' => $receipt,
            'products' => Product::query()->where('status', 'active')->get(),
        ]);
    }

    public function update(UpdateGoodsReceiptRequest $request, GoodsReceipt $receipt): RedirectResponse
    {
        $this->goodsReceiptService->update($receipt, $request->validated());
        ActivityLogger::log('UPDATE_GOODS_RECEIPT', "Memperbarui Goods Receipt {$receipt->number}");

        return redirect()
            ->route('procurement.receipts.index')
            ->with('success', 'Goods Receipt berhasil diperbarui.');
    }

    public function destroy(GoodsReceipt $receipt): RedirectResponse
    {
        ActivityLogger::log('DELETE_GOODS_RECEIPT', "Menghapus Goods Receipt {$receipt->number}");
        $this->goodsReceiptService->delete($receipt);

        return redirect()
            ->route('procurement.receipts.index')
            ->with('success', 'Goods Receipt berhasil dihapus.');
    }

    public function print(GoodsReceipt $receipt): View
    {
        $receipt->load(['items.product', 'purchaseOrder']);
        return view('procurement.receipts.print', [
            'receipt' => $receipt,
        ]);
    }
}

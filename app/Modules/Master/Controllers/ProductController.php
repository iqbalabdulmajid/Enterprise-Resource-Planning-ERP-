<?php

namespace App\Modules\Master\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Requests\StoreProductRequest;
use App\Modules\Master\Requests\UpdateProductRequest;
use App\Modules\Master\Services\ProductService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductService $productService,
    ) {
    }

    public function index(): View
    {
        return view('master.products.index', [
            'products' => $this->productService->list(),
        ]);
    }

    public function create(): View
    {
        return view('master.products.create');
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $this->productService->create($request->validated());

        return redirect()
            ->route('master.products.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product): View
    {
        return view('master.products.show', [
            'product' => $product,
        ]);
    }

    public function edit(Product $product): View
    {
        return view('master.products.edit', [
            'product' => $product,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $this->productService->update($product, $request->validated());

        return redirect()
            ->route('master.products.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->productService->delete($product);

        return redirect()
            ->route('master.products.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function page(string $feature, string $page = 'index'): mixed
    {
        $realResources = ['products', 'customers', 'suppliers', 'categories', 'units', 'warehouses', 'taxes'];

        if (in_array($feature, $realResources, true)) {
            $routeName = "master.{$feature}.{$page}";
            if (Route::has($routeName)) {
                return redirect()->route($routeName);
            }
            return redirect()->route("master.{$feature}.index");
        }

        $view = "master.{$feature}.{$page}";

        abort_unless(view()->exists($view), 404);

        return view($view);
    }
}

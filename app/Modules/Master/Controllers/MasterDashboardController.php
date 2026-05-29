<?php

namespace App\Modules\Master\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Master\Models\Category;
use App\Modules\Master\Models\Customer;
use App\Modules\Master\Models\Product;
use App\Modules\Master\Models\Supplier;
use App\Modules\Master\Models\Tax;
use App\Modules\Master\Models\Unit;
use App\Modules\Master\Models\Warehouse;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class MasterDashboardController extends Controller
{
    public function index(): View
    {
        $productCount = Product::count();
        $customerCount = Customer::count();
        $supplierCount = Supplier::count();
        $warehouseCount = Warehouse::count();
        $categoryCount = Category::count();
        $taxCount = Tax::count();
        $unitCount = Unit::count();

        // Latest added products
        $latestProducts = Product::query()->latest()->limit(5)->get();
        // Latest added customers
        $latestCustomers = Customer::query()->latest()->limit(5)->get();
        // Latest added suppliers
        $latestSuppliers = Supplier::query()->latest()->limit(5)->get();

        // Product category distribution for chart (products do not have category relationships in this schema)
        $categoryDistribution = collect();

        return view('master.dashboard', compact(
            'productCount',
            'customerCount',
            'supplierCount',
            'warehouseCount',
            'categoryCount',
            'taxCount',
            'unitCount',
            'latestProducts',
            'latestCustomers',
            'latestSuppliers',
            'categoryDistribution'
        ));
    }
}

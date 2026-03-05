<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\MenuItem;

class MerchantBrowseController extends Controller
{
    public function index()
    {
        $q = request('q');
        $city = request('city');
        $category = request('category');

        $rows = Merchant::public()
            ->when($q, fn($s) => $s->where('company_name', 'like', "%{$q}%"))
            ->when($city, fn($s) => $s->where('city', 'like', "%{$city}%"))
            ->when($category, function ($s) use ($category) {
                $s->whereHas('menuItems', function ($m) use ($category) {
                    $m->where('is_active', true)
                      ->where('category', 'like', "%{$category}%");
                });
            })
            ->withCount(['menuItems as active_menu_count' => fn($m) => $m->where('is_active', true)])
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('customer.merchants.index', compact('rows', 'q', 'city', 'category'));
    }

    public function show(Merchant $merchant)
    {
        abort_unless($merchant->is_active && $merchant->approved_at && !$merchant->suspended_at, 404);

        $menus = MenuItem::where('merchant_id', $merchant->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('customer.merchants.show', compact('merchant', 'menus'));
    }
}

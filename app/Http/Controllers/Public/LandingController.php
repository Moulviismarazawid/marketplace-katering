<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\MenuItem;
use App\Models\Merchant;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index(Request $request)
    {
        $banners = Banner::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $query = MenuItem::where('menu_items.is_active', true)
            ->whereHas('merchant', function($q) {
                $q->where('is_active', 1)
                  ->whereNull('suspended_at')
                  ->whereNotNull('approved_at');
            })
            ->join('merchants', 'menu_items.merchant_id', '=', 'merchants.id')
            ->select('menu_items.*');

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function($sub) use ($q) {
                $sub->where('menu_items.name', 'like', "%{$q}%")
                    ->orWhere('merchants.company_name', 'like', "%{$q}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('menu_items.category', $request->category);
        }

        if ($request->filled('city')) {
            $query->where('merchants.city', $request->city);
        }

        $items = $query->with('merchant:id,company_name,city')
            ->orderByDesc('menu_items.created_at')
            ->limit(12)
            ->get();

        $categories = MenuItem::where('is_active', true)
            ->whereHas('merchant', function($q) {
                $q->where('is_active', 1)->whereNull('suspended_at')->whereNotNull('approved_at');
            })
            ->distinct()
            ->pluck('category')
            ->filter()
            ->sort()
            ->values();

        $cities = Merchant::where('is_active', 1)
            ->whereNull('suspended_at')
            ->whereNotNull('approved_at')
            ->distinct()
            ->pluck('city')
            ->filter()
            ->sort()
            ->values();

        $merchants = Merchant::where('is_active', 1)
            ->whereNull('suspended_at')
            ->whereNotNull('approved_at')
            ->orderByDesc('created_at')
            ->limit(6)
            ->get();

        return view('public.landing', compact('banners', 'items', 'categories', 'cities', 'merchants'));
    }
}

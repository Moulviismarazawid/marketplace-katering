<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\Merchant;

class MenuController extends Controller
{
    public function show(MenuItem $menuItem)
    {
        $hasApprovedMerchants = Merchant::whereNotNull('approved_at')
            ->where('is_active', 1)
            ->whereNull('suspended_at')
            ->exists();

        $query = MenuItem::where('menu_items.id', $menuItem->id)
            ->where('menu_items.is_active', true)
            ->with('merchant:id,company_name,city,description,phone,is_active,approved_at,suspended_at');

        if ($hasApprovedMerchants) {
            $query->whereHas('merchant', function($q) {
                $q->where('is_active', 1)
                  ->whereNotNull('approved_at')
                  ->whereNull('suspended_at');
            });
        } else {
            $query->whereHas('merchant', function($q) {
                $q->where('is_active', 1)
                  ->whereNull('suspended_at');
            });
        }

        $item = $query->firstOrFail();

        return view('public.menu.show', compact('item'));
    }
}

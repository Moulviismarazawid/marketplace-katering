<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Merchant\StoreMenuItemRequest;
use App\Http\Requests\Merchant\UpdateMenuItemRequest;
use App\Models\MenuItem;
use App\Models\Merchant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    private function merchantOrFail(): Merchant
    {
        return Merchant::where('user_id', auth()->id())->firstOrFail();
    }

    public function index()
    {
        $merchant = $this->merchantOrFail();

        $q = request('q');
        $rows = MenuItem::where('merchant_id', $merchant->id)
            ->when($q, fn($s) => $s->where('name', 'like', "%{$q}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('merchant.menu.index', compact('merchant', 'rows', 'q'));
    }

    public function create()
    {
        $merchant = $this->merchantOrFail();
        return view('merchant.menu.form', [
            'merchant' => $merchant,
            'item' => new MenuItem(),
            'mode' => 'create',
        ]);
    }

    public function store(StoreMenuItemRequest $request)
    {
        $merchant = $this->merchantOrFail();
        $data = $request->validated();

        DB::transaction(function () use ($merchant, $data, $request) {
            if ($request->hasFile('photo')) {
                $data['photo_path'] = $request->file('photo')->store('menu', 'public');
            }

            $data['merchant_id'] = $merchant->id;
            MenuItem::create($data);
        });

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(MenuItem $menu)
    {
        $merchant = $this->merchantOrFail();

        abort_unless($menu->merchant_id === $merchant->id, 403);

        return view('merchant.menu.form', [
            'merchant' => $merchant,
            'item' => $menu,
            'mode' => 'edit',
        ]);
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menu)
    {
        $merchant = $this->merchantOrFail();
        abort_unless($menu->merchant_id === $merchant->id, 403);

        $data = $request->validated();

        DB::transaction(function () use ($menu, $data, $request) {
            if ($request->hasFile('photo')) {
                if ($menu->photo_path) {
                    Storage::disk('public')->delete($menu->photo_path);
                }
                $data['photo_path'] = $request->file('photo')->store('menu', 'public');
            }

            $menu->update($data);
        });

        return redirect()->route('merchant.menu.index')->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(MenuItem $menu)
    {
        $merchant = $this->merchantOrFail();
        abort_unless($menu->merchant_id === $merchant->id, 403);

        DB::transaction(function () use ($menu) {
            if ($menu->photo_path) {
                Storage::disk('public')->delete($menu->photo_path);
            }
            $menu->delete();
        });

        return back()->with('success', 'Menu berhasil dihapus.');
    }
}
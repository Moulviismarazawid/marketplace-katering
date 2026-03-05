<?php

namespace App\Http\Controllers\Merchant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Merchant\UpdateMerchantProfileRequest;
use App\Models\Merchant;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();

        $merchant = Merchant::firstOrCreate(
            ['user_id' => $user->id],
            [
                'company_name' => $user->name,
                'is_active' => true,
            ]
        );

        return view('merchant.profile.edit', [
            'merchant' => $merchant,
        ]);
    }

    public function update(UpdateMerchantProfileRequest $request)
    {
        $user = auth()->user();

        $merchant = Merchant::where('user_id', $user->id)->firstOrFail();

        DB::transaction(function () use ($request, $merchant) {
            $merchant->update($request->validated());
        });

        return back()->with('success', 'Profil merchant berhasil disimpan.');
    }
}
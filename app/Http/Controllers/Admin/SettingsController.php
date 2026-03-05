<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MarketplaceSettings;
use App\Services\FeeService;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function fee()
    {
        $feePercent = MarketplaceSettings::getFeePercent();
        return view('admin.settings.fee', compact('feePercent'));
    }

    public function feeUpdate(Request $request)
    {
        $request->validate([
            'fee_percent' => 'required|integer|min:0|max:30'
        ]);

        $oldValue = MarketplaceSettings::getFeePercent();
        $newValue = $request->fee_percent;

        MarketplaceSettings::setFeePercent($newValue);

        $feeService = new FeeService();
        $rebuildResult = $feeService->rebuildAllValidOrders();

        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => 'fee.updated',
            'target_type' => 'marketplace_settings',
            'target_id' => 1,
            'meta' => [
                'old_value' => $oldValue,
                'new_value' => $newValue,
                'orders_rebuilt' => $rebuildResult['checked'],
                'orders_updated' => $rebuildResult['updated'],
            ]
        ]);

        return redirect()->route('admin.settings.fee')
            ->with('success', "Fee marketplace berhasil diperbarui. {$rebuildResult['updated']} dari {$rebuildResult['checked']} order valid diperbarui.");
    }
}

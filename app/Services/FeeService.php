<?php

namespace App\Services;

use App\Models\MarketplaceSettings;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class FeeService
{
    public function getFeePercent(): int
    {
        return MarketplaceSettings::getFeePercent();
    }

    public function applyToOrder(Order $order): Order
    {
        $feePercent = $this->getFeePercent();
        $total = $order->total;

        $feeAmount = round($total * $feePercent / 100);
        $netIncome = $total - $feeAmount;

        $order->update([
            'fee_amount' => $feeAmount,
            'net_income' => $netIncome,
        ]);

        return $order->fresh();
    }

    public function rebuildAllValidOrders(): array
    {
        $validStatuses = ['confirmed', 'completed'];

        $orders = Order::whereIn('status', $validStatuses)->get();

        $totalChecked = $orders->count();
        $totalUpdated = 0;

        foreach ($orders as $order) {
            $feePercent = $this->getFeePercent();
            $total = $order->total;

            $expectedFee = round($total * $feePercent / 100);
            $expectedNet = $total - $expectedFee;

            if ($order->fee_amount !== $expectedFee || $order->net_income !== $expectedNet) {
                $order->update([
                    'fee_amount' => $expectedFee,
                    'net_income' => $expectedNet,
                ]);
                $totalUpdated++;
            }
        }

        return [
            'checked' => $totalChecked,
            'updated' => $totalUpdated,
        ];
    }
}

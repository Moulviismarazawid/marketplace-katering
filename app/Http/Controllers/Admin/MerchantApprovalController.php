<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MerchantApprovalController extends Controller
{
    public function index()
    {
        $q = request('q');
        $status = request('status','pending');

        $rows = Merchant::query()
          ->when($q, fn($s)=>$s->where('company_name','like',"%{$q}%")->orWhere('city','like',"%{$q}%"))
          ->when($status !== 'all', function($s) use ($status){
              return match($status){
                'pending' => $s->whereNull('approved_at'),
                'approved' => $s->whereNotNull('approved_at')->whereNull('suspended_at'),
                'suspended' => $s->whereNotNull('suspended_at'),
                default => $s
              };
          })
          ->with('user')
          ->latest()
          ->paginate(10)
          ->withQueryString();

        return view('admin.merchants.index', compact('rows','q','status'));
    }

    public function approve(Merchant $merchant)
    {
        DB::transaction(function () use ($merchant) {
            $merchant->update([
                'approved_at' => now(),
                'approved_by' => auth()->id(),
                'suspended_at' => null,
                'suspend_reason' => null,
                'is_active' => 1,
            ]);

            AuditLog::create([
                'actor_id' => auth()->id(),
                'action' => 'merchant.approved',
                'target_type' => 'Merchant',
                'target_id' => $merchant->id,
                'meta' => ['company_name' => $merchant->company_name],
            ]);
        });

        return back()->with('success','Merchant approved.');
    }

    public function suspend(Request $request, Merchant $merchant)
    {
        $data = $request->validate([
            'reason' => ['required','string','max:1000'],
        ]);

        DB::transaction(function () use ($merchant, $data) {
            $merchant->update([
                'suspended_at' => now(),
                'suspend_reason' => $data['reason'],
                'is_active' => 0,
            ]);

            AuditLog::create([
                'actor_id' => auth()->id(),
                'action' => 'merchant.suspended',
                'target_type' => 'Merchant',
                'target_id' => $merchant->id,
                'meta' => ['reason' => $data['reason']],
            ]);
        });

        return back()->with('success','Merchant suspended.');
    }

    public function unsuspend(Merchant $merchant)
    {
        DB::transaction(function () use ($merchant) {
            $merchant->update([
                'suspended_at' => null,
                'suspend_reason' => null,
                'is_active' => 1,
            ]);

            AuditLog::create([
                'actor_id' => auth()->id(),
                'action' => 'merchant.unsuspended',
                'target_type' => 'Merchant',
                'target_id' => $merchant->id,
                'meta' => ['company_name' => $merchant->company_name],
            ]);
        });

        return back()->with('success','Merchant unsuspended.');
    }
}

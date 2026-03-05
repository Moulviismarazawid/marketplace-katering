@extends('layouts.app')

@php
  $pageTitle = 'Pengaturan Fee Marketplace';
  $pageSubtitle = 'Kelola persentase fee marketplace untuk semua transaksi.';
@endphp

@section('content')
  <div class="space-y-6">
    <div class="rounded-3xl border border-slate-200 bg-white p-6">
      <div class="font-bold text-lg mb-4" style="color: #3E3F29">Fee Marketplace Saat Ini</div>
      
      @if(session('success'))
        <div class="mb-4 p-4 rounded-2xl bg-green-50 border border-green-200 text-green-700">
          {{ session('success') }}
        </div>
      @endif

      <form action="{{ route('admin.settings.fee.update') }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        
        <div class="max-w-xs">
          <label for="fee_percent" class="block text-sm font-medium text-slate-700 mb-2">
            Persentase Fee (%)
          </label>
          <div class="flex items-center gap-3">
            <input 
              type="number" 
              name="fee_percent" 
              id="fee_percent" 
              value="{{ $feePercent }}"
              min="0"
              max="30"
              class="w-24 px-4 py-2 rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#7D8D86]"
            >
            <span class="text-slate-500">%</span>
          </div>
          <p class="mt-1 text-xs text-slate-500">Nilai antara 0% - 30%</p>
          @error('fee_percent')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
          @enderror
        </div>

        <div class="pt-2">
          <button 
            type="submit"
            class="px-6 py-2.5 rounded-xl font-semibold text-white transition-colors"
            style="background: #7D8D86"
            onmouseover="this.style.background='#3E3F29'"
            onmouseout="this.style.background='#7D8D86'"
          >
            Simpan Perubahan
          </button>
        </div>
      </form>
    </div>

    <div class="rounded-3xl border border-slate-200 bg-white p-6">
      <div class="font-bold text-lg mb-4" style="color: #3E3F29">Riwayat Perubahan Fee</div>
      
      @php
        $feeLogs = \App\Models\AuditLog::where('action', 'fee.updated')
          ->with('actor')
          ->latest()
          ->limit(10)
          ->get();
      @endphp

      @if($feeLogs->count() > 0)
        <div class="space-y-3">
          @foreach($feeLogs as $log)
            <div class="flex items-center justify-between p-4 rounded-2xl bg-slate-50">
              <div>
                <div class="font-medium" style="color: #3E3F29">
                  {{ $log->actor->name ?? 'System' }}
                </div>
                <div class="text-xs text-slate-500">
                  {{ $log->created_at->format('d M Y, H:i') }}
                </div>
              </div>
              <div class="text-right">
                <div class="font-medium" style="color: #3E3F29">
                  {{ $log->meta['old_value'] }}% → {{ $log->meta['new_value'] }}%
                </div>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="text-center py-8 text-slate-500">
          <i data-lucide="history" class="w-12 h-12 mx-auto mb-3 opacity-50"></i>
          <p>Belum ada riwayat perubahan</p>
        </div>
      @endif
    </div>
  </div>
@endsection

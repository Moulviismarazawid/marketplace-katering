<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class BannerController extends Controller
{
    public function index()
    {
        $q = request('q');

        $rows = Banner::query()
            ->when($q, fn($s) => $s->where('title', 'like', "%{$q}%"))
            ->orderBy('sort_order')
            ->orderByDesc('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.banners.index', compact('rows'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'      => ['required','string','max:150'],
            'subtitle'   => ['nullable','string','max:255'],
            'link_url'   => ['nullable','url','max:255'],
            'sort_order' => ['nullable','integer','min:0'],
            'image'      => ['nullable','image','mimes:jpg,jpeg,png,webp','max:10240'],
            'is_active'  => ['nullable'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('banners', 'public')
            : null;

        $banner = Banner::create([
            'title'      => $data['title'],
            'subtitle'   => $data['subtitle'] ?? null,
            'link_url'   => $data['link_url'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'image_path' => $imagePath,
            'is_active'  => $request->boolean('is_active'),
        ]);

        AuditLog::create([
            'actor_id'    => auth()->id(),
            'action'      => 'banner.created',
            'target_type' => 'Banner',
            'target_id'   => $banner->id,
            'meta'        => ['title' => $banner->title],
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil dibuat.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $data = $request->validate([
            'title'        => ['required','string','max:150'],
            'subtitle'     => ['nullable','string','max:255'],
            'link_url'     => ['nullable','url','max:255'],
            'sort_order'   => ['nullable','integer','min:0'],
            'image'        => ['nullable','image','mimes:jpg,jpeg,png,webp','max:10240'],
            'remove_image' => ['nullable'],
            'is_active'    => ['nullable'],
        ]);

        DB::transaction(function () use ($request, $banner, $data) {
            $imagePath = $banner->image_path;

            if ($request->boolean('remove_image') && $imagePath) {
                Storage::disk('public')->delete($imagePath);
                $imagePath = null;
            }

            if ($request->hasFile('image')) {
                if ($imagePath) Storage::disk('public')->delete($imagePath);
                $imagePath = $request->file('image')->store('banners', 'public');
            }

            $banner->update([
                'title'      => $data['title'],
                'subtitle'   => $data['subtitle'] ?? null,
                'link_url'   => $data['link_url'] ?? null,
                'sort_order' => $data['sort_order'] ?? 0,
                'image_path' => $imagePath,
                'is_active'  => $request->boolean('is_active'),
            ]);

            AuditLog::create([
                'actor_id'    => auth()->id(),
                'action'      => 'banner.updated',
                'target_type' => 'Banner',
                'target_id'   => $banner->id,
                'meta'        => ['title' => $banner->title],
            ]);
        });

        return redirect()->route('admin.banners.index')->with('success', 'Banner berhasil diupdate.');
    }
    public function toggleActive(Banner $banner)
    {
        $banner->update([
            'is_active' => !$banner->is_active,
        ]);

        AuditLog::create([
            'actor_id' => auth()->id(),
            'action' => 'banner.toggled',
            'target_type' => 'Banner',
            'target_id' => $banner->id,
            'meta' => [
                'title' => $banner->title,
                'is_active' => (bool) $banner->is_active,
            ],
        ]);

        return back()->with('success', 'Status banner diperbarui.');
    }
    public function destroy(Banner $banner)
    {
        DB::transaction(function () use ($banner) {
            if ($banner->image_path) {
                Storage::disk('public')->delete($banner->image_path);
            }

            AuditLog::create([
                'actor_id'    => auth()->id(),
                'action'      => 'banner.deleted',
                'target_type' => 'Banner',
                'target_id'   => $banner->id,
                'meta'        => ['title' => $banner->title],
            ]);

            $banner->delete();
        });

        return back()->with('success', 'Banner dihapus.');
    }
}
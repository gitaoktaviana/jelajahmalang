<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::with('category')->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($w) => $w->where('name', 'like', "%$q%")->orWhere('location', 'like', "%$q%"));
        }
        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        return view('admin.destinations.index', [
            'destinations' => $query->paginate(10)->withQueryString(),
            'categories'   => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.destinations.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, null);
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('cover')) {
            $data['cover'] = $this->saveCover($request);
        } else {
            unset($data['cover']);
        }

        Destination::create($data);

        return redirect()->route('admin.destinations.index')->with('success', 'Destinasi berhasil ditambahkan.');
    }

    public function edit(Destination $destination)
    {
        return view('admin.destinations.edit', [
            'destination' => $destination,
            'categories'  => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Destination $destination)
    {
        $data = $this->validated($request, $destination->id);

        // slug tidak diubah agar tautan yang sudah dibagikan tetap berlaku

        if ($request->hasFile('cover')) {
            $this->deleteFile($destination->cover);
            $data['cover'] = $this->saveCover($request);
        } else {
            unset($data['cover']);
        }

        $destination->update($data);

        $pesan = $request->hasFile('cover')
            ? 'Destinasi dan cover berhasil diperbarui.'
            : 'Destinasi berhasil diperbarui.';

        return redirect()->route('admin.destinations.index')->with('success', $pesan);
    }

    public function destroy(Destination $destination)
    {
        $this->deleteFile($destination->cover);

        // artikel dan galeri terkait tidak terhapus, hanya relasinya menjadi kosong (nullOnDelete)
        $destination->delete();

        return redirect()->route('admin.destinations.index')->with('success', 'Destinasi berhasil dihapus.');
    }

    // ---------- helper ----------

    private function validated(Request $request, ?int $ignoreId): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name'        => ['required', 'string', 'max:100', Rule::unique('destinations', 'name')->ignore($ignoreId)],
            'location'    => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20', 'max:3000'],
            'cover'       => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'required'   => ':attribute wajib diisi.',
            'max'        => ':attribute terlalu panjang/besar (maks :max).',
            'min'        => ':attribute minimal :min karakter.',
            'unique'     => ':attribute sudah ada.',
            'exists'     => ':attribute yang dipilih tidak valid.',
            'image'      => 'File harus berupa gambar.',
            'mimes'      => 'Format cover harus JPG, JPEG, atau PNG.',
            'cover.max'  => 'Ukuran cover maksimal 2 MB.',
        ], [
            'category_id' => 'Kategori', 'name' => 'Nama destinasi', 'location' => 'Lokasi',
            'description' => 'Deskripsi', 'cover' => 'Cover',
        ]);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'destinasi';
        $slug = $base;
        $i = 2;

        while (Destination::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function saveCover(Request $request): string
    {
        $file = $request->file('cover');
        $name = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/destinations'), $name);

        return 'uploads/destinations/' . $name;
    }

    private function deleteFile(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
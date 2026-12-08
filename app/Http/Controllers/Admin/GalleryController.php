<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with(['user', 'destination'])->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($w) => $w->where('title', 'like', "%$q%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$q%")));
        }

        return view('admin.galleries.index', ['galleries' => $query->paginate(10)->withQueryString()]);
    }

    public function create()
    {
        return view('admin.galleries.create', ['destinations' => Destination::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);
        $data['image'] = $this->saveImage($request);
        $data['user_id'] = auth()->id();

        Gallery::create($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.edit', [
            'gallery'      => $gallery,
            'destinations' => Destination::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $this->validated($request, false);

        if ($request->hasFile('image')) {
            $this->deleteFile($gallery->image);
            $data['image'] = $this->saveImage($request);
        }

        $gallery->update($data);

        $pesan = $request->hasFile('image')
            ? 'Foto dan data berhasil diperbarui.'
            : 'Data foto berhasil diperbarui.';

        return redirect()->route('admin.galleries.index')->with('success', $pesan);
    }

    public function destroy(Gallery $gallery)
    {
        $this->deleteFile($gallery->image);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Foto berhasil dihapus.');
    }

    // ---------- helper ----------

    private function validated(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'title'          => ['required', 'string', 'max:100'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'image'          => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'required'  => ':attribute wajib diisi.',
            'max'       => ':attribute terlalu panjang/besar (maks :max).',
            'exists'    => 'Destinasi yang dipilih tidak valid.',
            'image'     => 'File harus berupa gambar.',
            'mimes'     => 'Format foto harus JPG, JPEG, atau PNG.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ], [
            'title' => 'Judul', 'description' => 'Deskripsi', 'image' => 'Foto',
        ]);
    }

    private function saveImage(Request $request): string
    {
        $file = $request->file('image');
        $name = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/galleries'), $name);

        return 'uploads/galleries/' . $name;
    }

    private function deleteFile(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
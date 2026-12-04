<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = auth()->user()->galleries()->with('destination')->latest()->paginate(9);

        return view('user.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('user.galleries.create', [
            'destinations' => Destination::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request, true);

        $data['image'] = $this->saveImage($request);
        $data['user_id'] = auth()->id();

        Gallery::create($data);

        return redirect()->route('user.galleries.index')->with('success', 'Foto berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        $this->authorizeOwner($gallery);

        return view('user.galleries.edit', [
            'gallery'      => $gallery,
            'destinations' => Destination::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Gallery $gallery)
    {
        $this->authorizeOwner($gallery);

        $data = $this->validated($request, false);

        if ($request->hasFile('image')) {
            $this->deleteImage($gallery->image);
            $data['image'] = $this->saveImage($request);
        }

        $gallery->update($data);

        $pesan = $request->hasFile('image')
        ? 'Foto dan data berhasil diperbarui.'
        : 'Data foto berhasil diperbarui.';

        return redirect()->route('user.galleries.index')->with('success', $pesan);
    }

    public function destroy(Gallery $gallery)
    {
        $this->authorizeOwner($gallery);

        $this->deleteImage($gallery->image);
        $gallery->delete();

        return redirect()->route('user.galleries.index')->with('success', 'Foto berhasil dihapus.');
    }

    // ---------- helper ----------

    // hanya pemilik yang boleh mengubah atau menghapus
    private function authorizeOwner(Gallery $gallery): void
    {
        abort_if($gallery->user_id !== auth()->id(), 403, 'Ini bukan foto milikmu.');
    }

    private function validated(Request $request, bool $isCreate): array
    {
        return $request->validate([
            'title'          => ['required', 'string', 'max:100'],
            'description'    => ['nullable', 'string', 'max:1000'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'image'          => [$isCreate ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'required'       => ':attribute wajib diisi.',
            'max'            => ':attribute terlalu panjang/besar (maks :max).',
            'exists'         => 'Destinasi yang dipilih tidak valid.',
            'image'          => 'File harus berupa gambar.',
            'mimes'          => 'Format foto harus JPG, JPEG, atau PNG.',
            'image.max'      => 'Ukuran foto maksimal 2 MB.',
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

    private function deleteImage(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
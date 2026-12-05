<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = auth()->user()->articles()->with('category')->latest()->paginate(8);

        return view('user.articles.index', compact('articles'));
    }

    public function create()
    {
        return view('user.articles.create', $this->options());
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['user_id'] = auth()->id();

        if ($request->hasFile('thumbnail')) {
            $data['thumbnail'] = $this->saveImage($request);
        }

        Article::create($data);

        return redirect()->route('user.articles.index')->with('success', 'Artikel berhasil dipublikasikan.');
    }

    public function edit(Article $article)
    {
        $this->authorizeOwner($article);

        return view('user.articles.edit', $this->options() + ['article' => $article]);
    }

    public function update(Request $request, Article $article)
    {
        $this->authorizeOwner($article);

        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            $this->deleteImage($article->thumbnail);
            $data['thumbnail'] = $this->saveImage($request);
        }

        $article->update($data);

        $pesan = $request->hasFile('thumbnail')
            ? 'Artikel dan thumbnail berhasil diperbarui.'
            : 'Artikel berhasil diperbarui.';

        return redirect()->route('user.articles.index')->with('success', $pesan);
    }

    public function destroy(Article $article)
    {
        $this->authorizeOwner($article);

        $this->deleteImage($article->thumbnail);
        $article->delete();

        return redirect()->route('user.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    // ---------- helper ----------

    private function authorizeOwner(Article $article): void
    {
        abort_if($article->user_id !== auth()->id(), 403, 'Ini bukan artikel milikmu.');
    }

    private function options(): array
    {
        return [
            'categories'   => Category::orderBy('name')->get(),
            'destinations' => Destination::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title'          => ['required', 'string', 'max:150'],
            'category_id'    => ['required', 'exists:categories,id'],
            'destination_id' => ['nullable', 'exists:destinations,id'],
            'content'        => ['required', 'string', 'min:20'],
            'thumbnail'      => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'required'      => ':attribute wajib diisi.',
            'max'           => ':attribute terlalu panjang/besar (maks :max).',
            'min'           => ':attribute minimal :min karakter.',
            'exists'        => ':attribute yang dipilih tidak valid.',
            'image'         => 'File harus berupa gambar.',
            'mimes'         => 'Format thumbnail harus JPG, JPEG, atau PNG.',
            'thumbnail.max' => 'Ukuran thumbnail maksimal 2 MB.',
        ], [
            'title' => 'Judul', 'category_id' => 'Kategori', 'destination_id' => 'Destinasi',
            'content' => 'Isi artikel', 'thumbnail' => 'Thumbnail',
        ]);
    }

    // slug unik: judul-artikel, judul-artikel-2, judul-artikel-3, ...
    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'artikel';
        $slug = $base;
        $i = 2;

        while (Article::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    private function saveImage(Request $request): string
    {
        $file = $request->file('thumbnail');
        $name = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/articles'), $name);

        return 'uploads/articles/' . $name;
    }

    private function deleteImage(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
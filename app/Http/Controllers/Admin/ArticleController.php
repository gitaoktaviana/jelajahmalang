<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with(['user', 'category'])->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($w) => $w->where('title', 'like', "%$q%")
                ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%$q%")));
        }
        if ($request->filled('kategori')) {
            $query->where('category_id', $request->kategori);
        }

        return view('admin.articles.index', [
            'articles'   => $query->paginate(10)->withQueryString(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.articles.create', $this->options());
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

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.edit', $this->options() + ['article' => $article]);
    }

    public function update(Request $request, Article $article)
    {
        $data = $this->validated($request);

        if ($request->hasFile('thumbnail')) {
            $this->deleteFile($article->thumbnail);
            $data['thumbnail'] = $this->saveImage($request);
        }

        // penulis asli dan slug tidak diubah
        $article->update($data);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $this->deleteFile($article->thumbnail);
        $article->delete();

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }

    // ---------- helper ----------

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

    private function deleteFile(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
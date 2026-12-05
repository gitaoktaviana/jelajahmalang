<div class="mb-2">
    <label class="form-label mb-1">Judul</label>
    <input type="text" name="title" value="{{ old('title', $article->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="row">
    <div class="col-md-6 mb-2">
        <label class="form-label mb-1">Kategori</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $article->category_id ?? '') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6 mb-2">
        <label class="form-label mb-1">Destinasi <small class="text-muted">(opsional)</small></label>
        <select name="destination_id" class="form-select @error('destination_id') is-invalid @enderror">
            <option value="">-- Tidak terkait destinasi --</option>
            @foreach($destinations as $d)
                <option value="{{ $d->id }}" @selected(old('destination_id', $article->destination_id ?? '') == $d->id)>{{ $d->name }}</option>
            @endforeach
        </select>
        @error('destination_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-2">
    <label class="form-label mb-1">Isi Artikel</label>
    <textarea name="content" rows="9" class="form-control @error('content') is-invalid @enderror">{{ old('content', $article->content ?? '') }}</textarea>
    @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    @if(isset($article) && $article->thumbnail)
        <img src="{{ asset($article->thumbnail) }}" class="rounded mb-2" style="height:100px" alt="thumbnail saat ini"><br>
    @endif
    <label class="form-label mb-1">Thumbnail <small class="text-muted">(opsional, JPG/JPEG/PNG, maks 2 MB){{ isset($article) ? ' — kosongkan jika tidak diganti' : '' }}</small></label>
    <input type="file" name="thumbnail" accept=".jpg,.jpeg,.png" class="form-control @error('thumbnail') is-invalid @enderror">
    @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
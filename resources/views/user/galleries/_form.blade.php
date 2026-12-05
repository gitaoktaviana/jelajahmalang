<div class="mb-2">
    <label class="form-label mb-1">Judul</label>
    <input type="text" name="title" value="{{ old('title', $gallery->title ?? '') }}" class="form-control @error('title') is-invalid @enderror">
    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-2">
    <label class="form-label mb-1">Destinasi <small class="text-muted">(opsional)</small></label>
    <select name="destination_id" class="form-select @error('destination_id') is-invalid @enderror">
        <option value="">-- Tidak terkait destinasi --</option>
        @foreach($destinations as $d)
            <option value="{{ $d->id }}" @selected(old('destination_id', $gallery->destination_id ?? '') == $d->id)>{{ $d->name }}</option>
        @endforeach
    </select>
    @error('destination_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-2">
    <label class="form-label mb-1">Deskripsi <small class="text-muted">(opsional)</small></label>
    <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $gallery->description ?? '') }}</textarea>
    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
<div class="mb-3">
    @isset($gallery)
        <img src="{{ asset($gallery->image) }}" class="rounded mb-2" style="height:120px" alt="foto saat ini">
    @endisset
    <label class="form-label mb-1">Foto <small class="text-muted">(JPG/JPEG/PNG, maks 2 MB){{ isset($gallery) ? ' — kosongkan jika tidak diganti' : '' }}</small></label>
    <input type="file" name="image" accept=".jpg,.jpeg,.png" class="form-control @error('image') is-invalid @enderror">
    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
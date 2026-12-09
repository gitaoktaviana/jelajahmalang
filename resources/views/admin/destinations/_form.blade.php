<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label mb-1">Nama Destinasi</label>
        <input type="text" name="name" value="{{ old('name', $destination->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4">
        <label class="form-label mb-1">Kategori</label>
        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $destination->category_id ?? '') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label mb-1">Lokasi <small class="text-muted">(contoh: Jl. Semeru, Kota Malang)</small></label>
        <input type="text" name="location" value="{{ old('location', $destination->location ?? '') }}" class="form-control @error('location') is-invalid @enderror">
        @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label mb-1">Deskripsi</label>
        <textarea name="description" rows="6" class="form-control @error('description') is-invalid @enderror">{{ old('description', $destination->description ?? '') }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        @if(isset($destination) && $destination->cover)
            <img src="{{ asset($destination->cover) }}" class="rounded mb-2" style="height:110px" alt="cover saat ini"><br>
        @endif
        <label class="form-label mb-1">Cover <small class="text-muted">(opsional, JPG/JPEG/PNG, maks 2 MB){{ isset($destination) ? ' — kosongkan jika tidak diganti' : '' }}</small></label>
        <input type="file" name="cover" accept=".jpg,.jpeg,.png" class="form-control @error('cover') is-invalid @enderror">
        @error('cover')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
<div class="mb-3">
    <label for="title" class="form-label">Judul</label>
    <input type="text" id="title" name="title" value="{{ old('title', $gallery->title ?? '') }}"
           class="form-control @error('title') is-invalid @enderror" maxlength="100" required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="destination_id" class="form-label">Destinasi</label>
    <select id="destination_id" name="destination_id"
            class="form-select @error('destination_id') is-invalid @enderror">
        <option value="">-- Pilih Destinasi (Opsional) --</option>
        @foreach($destinations ?? [] as $d)
            <option value="{{ $d->id }}" @selected(old('destination_id', $gallery->destination_id ?? '') == $d->id)>
                {{ $d->name }}
            </option>
        @endforeach
    </select>
    @error('destination_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" rows="4"
              class="form-control @error('description') is-invalid @enderror" maxlength="1000">{{ old('description', $gallery->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="image" class="form-label">Foto</label>
    <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,image/jpeg,image/png"
           class="form-control @error('image') is-invalid @enderror">
    <div class="form-text">Format JPG, JPEG, atau PNG, maksimal 2 MB.</div>
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if(!empty($gallery?->image))
        <div class="mt-2">
            <img src="{{ asset($gallery->image) }}" alt="{{ $gallery->title }}" style="max-height:140px" class="img-thumbnail">
        </div>
    @endif
</div>
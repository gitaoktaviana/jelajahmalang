@php $isSelf = isset($user) && $user->id === auth()->id(); @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label mb-1">Nama Lengkap</label>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control @error('name') is-invalid @enderror">
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label mb-1">NPM</label>
        <input type="text" name="npm" value="{{ old('npm', $user->npm ?? '') }}" class="form-control @error('npm') is-invalid @enderror">
        @error('npm')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-12">
        <label class="form-label mb-1">Alamat</label>
        <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address ?? '') }}</textarea>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label mb-1">Telepon</label>
        <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="081234567890">
        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label mb-1">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control @error('email') is-invalid @enderror">
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label mb-1">Password {!! isset($user) ? '<small class="text-muted">(kosongkan jika tidak diganti)</small>' : '' !!}</label>
        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-6">
        <label class="form-label mb-1">Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label mb-1">Role</label>
        <select name="role" class="form-select @error('role') is-invalid @enderror" @disabled($isSelf)>
            <option value="user" @selected(old('role', $user->role ?? 'user') == 'user')>User</option>
            <option value="admin" @selected(old('role', $user->role ?? '') == 'admin')>Admin</option>
        </select>
        @if($isSelf)<input type="hidden" name="role" value="admin">@endif
        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                   @checked(old('is_active', $user->is_active ?? true)) @disabled($isSelf)>
            <label class="form-check-label" for="is_active">Akun aktif</label>
        </div>
    </div>
    <div class="col-md-4">
        @if(isset($user) && $user->photo)
            <img src="{{ asset($user->photo) }}" class="rounded-circle mb-1" style="width:48px;height:48px;object-fit:cover" alt="">
        @endif
        <label class="form-label mb-1">Foto <small class="text-muted">(opsional, maks 2 MB)</small></label>
        <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control @error('photo') is-invalid @enderror">
        @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>
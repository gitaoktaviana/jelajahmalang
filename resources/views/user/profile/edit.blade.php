@extends('layouts.guest')
@section('title', 'Edit Profil')

@section('content')
<div class="container mt-4">
    @include('user.partials.menu')

    <div class="row g-4">
        {{-- Form data profil --}}
        <div class="col-lg-7">
            <div class="card card-jm"><div class="card-body p-4">
                <h4 class="text-jm mb-3">Edit Data Profil</h4>
                <form method="POST" action="{{ route('user.profile.update') }}" enctype="multipart/form-data" novalidate>
                    @csrf @method('PUT')

                    <div class="mb-2">
                        <label class="form-label mb-1">NPM <small class="text-muted">(tidak dapat diubah)</small></label>
                        <input type="text" value="{{ $user->npm }}" class="form-control" disabled>
                    </div>
                    <div class="mb-2">
                        <label class="form-label mb-1">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label mb-1">Alamat</label>
                        <textarea name="address" rows="2" class="form-control @error('address') is-invalid @enderror">{{ old('address', $user->address) }}</textarea>
                        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-1">Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label mb-1">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3 d-flex align-items-center gap-3">
                        @if($user->photo)
                            <img src="{{ asset($user->photo) }}" class="rounded-circle" style="width:64px;height:64px;object-fit:cover" alt="foto">
                        @endif
                        <div class="flex-grow-1">
                            <label class="form-label mb-1">Ganti Foto <small class="text-muted">(opsional, JPG/PNG, maks 2 MB)</small></label>
                            <input type="file" name="photo" accept=".jpg,.jpeg,.png" class="form-control @error('photo') is-invalid @enderror">
                            @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <button class="btn btn-accent">Simpan Perubahan</button>
                    <a href="{{ route('user.profile') }}" class="btn btn-link">Batal</a>
                </form>
            </div></div>
        </div>

        {{-- Form ganti password --}}
        <div class="col-lg-5">
            <div class="card card-jm"><div class="card-body p-4">
                <h4 class="text-jm mb-3">Ganti Password</h4>
                <form method="POST" action="{{ route('user.profile.password') }}" novalidate>
                    @csrf @method('PUT')
                    <div class="mb-2">
                        <label class="form-label mb-1">Password Lama</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror">
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-2">
                        <label class="form-label mb-1">Password Baru</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label mb-1">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                    <button class="btn btn-accent">Ganti Password</button>
                </form>
            </div></div>
        </div>
    </div>
</div>
@endsection
<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        return view('user.profile.show', ['user' => auth()->user()]);
    }

    public function edit()
    {
        return view('user.profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name'    => ['required', 'string', 'max:100'],
            'address' => ['required', 'string', 'max:255'],
            'phone'   => ['required', 'regex:/^(08|62)[0-9]{8,12}$/'],
            'email'   => ['required', 'email:rfc', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/', 'max:100',
                          Rule::unique('users', 'email')->ignore($user->id)],
            'photo'   => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'required'    => ':attribute wajib diisi.',
            'max'         => ':attribute terlalu panjang/besar (maks :max).',
            'unique'      => ':attribute sudah dipakai akun lain.',
            'image'       => 'File harus berupa gambar.',
            'mimes'       => 'Format foto harus JPG, JPEG, atau PNG.',
            'photo.max'   => 'Ukuran foto maksimal 2 MB.',
            'phone.regex' => 'Format telepon harus diawali 08 atau 62, 10-14 digit.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Format email harus xxx@xxx.xxx.',
        ], [
            'name' => 'Nama', 'address' => 'Alamat', 'phone' => 'Telepon',
            'email' => 'Email', 'photo' => 'Foto',
        ]);

        if ($request->hasFile('photo')) {
            // hapus foto lama
            if ($user->photo && file_exists(public_path($user->photo))) {
                @unlink(public_path($user->photo));
            }
            $file = $request->file('photo');
            $filename = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/users'), $filename);
            $data['photo'] = 'uploads/users/' . $filename;
        } else {
            unset($data['photo']);
        }

        $user->update($data);

        return redirect()->route('user.profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ], [
            'required'                 => ':attribute wajib diisi.',
            'current_password'         => 'Password lama salah.',
            'min'                      => ':attribute minimal :min karakter.',
            'confirmed'                => 'Konfirmasi password tidak sama.',
            'different'                => 'Password baru harus berbeda dari password lama.',
        ], [
            'current_password' => 'Password lama', 'password' => 'Password baru',
        ]);

        // di-hash otomatis oleh cast 'hashed' pada model User
        $request->user()->update(['password' => $request->password]);

        return redirect()->route('user.profile')->with('success', 'Password berhasil diganti.');
    }
}
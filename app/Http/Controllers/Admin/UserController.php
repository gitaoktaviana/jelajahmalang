<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query()->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(fn ($w) => $w->where('name', 'like', "%$q%")
                ->orWhere('npm', 'like', "%$q%")
                ->orWhere('email', 'like', "%$q%"));
        }
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        return view('admin.users.index', [
            'users' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(null), $this->messages(), $this->attributes());

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $data['photo'] = $this->saveImage($request);
        } else {
            unset($data['photo']);
        }

        User::create($data); // password di-hash otomatis oleh cast 'hashed'

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->rules($user), $this->messages(), $this->attributes());

        $data['is_active'] = $request->boolean('is_active');

        // admin tidak boleh menurunkan role atau menonaktifkan dirinya sendiri
        if ($user->id === auth()->id()) {
            $data['role'] = 'admin';
            $data['is_active'] = true;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if ($request->hasFile('photo')) {
            $this->deleteFile($user->photo);
            $data['photo'] = $this->saveImage($request);
        } else {
            unset($data['photo']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function toggle(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat menonaktifkan akunmu sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Akun ' . $user->name . ' berhasil ' . ($user->is_active ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Kamu tidak dapat menghapus akunmu sendiri.');
        }

        // hapus file milik user (data tabel ikut terhapus lewat cascade)
        foreach ($user->galleries as $g) { $this->deleteFile($g->image); }
        foreach ($user->articles as $a) { $this->deleteFile($a->thumbnail); }
        $this->deleteFile($user->photo);

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Pengguna berhasil dihapus.');
    }

    // ---------- helper ----------

    private function rules(?User $user): array
    {
        $id = $user?->id;

        return [
            'name'     => ['required', 'string', 'max:100'],
            'npm'      => ['required', 'regex:/^[0-9]{8,15}$/', Rule::unique('users', 'npm')->ignore($id)],
            'address'  => ['required_if:role,user', 'nullable', 'string', 'max:255'],
            'phone'    => ['required_if:role,user', 'nullable', 'regex:/^(08|62)[0-9]{8,12}$/'],
            'email'    => ['required', 'email:rfc', 'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/', 'max:100', Rule::unique('users', 'email')->ignore($id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
            'role'     => ['required', Rule::in(['admin', 'user'])],
            'photo'    => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'required'    => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi untuk akun user.',
            'max'         => ':attribute terlalu panjang/besar (maks :max).',
            'min'         => ':attribute minimal :min karakter.',
            'unique'      => ':attribute sudah terdaftar.',
            'confirmed'   => 'Konfirmasi password tidak sama.',
            'in'          => 'Role tidak valid.',
            'image'       => 'File harus berupa gambar.',
            'mimes'       => 'Format foto harus JPG, JPEG, atau PNG.',
            'photo.max'   => 'Ukuran foto maksimal 2 MB.',
            'npm.regex'   => 'NPM harus angka 8-15 digit.',
            'phone.regex' => 'Format telepon harus diawali 08 atau 62, 10-14 digit.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Format email harus xxx@xxx.xxx.',
        ];
    }

    private function attributes(): array
    {
        return [
            'name' => 'Nama', 'npm' => 'NPM', 'address' => 'Alamat', 'phone' => 'Telepon',
            'email' => 'Email', 'password' => 'Password', 'role' => 'Role', 'photo' => 'Foto',
        ];
    }

    private function saveImage(Request $request): string
    {
        $file = $request->file('photo');
        $name = time() . '_' . Str::random(8) . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/users'), $name);

        return 'uploads/users/' . $name;
    }

    private function deleteFile(?string $path): void
    {
        if ($path && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
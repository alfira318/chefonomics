<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserManagementController extends Controller
{
    /**
     * Tampilkan daftar akun Admin dan Guru langsung dari database.
     * Akun Siswa dikecualikan dari halaman ini karena mendaftar secara mandiri melalui registrasi publik.
     */
    public function index(Request $request)
    {
        // Query HANYA role 'admin' dan 'guru' langsung dari tabel users di database
        $query = User::whereIn('role', ['admin', 'guru']);

        // Filter spesifik berdasarkan peran Admin atau Guru jika dipilih oleh pengguna
        if ($request->filled('role') && in_array(strtolower($request->role), ['admin', 'guru'])) {
            $query->where('role', strtolower($request->role));
        }

        // Pencarian data riil (Nama, Email, Username, No Telepon)
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Statistik riil dari database (hanya Admin & Guru)
        $totalPendidikAdmin = User::whereIn('role', ['admin', 'guru'])->count();
        $totalAdmin         = User::where('role', 'admin')->count();
        $totalGuru          = User::where('role', 'guru')->count();

        // Ambil data pengguna aktual dengan pagination
        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact(
            'users',
            'totalPendidikAdmin',
            'totalAdmin',
            'totalGuru'
        ));
    }

    /**
     * Simpan akun Guru atau Admin baru ke dalam tabel users yang sudah ada.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'username' => 'nullable|string|min:3|max:50|unique:users,username',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:admin,guru',
            'phone'    => 'nullable|string|max:20',
        ], [
            'name.required'     => 'Nama lengkap wajib diisi!',
            'email.required'    => 'Alamat email wajib diisi!',
            'email.email'       => 'Format email tidak valid!',
            'email.unique'      => 'Email ini sudah terdaftar!',
            'username.unique'   => 'Username ini sudah digunakan!',
            'password.required' => 'Kata sandi wajib diisi!',
            'password.min'      => 'Kata sandi minimal 6 karakter!',
            'role.required'     => 'Role pengguna wajib dipilih!',
            'role.in'           => 'Role hanya boleh Guru Pengajar atau Administrator!',
        ]);

        // Generate username unik jika dikosongkan
        if ($request->filled('username')) {
            $username = Str::slug($request->username, '');
        } else {
            $emailParts = explode('@', $request->email);
            $baseName = Str::slug($emailParts[0], '');
            if (empty($baseName)) {
                $baseName = strtolower($request->role);
            }
            $username = substr($baseName, 0, 12);
        }

        $uniqueUsername = $username;
        $counter = 1;
        while (User::where('username', $uniqueUsername)->exists()) {
            $uniqueUsername = substr($username, 0, 10) . $counter;
            $counter++;
        }

        $user = User::create([
            'name'     => $request->name,
            'username' => $uniqueUsername,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => strtolower($request->role),
        ]);

        $roleLabel = strtolower($user->role) === 'guru' ? 'Guru Pengajar' : 'Administrator';

        return redirect()->route('admin.users.index')->with('success', "Akun {$roleLabel} ({$user->name}) berhasil dibuat dan dapat langsung digunakan untuk login.");
    }

    /**
     * Perbarui data akun Guru atau Admin yang sudah ada di database.
     */
    public function update(Request $request, User $user)
    {
        // Pastikan hanya akun admin atau guru yang dikelola di sini
        if (!in_array(strtolower($user->role), ['admin', 'guru'])) {
            return back()->withInput()->with('error', 'Aksi ditolak! Pengguna ini bukan akun Admin atau Guru.');
        }

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email,' . $user->id,
            'username' => 'nullable|string|min:3|max:50|unique:users,username,' . $user->id,
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:admin,guru',
            'phone'    => 'nullable|string|max:20',
        ], [
            'name.required'   => 'Nama lengkap wajib diisi!',
            'email.required'  => 'Alamat email wajib diisi!',
            'email.email'     => 'Format email tidak valid!',
            'email.unique'    => 'Email ini sudah digunakan oleh akun lain!',
            'username.unique' => 'Username ini sudah digunakan oleh akun lain!',
            'password.min'    => 'Kata sandi baru minimal 6 karakter!',
            'role.required'   => 'Role pengguna wajib dipilih!',
            'role.in'         => 'Role hanya boleh Guru Pengajar atau Administrator!',
        ]);

        // Proteksi: Pengguna tidak dapat mengubah perannya sendiri
        if ($user->id === Auth::id() && strtolower($request->role) !== strtolower($user->role)) {
            return back()->withInput()->with('error', 'Aksi ditolak! Anda tidak dapat mengubah peran/role akun Anda sendiri.');
        }

        // Proteksi: Akun Admin Utama ID 1 tidak boleh diubah rolenya
        if ($user->id === 1 && strtolower($request->role) !== 'admin') {
            return back()->withInput()->with('error', 'Role Administrator Utama (ID 1) tidak dapat diubah ke role lain.');
        }

        $data = [
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => strtolower($request->role),
            'phone' => $request->phone,
        ];

        if ($request->filled('username')) {
            $data['username'] = Str::slug($request->username, '');
        }

        // Perbarui kata sandi hanya jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', "Data pengguna {$user->name} berhasil diperbarui.");
    }

    /**
     * Hapus akun Guru atau Admin dengan proteksi keamanan.
     */
    public function destroy(User $user)
    {
        // Pastikan hanya akun admin atau guru yang dikelola di sini
        if (!in_array(strtolower($user->role), ['admin', 'guru'])) {
            return back()->withInput()->with('error', 'Aksi ditolak! Pengguna ini bukan akun Admin atau Guru.');
        }

        // Proteksi 1: Tidak bisa menghapus diri sendiri yang sedang login
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Aksi ditolak! Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.');
        }

        // Proteksi 2: Tidak bisa menghapus Administrator Utama (ID 1)
        if ($user->id === 1) {
            return back()->with('error', 'Aksi ditolak! Akun Administrator Utama (ID 1) dilindungi sistem dan tidak dapat dihapus.');
        }

        try {
            $userName = $user->name;
            $user->delete();
            return redirect()->route('admin.users.index')->with('success', "Akun pengguna {$userName} berhasil dihapus dari sistem.");
        } catch (\Illuminate\Database\QueryException $e) {
            return back()->with('error', "Pengguna {$user->name} tidak dapat dihapus karena memiliki rekam data relasional (resep atau log produksi) yang tersimpan.");
        }
    }
}

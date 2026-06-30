<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Hanya owner yang bisa akses semua method di controller ini.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            $user = Auth::user();
            $role = $user instanceof User ? (string) $user->getAttribute('role') : '';
            if (!$user instanceof User || $role !== User::ROLE_OWNER) {
                abort(403, 'Akses ditolak. Hanya Owner yang dapat mengelola pengguna.');
            }
            return $next($request);
        });
    }

    /**
     * Tampilkan daftar semua user.
     */
    public function index()
    {
        $search = trim((string) request()->input('q', ''));
        $role = request()->input('role');

        $users = User::query()
            ->withCount('transactions')
            ->when(
                $search !== '',
                fn (Builder $query) => $query->where(function (Builder $nestedQuery) use ($search): void {
                    $nestedQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                })
            )
            ->when(
                in_array($role, [User::ROLE_OWNER, User::ROLE_STAFF], true),
                fn (Builder $query) => $query->where('role', $role)
            )
            ->orderByRaw('CASE role WHEN ? THEN 0 ELSE 1 END', [User::ROLE_OWNER])
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => User::count(),
            'owners' => User::where('role', User::ROLE_OWNER)->count(),
            'staff' => User::where('role', User::ROLE_STAFF)->count(),
        ];

        return view('users.index', [
            'users' => $users,
            'stats' => $stats,
            'search' => $search,
            'role' => $role,
        ]);
    }

    /**
     * Simpan user baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'string', 'email', 'max:100', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah digunakan oleh pengguna lain.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => User::ROLE_STAFF,
        ]);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Tampilkan form edit user.
     */
    public function edit(User $user)
    {
        return view('users.edit', [
            'user' => $user,
        ]);
    }

    /**
     * Update data user.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'string', 'email', 'max:100', 'unique:users,email,' . $user->getKey()],
            'role'     => ['required', 'in:' . User::ROLE_OWNER . ',' . User::ROLE_STAFF],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah digunakan oleh pengguna lain.',
            'password.min'       => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $role = $user->isOwner() ? User::ROLE_OWNER : $request->input('role');

        $payload = [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'role' => $role,
        ];

        if ($request->filled('password')) {
            $payload['password'] = Hash::make($request->input('password'));
        }

        $user->update($payload);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }


    /**
     * Hapus user.
     * Tidak bisa menghapus diri sendiri.
     */
    public function destroy(User $user)
    {
        if ($user->getKey() === Auth::id()) {
            return redirect()->route('users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        if ($user->isOwner()) {
            return redirect()->route('users.index')
                ->with('error', 'Akun owner tidak bisa dihapus dari halaman ini.');
        }

        if ($user->transactions()->exists()) {
            return redirect()->route('users.index')
                ->with('error', 'Akun ini tidak bisa dihapus karena masih punya transaksi.');
        }

        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
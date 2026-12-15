<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class KelolaakunController extends Controller
{
    // Menampilkan daftar akun user
    public function index(Request $request)
    {
        $query = User::query();

        // Hanya menampilkan akun user
        $query->where('role', 'user');

        // Pencarian nama dan email
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Filter role
        if ($request->filled('role') && $request->role === 'user') {
            $query->where('role', 'user');
        }

        $users = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalUser = User::where('role', 'user')->count();

        return view('admins.users.index', compact(
            'users',
            'totalUser'
        ));
    }

    // Menampilkan detail user beserta ulasan produk
    public function show(string $id)
    {
        $user = User::where('role', 'user')
            ->with([
                'ulasans.produk',
                'ulasans.order',
            ])
            ->withCount('ulasans')
            ->findOrFail($id);

        return view('admins.users.show', compact('user'));
    }

    // Menampilkan form edit
    public function edit(string $id)
    {
        $user = User::where('role', 'user')->findOrFail($id);

        return view('admins.users.edit', compact('user'));
    }

    // Menyimpan perubahan data
    public function update(Request $request, string $id)
    {
        $user = User::where('role', 'user')->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'no_hp' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data akun berhasil diperbarui.');
    }

    // Menghapus akun
    public function destroy(string $id)
    {
        $user = User::where('role', 'user')->findOrFail($id);

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class PembeliController extends Controller
{
    private function pastikanPembeli(User $user): void
    {
        abort_unless($user->role === 'pembeli', 404);
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $pembelis = User::where('role', 'pembeli')
            ->withCount('pesanans')
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
            }))
            ->latest()
            ->get();

        return view('admin.pembeli.index', compact('pembelis', 'q'));
    }

    public function toggleAktif(User $user)
    {
        $this->pastikanPembeli($user);
        $user->update(['aktif' => ! $user->aktif]);

        return back()->with('success', 'Akun '.$user->name.($user->aktif ? ' diaktifkan.' : ' dinonaktifkan.'));
    }

    public function destroy(User $user)
    {
        $this->pastikanPembeli($user);

        // Pernah memesan: nonaktifkan saja agar riwayat pesanan tetap utuh
        if ($user->pesanans()->exists()) {
            $user->update(['aktif' => false]);
            return back()->with('success', 'Pembeli sudah punya riwayat pesanan, jadi akunnya dinonaktifkan (tidak dihapus).');
        }

        $user->delete();

        return back()->with('success', 'Akun pembeli dihapus.');
    }
}

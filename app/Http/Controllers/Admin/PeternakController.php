<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeternakProfile;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PeternakController extends Controller
{
    private function pastikanPeternak(User $user): void
    {
        abort_unless($user->role === 'peternak', 404);
    }

    private function aturan(?User $user = null): array
    {
        return [
            'name'       => ['required', 'string', 'max:100'],
            'email'      => ['required', 'email', 'max:150', 'unique:users,email'.($user ? ','.$user->id : '')],
            'password'   => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'no_hp'      => ['nullable', 'string', 'max:20'],
            'nama_kolam' => ['required', 'string', 'max:100'],
            'lokasi'     => ['required', 'string', 'max:150'],
            'komoditas'  => ['nullable', 'string', 'max:150'],
        ];
    }

    public function index()
    {
        $peternaks = User::where('role', 'peternak')
            ->with('peternakProfile')
            ->withCount('produks')
            ->latest()
            ->get();

        return view('admin.peternak.index', compact('peternaks'));
    }

    public function create()
    {
        return view('admin.peternak.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => $data['email'],
                'password' => Hash::make($data['password']),
                'role'     => 'peternak',
                'no_hp'    => $data['no_hp'] ?? null,
                'alamat'   => $data['lokasi'],
                'aktif'    => true,
            ]);
            PeternakProfile::create([
                'user_id'    => $user->id,
                'nama_kolam' => $data['nama_kolam'],
                'lokasi'     => $data['lokasi'],
                'komoditas'  => $data['komoditas'] ?? null,
            ]);
        });

        return redirect()->route('admin.peternak.index')->with('success', 'Peternak berhasil ditambahkan.');
    }

    public function edit(User $peternak)
    {
        $this->pastikanPeternak($peternak);
        $peternak->load('peternakProfile');

        return view('admin.peternak.edit', compact('peternak'));
    }

    public function update(Request $request, User $peternak)
    {
        $this->pastikanPeternak($peternak);
        $data = $request->validate($this->aturan($peternak));

        DB::transaction(function () use ($data, $peternak) {
            $peternak->fill([
                'name'   => $data['name'],
                'email'  => $data['email'],
                'no_hp'  => $data['no_hp'] ?? null,
                'alamat' => $data['lokasi'],
            ]);
            if (! empty($data['password'])) {
                $peternak->password = Hash::make($data['password']);
            }
            $peternak->save();

            PeternakProfile::updateOrCreate(
                ['user_id' => $peternak->id],
                ['nama_kolam' => $data['nama_kolam'], 'lokasi' => $data['lokasi'], 'komoditas' => $data['komoditas'] ?? null]
            );
        });

        return redirect()->route('admin.peternak.index')->with('success', 'Data peternak diperbarui.');
    }

    public function toggleAktif(User $peternak)
    {
        $this->pastikanPeternak($peternak);
        $peternak->update(['aktif' => ! $peternak->aktif]);

        // Peternak dinonaktifkan: produknya ikut disembunyikan dari katalog
        if (! $peternak->aktif) {
            Produk::where('peternak_id', $peternak->id)->where('status', 'aktif')->update(['status' => 'nonaktif']);
            return back()->with('success', "Akun {$peternak->name} dinonaktifkan dan produknya disembunyikan.");
        }

        return back()->with('success', "Akun {$peternak->name} diaktifkan. Aktifkan kembali produknya di menu Produk jika perlu.");
    }

    public function destroy(User $peternak)
    {
        $this->pastikanPeternak($peternak);

        // Punya produk (mungkin sudah pernah dipesan): nonaktifkan saja, jangan hapus
        if ($peternak->produks()->exists()) {
            $peternak->update(['aktif' => false]);
            Produk::where('peternak_id', $peternak->id)->update(['status' => 'nonaktif']);
            return back()->with('success', 'Peternak masih punya produk, jadi akunnya dinonaktifkan (tidak dihapus).');
        }

        $peternak->delete();

        return back()->with('success', 'Peternak dihapus.');
    }
}

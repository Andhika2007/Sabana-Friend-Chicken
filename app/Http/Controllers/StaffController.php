<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $staff = User::query()
            ->with('role')
            ->whereHas('role', fn ($query) => $query->where('role_name', 'staff'))
            ->when($search !== '', fn ($query) => $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            }))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('staff.index', compact('staff', 'search'));
    }

    public function edit(User $staff)
    {
        $this->ensureStaff($staff);

        return view('staff.edit', compact('staff'));
    }

    public function update(Request $request, User $staff)
    {
        $this->ensureStaff($staff);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:100',
                Rule::unique('users', 'email')->ignore($staff->id),
            ],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $staff->name = $validated['name'];
        $staff->email = $validated['email'];

        if (!empty($validated['password'])) {
            $staff->password = Hash::make($validated['password']);
        }

        $staff->save();

        return redirect()->route('staff.index')
            ->with('success', 'Data karyawan berhasil diperbarui.');
    }

    public function destroy(User $staff)
    {
        $this->ensureStaff($staff);

        if ($staff->id === auth()->id()) {
            return back()->with('error', 'Akun yang sedang digunakan tidak dapat dihapus.');
        }

        // Hindari penghapusan karyawan yang mempunyai catatan operasional.
        // Jangan menghapus transaksi, produksi, atau riwayat stok secara cascade.
        $relatedTables = [
            'transactions',
            'production_batches',
            'stock_movements',
            'product_stock_movements',
        ];

        foreach ($relatedTables as $table) {
            if (DB::table($table)->where('user_id', $staff->id)->exists()) {
                return back()->with('error',
                    'Karyawan sudah memiliki riwayat operasional dan tidak boleh dihapus. ' .
                    'Sebaiknya akun dinonaktifkan melalui fitur nonaktif akun yang dapat ditambahkan nanti.'
                );
            }
        }

        try {
            $staff->delete();
        } catch (QueryException $exception) {
            // Tidak menampilkan detail SQL ke pengguna.
            return back()->with('error',
                'Karyawan tidak dapat dihapus karena masih digunakan pada data lain.'
            );
        }

        return redirect()->route('staff.index')
            ->with('success', 'Akun karyawan berhasil dihapus.');
    }

    private function ensureStaff(User $user): void
    {
        abort_unless($user->role()->where('role_name', 'staff')->exists(), 404);
    }
}

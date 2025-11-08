<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;

class MemberController extends Controller
{
    /**
     * Menampilkan daftar anggota
     */
    public function index(Request $request)
    {
        $query = Member::query();

        // Pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sorting
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'join_date_asc':
                $query->orderBy('join_date', 'asc');
                break;
            case 'join_date_desc':
                $query->orderBy('join_date', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $members = $query->paginate(15);

        // Statistik
        $totalMembers = Member::count();
        $activeMembers = Member::where('status', 'Aktif')->count();
        $inactiveMembers = Member::where('status', 'Nonaktif')->count();
        $newMembersThisMonth = Member::whereYear('join_date', now()->year)
            ->whereMonth('join_date', now()->month)
            ->count();

        return view('members.index', compact(
            'members',
            'totalMembers',
            'activeMembers',
            'inactiveMembers',
            'newMembersThisMonth'
        ));
    }

    /**
     * Form tambah anggota
     */
    public function create()
    {
        return view('members.create');
    }

    /**
     * Simpan anggota baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|string|email|max:255|unique:members,email',
            'phone'      => 'required|string|max:20',
            'address'    => 'required|string',
            'birth_date' => 'nullable|date',
            'gender'     => 'required|in:Laki-laki,Perempuan',
            'status'     => 'nullable|in:Aktif,Nonaktif',
        ]);

        $validated['join_date'] = now()->toDateString();
        $validated['status'] = $validated['status'] ?? 'Aktif';

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota baru berhasil ditambahkan!');
    }

    /**
     * Detail anggota
     */
    public function show($id)
    {
        try {
            $member = Member::findOrFail($id);

            $totalBorrows = $member->borrows()->count();
            $activeBorrows = $member->borrows()->whereIn('status', ['borrowed', 'overdue'])->count();
            $returnedBorrows = $member->borrows()->where('status', 'returned')->count();

            $recentBorrows = $member->borrows()->with('book')->latest()->take(5)->get();

            return view('members.show', compact(
                'member',
                'totalBorrows',
                'activeBorrows',
                'returnedBorrows',
                'recentBorrows'
            ));
        } catch (\Exception $e) {
            Log::error('Error show member: ' . $e->getMessage());
            return redirect()->route('members.index')
                ->with('error', 'Data anggota tidak ditemukan.');
        }
    }

    /**
     * Form edit anggota
     */
    public function edit($id)
    {
        try {
            $member = Member::findOrFail($id);
            return view('members.edit', compact('member'));
        } catch (\Exception $e) {
            Log::error('Error edit member: ' . $e->getMessage());
            return redirect()->route('members.index')
                ->with('error', 'Data anggota tidak ditemukan.');
        }
    }

    /**
     * Update anggota
     */
    public function update(Request $request, $id)
    {
        try {
            $member = Member::findOrFail($id);

            $validated = $request->validate([
                'name'       => 'required|string|max:255',
                'email'      => 'required|string|email|max:255|unique:members,email,' . $member->id,
                'phone'      => 'required|string|max:20',
                'address'    => 'required|string',
                'birth_date' => 'nullable|date',
                'gender'     => 'required|in:Laki-laki,Perempuan',
                'status'     => 'required|in:Aktif,Nonaktif',
            ]);

            // Pastikan nilai status terkirim
            if (!$request->has('status')) {
                Log::warning("Update member ID {$id}: status tidak terkirim!");
            }

            $member->update($validated);

            return redirect()->route('members.index')
                ->with('success', 'Data anggota berhasil diperbarui!');
        } catch (\Exception $e) {
            Log::error('Gagal update member: ' . $e->getMessage());
            return redirect()->route('members.index')
                ->with('error', 'Gagal memperbarui data anggota.');
        }
    }

    /**
     * Hapus anggota
     */
    public function destroy($id)
    {
        try {
            $member = Member::findOrFail($id);

            $activeBorrows = $member->borrows()
                ->whereIn('status', ['borrowed', 'overdue'])
                ->count();

            if ($activeBorrows > 0) {
                return redirect()->route('members.index')
                    ->with('error', 'Anggota masih memiliki ' . $activeBorrows . ' peminjaman aktif.');
            }

            $member->delete();

            return redirect()->route('members.index')
                ->with('success', 'Anggota berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Gagal hapus member: ' . $e->getMessage());
            return redirect()->route('members.index')
                ->with('error', 'Gagal menghapus data anggota.');
        }
    }

    /**
     * Ambil detail anggota via AJAX
     */
    public function getMemberDetails($id)
    {
        try {
            $member = Member::findOrFail($id);

            return response()->json([
                'success' => true,
                'data' => $member
            ]);
        } catch (\Exception $e) {
            Log::error('Error getMemberDetails: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Data anggota tidak ditemukan.'
            ], 404);
        }
    }

    /**
     * Export data anggota (belum aktif)
     */
    public function export()
    {
        return redirect()->route('members.index')
            ->with('info', 'Fitur export akan segera tersedia.');
    }
}

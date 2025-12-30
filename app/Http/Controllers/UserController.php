<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Staff_Province;
use App\Models\Report;
use App\Models\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{


    public function index()
    {
        // Ambil jumlah pengaduan
        $reportCount = Report::count();

        // Ambil jumlah tanggapan
        $responseCount = Response::count();
        // Kirim data ke tampilan
        return view('hstaff.index', compact('reportCount', 'responseCount'));
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();

        if (!$user->staff_Provinces) {
            return redirect()->back()->withErrors('Data provinsi tidak ditemukan untuk pengguna ini.');
        }

        $province = Auth::user()->staff_Provinces->province;

        $staffs = User::where('role', 'STAFF')
            ->whereHas('Staff_Provinces', function ($query) use ($province) {
                $query->where('province', $province);
            })
            ->with('Staff_Provinces')
            ->get();

        return view('hstaff.create', compact('staffs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:users,email',
        ]);

        $province = Auth::user()->Staff_Provinces->province;

        $user = User::create([
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'STAFF',
        ]);

        Staff_Province::create([
            'user_id' => $user->id,
            'province' => $province,
        ]);

        return redirect()->back()->with('success', 'Staff berhasil ditambahkan.');
    }

    public function manageStaff() {}


    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    // Reset password menjadi 4 kata awal dari email
    public function resetPassword(User $user)
    {
        $emailParts = explode('@', $user->email);
        $newPassword = substr($emailParts[0], 0, 4) . '1234';
        $user->update(['password' => Hash::make($newPassword)]);

        return redirect()->route('staff.index')->with('success', 'Password berhasil direset.');
    }

    // Menghapus staff jika belum pernah tertaut dengan tanggapan pengaduan
    public function destroy(User $user)
    {
        if (Response::where('staff_id', $user->id)->exists()) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus staff yang memiliki tanggapan.');
        }

        $user->delete();
        return redirect()->route('staff.create')->with('success', 'Staff berhasil dihapus.');
    }
}

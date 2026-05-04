<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

// Library QR Code
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AdminController extends Controller
{
    /**
     * Dashboard Admin
     */
    public function dashboard()
    {
        $total_peserta = User::where('role', 'peserta')->count();
        $attendances = Attendance::with(['user.participant'])
                        ->orderBy('tanggal', 'desc')
                        ->orderBy('jam_masuk', 'desc')
                        ->take(5)
                        ->get();

        return view('admin.dashboard', compact('total_peserta', 'attendances'));
    }

    /**
     * Daftar Semua Peserta
     */
    public function index()
    {
        $participants = User::where('role', 'peserta')->with('participant')->get();
        return view('admin.participants', compact('participants'));
    }

    /**
     * Form Tambah Peserta
     */
    public function createParticipant()
    {
        return view('admin.participants_create');
    }

    /**
     * Simpan Peserta Baru
     */
    public function storeParticipant(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'sekolah'  => 'required|string|max:255',
            'phone'    => 'required|string|max:20',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => 'peserta',
        ]);

        $user->participant()->create([
            'sekolah' => $request->sekolah,
            'phone'   => $request->phone,
        ]);

        return redirect()->route('admin.participants')->with('success', 'Peserta baru berhasil ditambahkan!');
    }

    /**
     * Tampilkan Detail Peserta & QR Code
     */
    public function showParticipant($id)
    {
        $participant = User::where('role', 'peserta')->with('participant')->findOrFail($id);
        
        // Isi QR Code. Jika ingin bisa discan HP dan buka web, masukkan URL IP Laptop Anda.
        // Contoh: "http://192.168.100.52/absensi/public/login"
        $qrValue = "PESERTA-" . $participant->id;

        return view('admin.participants_show', compact('participant', 'qrValue'));
    }

    /**
     * Form Edit Peserta
     */
    public function editParticipant($id)
    {
        $participant = User::where('role', 'peserta')->with('participant')->findOrFail($id);
        return view('admin.participants_edit', compact('participant'));
    }

    /**
     * Update Data Peserta
     */
    public function updateParticipant(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'sekolah' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
        ]);

        $user->update(['name' => $request->name]);

        $user->participant()->updateOrCreate(
            ['user_id' => $user->id],
            ['sekolah' => $request->sekolah, 'phone' => $request->phone]
        );

        return redirect()->route('admin.participants')->with('success', 'Data peserta berhasil diupdate!');
    }

    /**
     * Hapus Peserta
     */
    public function destroyParticipant($id)
    {
        $user = User::findOrFail($id);
        
        if ($user->participant && $user->participant->foto) {
            $path = public_path('uploads/profiles/' . $user->participant->foto);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $user->delete(); 

        return back()->with('success', 'Peserta berhasil dihapus.');
    }

    /**
     * CETAK LAPORAN PESERTA
     */
    public function printParticipants()
    {
        $participants = User::where('role', 'peserta')->with('participant')->get();
        $date = Carbon::now()->translatedFormat('d F Y');

        return view('admin.participants_print', compact('participants', 'date'));
    }

    /**
     * Profil Admin
     */
    public function editProfile()
    {
        $user = Auth::user();
        return view('admin.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
        ]);

        return back()->with('success', 'Profil Admin berhasil diperbarui!');
    }
}
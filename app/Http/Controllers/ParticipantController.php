<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ParticipantController extends Controller
{
    // Halaman Dashboard (Dibuka di Laptop untuk menampilkan QR)
    public function dashboard()
    {
        return view('participant.dashboard');
    }

    // Halaman Scanner (Dibuka di HP untuk scan QR laptop)
    public function scanner()
    {
        return view('participant.scanner');
    }

    /**
     * AJAX: Generate QR Code baru setiap 10 detik
     */
    public function getDynamicQR()
    {
        $user = Auth::user();
        $sekarang = Carbon::now();
        
        // Token unik berubah tiap 10 detik berdasarkan ID + Waktu
        $token = "ABSEN_" . $user->id . "_" . $sekarang->format('Ymd_Hi') . floor($sekarang->second / 10);
        
        // Render menjadi HTML SVG agar bisa langsung disuntikkan ke DOM
        $qrHtml = QrCode::size(250)->margin(1)->color(79, 70, 229)->generate($token)->toHtml();

        return response()->json([
            'html' => $qrHtml,
            'token' => $token
        ]);
    }

    /**
     * AJAX: Proses simpan absen saat QR terdeteksi oleh kamera HP
     */
    public function scanProses(Request $request)
    {
        $user = Auth::user();
        $sekarang = Carbon::now();
        $tanggalHariIni = $sekarang->toDateString();

        // 1. Cek apakah user sudah absen hari ini
        $cekAbsen = Attendance::where('user_id', $user->id)
                              ->where('tanggal', $tanggalHariIni)
                              ->exists();

        if ($cekAbsen) {
            return response()->json([
                'success' => false, 
                'message' => 'Anda sudah melakukan absensi hari ini!'
            ]);
        }

        // 2. Tentukan status (Hadir/Terlambat)
        $status = ($sekarang->format('H:i:s') > '08:00:00') ? 'TERLAMBAT' : 'HADIR';

        // 3. Simpan ke Database
        Attendance::create([
            'user_id' => $user->id,
            'tanggal' => $tanggalHariIni,
            'jam_masuk' => $sekarang->format('H:i:s'),
            'status' => $status,
        ]);

        return response()->json([
            'success' => true, 
            'message' => 'Absensi berhasil! Selamat beraktivitas.'
        ]);
    }

    // --- FITUR PROFIL & HISTORY ---
    public function history()
    {
        $user = Auth::user();
        $histories = Attendance::where('user_id', $user->id)
                                ->orderBy('tanggal', 'desc')
                                ->get();
        return view('participant.history', compact('histories'));
    }

    public function editProfile()
    {
        $user = Auth::user();
        return view('participant.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'name' => 'required|string|max:255',
            'sekolah' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user->update(['name' => $request->name]);
        $participantData = ['sekolah' => $request->sekolah, 'phone' => $request->phone];

        if ($request->hasFile('foto')) {
            if ($user->participant && $user->participant->foto) {
                $oldPath = public_path('uploads/profiles/' . $user->participant->foto);
                if (File::exists($oldPath)) { File::delete($oldPath); }
            }
            $fotoName = time() . '_' . $user->id . '.' . $request->foto->extension();
            $request->foto->move(public_path('uploads/profiles'), $fotoName);
            $participantData['foto'] = $fotoName;
        }

        $user->participant()->update($participantData);
        return back()->with('success', 'Profil Anda berhasil diperbarui!');
    }
}
@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto py-8 px-4">
    <div class="text-center mb-8">
        <h1 class="text-3xl font-black text-slate-800 tracking-tight">Halo, {{ auth()->user()->name }}! 👋</h1>
        <p class="text-slate-500 mt-2 font-medium text-sm">Tunjukkan QR atau Scan milik orang lain.</p>
    </div>

    <div class="bg-white p-8 rounded-[3.5rem] shadow-2xl border border-slate-100 text-center relative overflow-hidden">
        
        <div id="qrcode-container" class="flex justify-center transition-all duration-500 ease-in-out min-h-[250px] items-center">
            <div class="w-[250px] h-[250px] flex items-center justify-center border-2 border-dashed border-slate-100 rounded-[2rem]">
                <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600"></div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-50">
            <div class="inline-flex items-center px-4 py-2 bg-indigo-50 text-indigo-700 rounded-full text-xs font-bold uppercase tracking-widest mb-2">
                ID Peserta: {{ auth()->user()->id }}
            </div>
            <p class="text-[10px] text-slate-400 uppercase tracking-widest">Kode diperbarui otomatis setiap 10 detik</p>
        </div>

        <div id="progress-bar" class="absolute bottom-0 left-0 h-1.5 bg-indigo-600 transition-all duration-[10000ms] ease-linear" style="width: 0%"></div>
    </div>

    <div class="mt-6">
        <a href="{{ route('participant.scanner') }}" 
           class="flex items-center justify-center w-full bg-indigo-600 p-5 rounded-[2rem] shadow-xl shadow-indigo-200 hover:bg-indigo-700 transition-all transform active:scale-95">
            <div class="bg-white/20 p-2 rounded-xl mr-4">
                <i class="fas fa-camera text-white"></i>
            </div>
            <div class="text-left">
                <p class="text-[10px] text-indigo-100 uppercase tracking-widest font-bold leading-none">Aksi Cepat</p>
                <p class="text-white font-black text-sm tracking-wide">SCAN ABSENSI SEKARANG</p>
            </div>
        </a>
    </div>

    <div class="mt-4 grid grid-cols-2 gap-4">
        <a href="{{ route('participant.history') }}" class="flex items-center justify-center bg-white p-4 rounded-2xl border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors font-bold text-xs text-slate-600">
            <i class="fas fa-history text-indigo-600 mr-2"></i> RIWAYAT
        </a>
        <a href="{{ route('participant.profile') }}" class="flex items-center justify-center bg-white p-4 rounded-2xl border border-slate-200 shadow-sm hover:bg-slate-50 transition-colors font-bold text-xs text-slate-600">
            <i class="fas fa-user-edit text-indigo-600 mr-2"></i> PROFIL
        </a>
    </div>
</div>

<script>
    // Logika mengambil QR Code dinamis setiap 10 detik
    function fetchNewQR() {
        const container = document.getElementById('qrcode-container');
        const progressBar = document.getElementById('progress-bar');
        
        progressBar.style.transition = 'none';
        progressBar.style.width = '0%';
        
        fetch("{{ route('participant.get.dynamic.qr') }}")
            .then(response => response.json())
            .then(data => {
                container.style.opacity = '0.4';
                
                setTimeout(() => {
                    container.innerHTML = data.html; 
                    container.style.opacity = '1';
                    
                    setTimeout(() => {
                        progressBar.style.transition = 'width 10s linear';
                        progressBar.style.width = '100%';
                    }, 50);
                }, 200);
            })
            .catch(error => {
                console.error("Gagal memuat QR:", error);
                container.innerHTML = "<p class='text-red-500 text-xs font-bold'>Gagal memuat ulang. Cek koneksi.</p>";
            });
    }

    fetchNewQR();
    setInterval(fetchNewQR, 10000);
</script>
@endsection
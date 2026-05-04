@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto py-8 px-4">
    <div class="text-center mb-6">
        <h2 class="text-2xl font-black text-slate-800 tracking-tight">Kamera Scanner</h2>
        <p class="text-slate-500 text-sm font-medium">Arahkan kamera ke QR Code di monitor</p>
    </div>

    <div class="relative bg-black rounded-[2.5rem] overflow-hidden shadow-2xl border-4 border-white aspect-square group">
        <div id="reader" class="w-full h-full"></div>
        
        <div class="absolute inset-8 border-2 border-white/30 rounded-3xl pointer-events-none z-20"></div>
        
        <div class="absolute top-0 left-0 w-full h-1.5 bg-indigo-500 shadow-[0_0_20px_rgba(79,70,229,1)] animate-scan-line pointer-events-none z-30"></div>
    </div>

    <div class="mt-8 text-center">
        <a href="{{ route('participant.dashboard') }}" class="inline-flex items-center text-slate-400 hover:text-indigo-600 transition-colors font-bold text-xs uppercase tracking-widest">
            <i class="fas fa-arrow-left mr-2"></i> Kembali ke Dashboard
        </a>
    </div>

    <div id="loading-overlay" class="hidden fixed inset-0 bg-white/90 backdrop-blur-md z-50 flex flex-col items-center justify-center">
        <div class="relative">
            <div class="animate-spin rounded-full h-16 w-16 border-t-4 border-b-4 border-indigo-600"></div>
            <i class="fas fa-qrcode absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 text-indigo-600"></i>
        </div>
        <p class="mt-4 font-black text-slate-800 uppercase tracking-widest text-xs">Memverifikasi Data...</p>
    </div>
</div>

<style>
    /* Reset styling internal library */
    #reader {
        border: none !important;
        background: black;
    }

    #reader video {
        object-fit: cover !important;
        width: 100% !important;
        height: 100% !important;
        border-radius: 2rem;
    }

    /* Animasi Jalannya Laser */
    @keyframes scan-line {
        0% { top: 0%; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { top: 100%; opacity: 0; }
    }
    .animate-scan-line {
        animation: scan-line 3s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://unpkg.com/html5-qrcode"></script>

<script>
    const loadingOverlay = document.getElementById('loading-overlay');
    const html5QrCode = new Html5Qrcode("reader");

    // 1. Fungsi Suara Beep (Sintetis)
    function playBeep() {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const oscillator = audioCtx.createOscillator();
        const gainNode = audioCtx.createGain();

        oscillator.connect(gainNode);
        gainNode.connect(audioCtx.destination);

        oscillator.type = 'sine';
        oscillator.frequency.setValueAtTime(880, audioCtx.currentTime); // Nada Tinggi
        gainNode.gain.setValueAtTime(0.1, audioCtx.currentTime);

        oscillator.start();
        oscillator.stop(audioCtx.currentTime + 0.1); // Durasi singkat
    }

    // 2. Konfigurasi Scanner
    const config = { 
        fps: 25, 
        qrbox: { width: 250, height: 250 },
        aspectRatio: 1.0
    };

    // 3. Logika saat QR Berhasil Ter-scan
    function onScanSuccess(decodedText, decodedResult) {
        // Bunyikan suara & hentikan kamera
        playBeep();
        
        html5QrCode.stop().then(() => {
            loadingOverlay.classList.remove('hidden');

            // Kirim ke Backend Laravel (scanProses)
            fetch("{{ route('participant.scan.proses') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({ qr_code: decodedText })
            })
            .then(response => response.json())
            .then(data => {
                loadingOverlay.classList.add('hidden');

                if(data.success) {
                    Swal.fire({
                        title: 'BERHASIL!',
                        text: data.message,
                        icon: 'success',
                        background: '#ffffff',
                        confirmButtonColor: '#4f46e5',
                        confirmButtonText: 'MANTAP',
                        timer: 3000,
                        timerProgressBar: true
                    }).then(() => {
                        window.location.href = "{{ route('participant.dashboard') }}";
                    });
                } else {
                    Swal.fire({
                        title: 'GAGAL!',
                        text: data.message,
                        icon: 'error',
                        confirmButtonText: 'COBA LAGI',
                        confirmButtonColor: '#ef4444',
                    }).then(() => {
                        location.reload(); // Refresh untuk nyalakan kamera lagi
                    });
                }
            })
            .catch(error => {
                loadingOverlay.classList.add('hidden');
                Swal.fire('Error', 'Masalah koneksi ke server.', 'error').then(() => location.reload());
            });
        });
    }

    // 4. Jalankan Kamera
    // Jika di HP pakai kamera belakang (environment), jika laptop pakai webcam (user)
    const isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);
    
    html5QrCode.start(
        { facingMode: isMobile ? "environment" : "user" }, 
        config, 
        onScanSuccess
    ).catch(err => {
        document.getElementById('reader').innerHTML = `
            <div class="flex flex-col items-center justify-center h-full p-6 text-center">
                <i class="fas fa-exclamation-triangle text-amber-500 text-3xl mb-3"></i>
                <p class="text-white text-xs font-bold uppercase tracking-widest">Kamera Diblokir</p>
                <p class="text-slate-400 text-[10px] mt-2">Izinkan akses kamera pada pengaturan browser Anda.</p>
            </div>
        `;
    });
</script>
@endsection
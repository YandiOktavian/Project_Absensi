<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Peserta PKL - {{ $date }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none; }
            body { background-color: white !important; padding: 0 !important; }
            .print-shadow { shadow: none !important; border: 1px solid #e2e8f0 !important; }
        }
    </style>
</head>
<body class="bg-slate-50 p-4 md:p-10 font-sans">

    <div class="no-print max-w-5xl mx-auto mb-8 flex justify-between items-center bg-white p-4 rounded-xl shadow-sm border border-slate-200">
        <div class="flex items-center space-x-2 text-slate-500">
            <i class="fas fa-info-circle"></i>
            <span class="text-sm font-medium">Tips: Pilih "Save as PDF" pada menu printer.</span>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('admin.participants') }}" class="px-4 py-2 text-slate-600 hover:bg-slate-100 rounded-lg transition font-semibold">
                Kembali
            </a>
            <button onclick="window.print()" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-bold shadow-md transition flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak / Simpan PDF
            </button>
        </div>
    </div>

    <div class="max-w-5xl mx-auto bg-white p-8 md:p-12 rounded-sm shadow-sm print-shadow border border-slate-100">
        
        <div class="flex justify-between items-start border-b-2 border-slate-100 pb-8 mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">LAPORAN DATA PESERTA</h1>
                <p class="text-indigo-600 font-bold uppercase tracking-widest text-sm mt-1">Sistem Absensi PKL Digital</p>
            </div>
            <div class="text-right">
                <p class="text-slate-400 text-xs uppercase font-semibold">Tanggal Cetak</p>
                <p class="text-slate-700 font-medium">{{ $date }}</p>
            </div>
        </div>

        <div class="overflow-hidden">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wider">
                        <th class="px-4 py-4 font-bold border-b-2 border-slate-200 w-12 text-center">No</th>
                        <th class="px-4 py-4 font-bold border-b-2 border-slate-200">Nama Lengkap</th>
                        <th class="px-4 py-4 font-bold border-b-2 border-slate-200">Email</th>
                        <th class="px-4 py-4 font-bold border-b-2 border-slate-200">Asal Sekolah</th>
                        <th class="px-4 py-4 font-bold border-b-2 border-slate-200 text-right">No. WhatsApp</th>
                    </tr>
                </thead>
                <tbody class="text-slate-700">
                    @foreach($participants as $key => $p)
                    <tr class="{{ $key % 2 == 0 ? 'bg-white' : 'bg-slate-50/50' }}">
                        <td class="px-4 py-4 border-b border-slate-100 text-center font-medium text-slate-400">{{ $key + 1 }}</td>
                        <td class="px-4 py-4 border-b border-slate-100 font-bold text-slate-800">{{ $p->name }}</td>
                        <td class="px-4 py-4 border-b border-slate-100 text-slate-500">{{ $p->email }}</td>
                        <td class="px-4 py-4 border-b border-slate-100 font-medium">{{ $p->participant->sekolah ?? '-' }}</td>
                        <td class="px-4 py-4 border-b border-slate-100 text-right font-mono text-sm text-slate-600">
                            {{ $p->participant->phone ?? '-' }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-16 flex justify-end">
            <div class="text-center w-64">
                <p class="text-slate-500 text-sm mb-20">Dicetak secara otomatis oleh sistem</p>
                <div class="border-b border-slate-300 w-full mb-2"></div>
                <p class="text-slate-800 font-bold italic">Admin</p>
            </div>
        </div>
    </div>

</body>
</html>
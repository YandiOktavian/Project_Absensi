@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden border border-slate-200">
        <div class="bg-indigo-900 p-6 flex justify-between items-center">
            <div>
                <h2 class="text-xl font-bold text-white">Riwayat Kehadiran</h2>
                <p class="text-indigo-200 text-sm">Daftar absensi harian kamu</p>
            </div>
            <i class="fas fa-history text-3xl text-indigo-400 opacity-50"></i>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Jam Masuk</th>
                        <th class="px-6 py-4 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($histories as $index => $item)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-sm text-slate-600">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm font-medium text-slate-900">
                            {{ \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d F Y') }}
                        </td>
                        <td class="px-6 py-4 text-sm">
                            <span class="bg-indigo-50 text-indigo-700 px-2 py-1 rounded border border-indigo-100 font-medium">
                                <i class="far fa-clock mr-1"></i> 
                                {{ date('H:i', strtotime($item->jam_masuk)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">
                            @php
                                $statusItem = strtolower($item->status);
                            @endphp

                            @if(str_contains($statusItem, 'hadir'))
                                <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-bold uppercase ring-1 ring-green-200">
                                    HADIR
                                </span>
                            @else
                                <span class="px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-bold uppercase ring-1 ring-amber-200">
                                    TERLAMBAT
                                </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-10 text-center">Belum ada riwayat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
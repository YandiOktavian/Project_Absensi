@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h2 class="text-2xl font-bold text-slate-800">Monitoring Absensi</h2>
        <div class="bg-indigo-100 px-4 py-2 rounded-lg border border-indigo-200">
            <span class="text-indigo-700 font-semibold">Total Peserta: {{ $total_peserta }}</span>
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="p-4 font-semibold text-slate-600">Nama</th>
                    <th class="p-4 font-semibold text-slate-600">Sekolah</th>
                    <th class="p-4 font-semibold text-slate-600">Jam Masuk</th>
                    <th class="p-4 font-semibold text-slate-600 text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($attendances as $at)
                <tr class="hover:bg-slate-50 transition">
                    <td class="p-4 text-slate-700 font-bold">{{ $at->user->name }}</td>
                    <td class="p-4 text-slate-500">{{ $at->user->participant?->sekolah ?? '-' }}</td>
                    <td class="p-4 text-slate-600">
                        <i class="far fa-clock mr-2 text-indigo-400"></i>
                        {{ date('H:i', strtotime($at->jam_masuk)) }}
                    </td>
                    <td class="p-4 text-center">
                        @php
                            $status = strtolower($at->status);
                        @endphp

                        @if(str_contains($status, 'hadir'))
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
                <tr><td colspan="4" class="p-10 text-center">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
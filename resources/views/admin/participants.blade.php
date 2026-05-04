@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-slate-800">Daftar Peserta</h2>
        
        <div class="flex items-center space-x-3">
            <a href="{{ route('admin.participants.print') }}" target="_blank" class="bg-slate-700 hover:bg-slate-800 text-white px-4 py-2 rounded-lg font-bold shadow-lg transition flex items-center">
                <i class="fas fa-print mr-2"></i> Cetak Laporan
            </a>

            <a href="{{ route('admin.participants.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-bold shadow-lg transition flex items-center">
                <i class="fas fa-plus-circle mr-2"></i> Tambah Peserta
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded-xl mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b">
                <tr>
                    <th class="p-4 font-semibold text-slate-600">Nama</th>
                    <th class="p-4 font-semibold text-slate-600">Sekolah</th>
                    <th class="p-4 font-semibold text-slate-600">WhatsApp</th>
                    <th class="p-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($participants as $p)
                <tr class="hover:bg-slate-50">
                    <td class="p-4 text-slate-700 font-medium">{{ $p->name }}</td>
                    <td class="p-4 text-slate-500">{{ $p->participant->sekolah ?? '-' }}</td>
                    <td class="p-4 text-slate-500">{{ $p->participant->phone ?? '-' }}</td>
                    <td class="p-4 flex space-x-2 justify-center">
                        <a href="{{ route('admin.participants.edit', $p->id) }}" class="bg-amber-100 text-amber-600 p-2 rounded-lg hover:bg-amber-200">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('admin.participants.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?')">
                            @csrf @method('DELETE')
                            <button class="bg-rose-100 text-rose-600 p-2 rounded-lg hover:bg-rose-200">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
    <div class="bg-slate-800 p-4 text-white font-bold text-center">Edit Data Peserta</div>
    <form action="{{ route('admin.participants.update', $participant->id) }}" method="POST" class="p-6 space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700">Nama</label>
            <input type="text" name="name" value="{{ $participant->name }}" class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">Sekolah</label>
            <input type="text" name="sekolah" value="{{ $participant->participant->sekolah ?? '' }}" class="w-full mt-1 p-2 border rounded-lg">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700">WhatsApp</label>
            <input type="text" name="phone" value="{{ $participant->participant->phone ?? '' }}" class="w-full mt-1 p-2 border rounded-lg">
        </div>
        <div class="flex justify-end space-x-3 pt-4">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700">Simpan</button>
        </div>
    </form>
</div>
@endsection
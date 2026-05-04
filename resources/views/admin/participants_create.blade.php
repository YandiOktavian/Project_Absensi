@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md border border-slate-200 overflow-hidden">
        <div class="bg-indigo-700 p-4 text-white font-bold flex items-center">
            <i class="fas fa-user-plus mr-2"></i> Tambah Peserta Baru
        </div>
        
        <form action="{{ route('admin.participants.store') }}" method="POST" class="p-6 space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                    <input type="text" name="name" required class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Email</label>
                    <input type="email" name="email" required class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">Password</label>
                    <input type="password" name="password" required class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Min. 6 karakter">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700">No Telepon</label>
                    <input type="text" name="phone" required class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-slate-700">Asal Sekolah</label>
                <input type="text" name="sekolah" required class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('admin.participants') }}" class="px-4 py-2 text-slate-600 hover:text-slate-800 transition">Batal</a>
                <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 shadow-lg transition">
                    Simpan Peserta
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
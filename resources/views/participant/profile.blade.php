@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-md overflow-hidden">
        <div class="bg-indigo-900 p-6">
            <h2 class="text-xl font-bold text-white">Kelola Profil Saya</h2>
        </div>
        
        <form action="{{ route('participant.profile.update') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded-lg text-sm mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="flex items-center space-x-6 mb-6">
                <div class="shrink-0">
                    <img class="h-24 w-24 object-cover rounded-full border-4 border-indigo-100" 
                         src="{{ $user->participant->foto ? asset('uploads/profiles/'.$user->participant->foto) : 'https://ui-avatars.com/api/?name='.$user->name }}" 
                         alt="Foto Profil">
                </div>
                <label class="block">
                    <span class="sr-only">Pilih foto profil</span>
                    <input type="file" name="foto" class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100"/>
                </label>
            </div>

            <div class="grid grid-cols-1 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ $user->name }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Asal Sekolah</label>
                    <input type="text" name="sekolah" value="{{ $user->participant->sekolah }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                    <input type="text" name="phone" value="{{ $user->participant->phone }}" class="mt-1 block w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="w-full bg-indigo-600 text-white py-2 px-4 rounded-lg hover:bg-indigo-700 font-bold transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
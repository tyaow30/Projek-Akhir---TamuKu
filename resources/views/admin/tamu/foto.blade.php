@extends('layouts.app')

@section('title', 'Foto Kehadiran')

@section('content')
<div class="container mx-auto" x-data="{ openDetailModal: false, detailTamu: {} }">
    <div class="text-center mb-8">
        <h2 class="text-5xl font-bold text-sage">Foto Kehadiran</h2>
        <p class="text-sm italic opacity-70 text-sage">Kelola semua foto tamu undangan</p>
    </div>

    <div class="bg-ivory p-4 rounded-lg shadow-md ml-4 mr-4">
        <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
            <form action="{{ route('tamu.foto') }}" method="GET" class="relative w-full max-w-xs">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tamu..." class="w-full pl-10 pr-4 py-2 border rounded-xl bg-gray-100 focus:outline-none focus:ring-2 focus:ring-pink-300 text-sm">
                <div class="absolute left-3 top-2.5 text-pink">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                </div>
            </form>

            <button @click="openQRModal = true" class="bg-sage text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#CF8890] transition flex items-center gap-2 text-sm">
                <i class="fa-solid fa-download"></i> Download Foto
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-[#F0CCD0] text-white">
                        <th class="py-3 px-4 rounded-l-xl">No</th>
                        <th class="py-3 px-4 text-center">Foto</th>
                        <th class="py-3 px-4">Nama</th>
                        <th class="py-3 px-4">Instansi</th>
                        <th class="py-3 px-4">Waktu</th>
                        <th class="py-3 px-4 rounded-r-xl text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($semuafoto as $tamu)
                    <tr class="border-b border-[#485D36]">
                        <td class="py-3 px-4">{{ $loop->iteration }}</td>
                        <td class="py-3 px-4 flex justify-center">
                            <img src="{{ asset('storage/' . $tamu->foto) }}" class="w-25 h-16 object-cover rounded-lg border border-cookie shadow-sm">
                        </td>
                        <td class="py-3 px-4 font-semibold text-ijo">{{ $tamu->nama }}</td>
                        <td class="py-3 px-4">{{ $tamu->instansi }}</td>
                        <td class="py-3 px-4 font-semibold text-ijo">{{ $tamu->waktu_datang }}</td>
                        <td class="py-3 px-4 text-center">
                            <button @click="detailTamu = { nama: '{{ $tamu->nama }}', waktu: '{{ $tamu->waktu_datang }}', foto: '{{ asset('storage/' . $tamu->foto) }}' }; openDetailModal = true" 
                                class="py-2 px-3 bg-cookie rounded-lg hover:bg-[#DEB6A0] transition">
                                <i class="fa-solid fa-eye"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="openQRModal" class="fixed inset-0 z-[160] flex items-center justify-center bg-black/50 px-4 backdrop-blur-sm" x-cloak>
        <div @click.outside="openQRModal = false" class="bg-[#F9F0EB] w-full max-w-md p-10 rounded-[3rem] text-center border-4 border-white">
            <h2 class="text-4xl font-bold text-[#CF8890] mb-4">Download Semua Foto</h2>
            <p class="text-[#CF8890] text-xl mb-6 leading-relaxed">Semua foto kehadiran akan diunduh dalam file ZIP.</p>
            <p class="font-bold text-[#CF8890] mb-10 text-2xl">Jumlah foto : {{ $totalFoto }}</p>
            <div class="flex justify-center gap-4">
                <button @click="openQRModal = false" class="bg-[#7F0303] text-xl text-white font-bold px-10 py-3 rounded-full">BATAL</button>
                <a href="{{ route('tamu.foto.download') }}" class="bg-[#757E5F] text-xl text-white font-bold px-6 py-3 rounded-full">DOWNLOAD ZIP</a>
            </div>
        </div>
    </div>

    <div x-show="openDetailModal" class="fixed inset-0 z-[160] flex items-center justify-center bg-black/50 px-4 backdrop-blur-sm" x-cloak>
        <div @click.outside="openDetailModal = false" class="bg-[#F9F0EB] w-full max-w-lg p-8 rounded-[3rem] text-center border-4 border-white">
            <h2 class="text-3xl font-bold text-[#CF8890] mb-6">Foto Kehadiran Tamu</h2>
            <div class="flex flex-col items-start gap-2 mb-6 pl-10">
                <p class="text-[#E9C6B3] font-bold text-2xl"><i class="fa-solid fa-user mr-3"></i> <span x-text="detailTamu.nama"></span></p>
                <p class="text-[#E9C6B3] font-bold text-2xl"><i class="fa-solid fa-clock mr-3"></i> <span x-text="detailTamu.waktu"></span></p>
            </div>
            <img :src="detailTamu.foto" class="w-full max-h-96 object-contain rounded-2xl border-4 border-white shadow-xl mb-8">
            <button @click="openDetailModal = false" class="bg-[#7F0303] text-2xl text-white font-bold px-16 py-3 rounded-full">TUTUP</button>
        </div>
    </div>
</div>
@endsection
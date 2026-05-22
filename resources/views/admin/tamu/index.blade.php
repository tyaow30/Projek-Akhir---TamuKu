@extends('layouts.app')

@section('title', 'Data Tamu')

@section('content')
    <div class="container mx-auto">
        <div class="text-center mb-8">
            <h2 class="text-5xl font-bold text-sage">Data Tamu</h2>
            <p class="text-sm italic opacity-70 text-sage">Kelola semua data tamu undangan</p>
        </div>

        {{-- ALERT SUCCESS --}}
        @if(session('success'))
            <div class="max-w-7xl mx-auto mb-6 px-4">
                <div class="bg-[#DDE3D0] border border-[#7A8464]/30 text-[#4A503D] p-4 rounded-2xl shadow-sm flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <i class="fa-solid fa-circle-check text-xl text-[#7A8464]"></i>
                        <span class="font-bold tracking-tight">{{ session('success') }}</span>
                    </div>
                </div>
            </div>
        @endif

        <div class="bg-ivory p-4 rounded-lg shadow-md ml-4 mr-4">
            <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
                <div class="flex items-center gap-4">
                    {{-- SEARCH FORM --}}
                    <form action="{{ route('tamu.index') }}" method="GET" class="relative w-full max-w-xs">
                        @if(request('filter'))
                            <input type="hidden" name="filter" value="{{ request('filter') }}">
                        @endif
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama tamu..." 
                            class="w-full pl-10 pr-4 py-2 border rounded-xl bg-gray-100 focus:outline-none focus:ring-2 focus:ring-pink-300 text-sm">
                        <div class="absolute left-3 top-2.5 text-pink">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 20 20" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </form>

                    {{-- FILTER DROPDOWN --}}
                    <div class="relative inline-block">
                        <select onchange="location = this.value;" 
                            class="appearance-none bg-[#E9C6B3] text-white pl-8 pr-10 py-2 rounded-2xl font-semibold outline-none border-none cursor-pointer text-center text-sm min-w-[150px] hover:bg-[#DEB6A0] transition">
                            <option value="{{ route('tamu.index') }}" {{ request('filter') == '' ? 'selected' : '' }}>Semua</option>
                            <option value="{{ route('tamu.index', ['filter' => 'Hadir']) }}" {{ request('filter') == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="{{ route('tamu.index', ['filter' => 'Belum Hadir']) }}" {{ request('filter') == 'Belum Hadir' ? 'selected' : '' }}>Belum Hadir</option>
                            <option value="{{ route('tamu.index', ['filter' => 'tidak_hadir']) }}" {{ request('filter') == 'Tidak Hadir' ? 'selected' : '' }}>Tidak Hadir</option>
                        </select>
                        <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-white">
                            <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20"><path d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"/></svg>
                        </div>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button @click="openTambahModal = true" class="bg-pink text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#757E5F] transition text-sm outline-none">
                        + Tambah Tamu
                    </button>
                    <a href="{{ route('tamu.export') }}" class="bg-sage text-white px-6 py-2 rounded-lg font-semibold hover:bg-[#CF8890] transition flex items-center gap-2 text-sm outline-none"> 
                        <i class="fas fa-file-excel"></i> Export Data
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F0CCD0] text-white">
                            <th class="py-3 px-4">No.</th>
                            <th class="py-3 px-4">Nama</th>
                            <th class="py-3 px-4">Instansi</th>
                            <th class="py-3 px-4">Telp.</th>
                            <th class="py-3 px-4">Jumlah</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Waktu</th>
                            <th class="py-3 px-4 rounded-r-xl">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($semuatamu as $tamu)
                            <tr class="border-b border-[#485D36]">
                                <td class="py-3 px-4 text-center font-semibold text-[#485D36]">{{ ($semuatamu->currentPage() - 1) * $semuatamu->perPage() + $loop->iteration }}</td>
                                <td class="py-3 px-4 font-semibold text-[#485D36]">{{ $tamu->nama }}</td>
                                <td class="py-3 px-4 font-semibold text-[#485D36]">{{ $tamu->instansi ? $tamu->instansi : '-' }}</td>
                                <td class="py-3 px-4 font-semibold text-[#485D36]">{{ $tamu->no_telp ? $tamu->no_telp : '-' }}</td>
                                <td class="py-3 px-4 font-semibold text-[#485D36]">{{ $tamu->jumlah_undangan }}</td>
                                <td class="py-3 px-4"><span class="font-bold text-[#485D36]">{{ ucwords(str_replace('_', ' ', $tamu->status)) }}</span></td>
                                <td class="py-3 px-4 font-semibold text-[#485D36]">{{ $tamu->waktu_datang ? date('d-m-Y H:i', strtotime($tamu->waktu_datang)) : '-' }}</td>
                                <td class="py-3 px-4">
                                    <div class="gap-2 flex justify-start items-center">
                                    <button 
                                        data-id="{{ $tamu->id }}"
                                        data-nama="{{ $tamu->nama }}"
                                        data-telp="{{ $tamu->no_telp }}"
                                        data-instansi="{{ $tamu->instansi }}"
                                        data-jumlah="{{ $tamu->jumlah_undangan }}"
                                        @click="
                                            let el = $el.dataset;
                                            editData = {
                                                id: el.id,
                                                nama: el.nama,
                                                no_telp: el.telp,
                                                instansi: el.instansi,
                                                jumlah_undangan: el.jumlah
                                            }; 
                                            openEditModal = true
                                        " 
                                        class="py-1.5 px-2.5 bg-cookie rounded-lg hover:bg-[#DEB6A0] transition">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </button>
                                    <button @click="
                                        qrData = { 
                                            id: '{{ $tamu->id }}', 
                                            nama: '{{ addslashes($tamu->nama) }}', 
                                            code: '{{ $tamu->token }}' 
                                            }; openQRModal = true" class="p-2 bg-cookie rounded-lg  hover:bg-[#DEB6A0] transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a１ １ ０ ００－１－１H5a１ １ ０ ００－１ １v２a１ １ ０ ００１ １z" />
                                        </svg>
                                    </button>
                                    <button class="p-1 w-9 h-9 bg-[#7F0303] text-[#E9C6B3] rounded-lg hover:bg-[#7F0303]/75 transition" @click="hapusData = {{ $tamu->id }}; openHapusModal = true">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-6 flex justify-end">
                    {{ $semuatamu->links() }}
                </div>
            </div>
        </div>
    </div>

    {{-- INCLUDE MODALS --}}
    @include('admin.tamu.modals')

@endsection
@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('content')
    <!-- <div x-data="{ sidebarOpen: false }" class="relative z-10">
        <div @click="sidebarOpen = false" x-show="sidebarOpen" 
            x-transition:enter="transition-opacity ease-linear duration-300" 
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100" 
            class="fixed inset-0 bg-black/20 backdrop-blur-sm"></div> -->
        <main class="p-10 flex flex-col gap-6 items-start transition-all duration-300" 
            :class="!sidebarOpen ? 'md:flex-row' : 'md:flex-col'">
            
            <div :class="!sidebarOpen 
                        ? 'w-full md:w-1/4 flex flex-col gap-4' 
                        : 'w-full grid grid-cols-1 md:grid-cols-4 gap-4'">
                
                <div class="mb-2 bg-cookie p-5 rounded-[1.5rem] shadow-lg text-white text-center">
                    <p class="text-xl font-bold opacity-80 pb-5 text-left">Tamu Undangan</p>
                    <h3 class="text-8xl font-black tracking-tighter">{{ $tamuUndangan }}</h3>
                </div>

                <div class="mb-2 bg-ivory p-5 rounded-[1.5rem] shadow-lg border border-cookie text-sage text-center">
                    <p class="text-xl font-bold opacity-80 pb-5 text-left">Total Tamu</p>
                    <h3 class="text-8xl font-black tracking-tighter">{{ $totalTamuTerdaftar }}</h3>
                </div>

                <div class="mb-2 bg-sage p-5 rounded-[1.5rem] shadow-lg text-white text-center">
                    <p class="text-xl font-bold opacity-80 pb-5 text-left">Sudah Hadir</p>
                    <h3 class="text-8xl font-black tracking-tighter">{{ $jumlahOrangHadir }}</h3>
                </div>

                <div class="mb-2 bg-pink p-5 rounded-[1.5rem] shadow-lg text-white text-center">
                    <p class="text-xl font-bold opacity-80 pb-5 text-left">Belum Hadir</p>
                    <h3 class="text-8xl font-black tracking-tighter">{{ $belumHadir }}</h3>
                </div>
            </div>

            <div class="flex-1 w-full">
                
                <div x-show="!sidebarOpen" 
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 transform -translate-y-4"
                    x-transition:enter-end="opacity-100 transform translate-y-0"
                    class="text-center  pb-4">
                    <div class="text-center mb-10" x-show="!sidebarOpen" x-transition>
                        <h1 class="text-5xl font-black text-sage tracking-tight uppercase">
                            {{ session('active_event_name', 'Dashboard Admin') }}
                        </h1>
                        <p class="text-sage italic opacity-70">
                            Currently managing this beautiful memory.
                        </p>
                    </div>
                </div>

                <div class="bg-ivory p-6 rounded-xl shadow-md border border-cookie/20 ml-4 mr-4">
                    <div class="flex flex-wrap justify-between items-center mb-6 gap-4">
                        <div class="flex items-center gap-4">
                            <h2 class="text-3xl font-extrabold text-sage pl-10">Data Tamu</h2>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F0CCD0] text-white">
                                    <th class="py-3 px-4">No.</th>
                                    <th class="py-3 px-4">Nama</th>
                                    <th class="py-3 px-4">Instansi</th>
                                    <th class="py-3 px-4 text-center">Jumlah</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Waktu</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($semuatamu as $tamu)
                                    <tr class="border-b border-[#485D36] hover:bg-white/30 transition">
                                        <td class="py-3 px-4 font-semibold text-[#485D36] text-center">
                                            {{ ($semuatamu->currentPage() - 1) * $semuatamu->perPage() + $loop->iteration }}
                                        </td>
                                        <td class="py-3 px-4 font-semibold text-[#485D36]">{{ $tamu->nama }}</td>
                                        <td class="py-3 px-4 font-semibold text-[#485D36]">{{ $tamu->instansi }}</td>
                                        <td class="py-3 px-4 font-semibold text-[#485D36] text-center">{{ $tamu->jumlah_undangan }}</td>
                                        <td class="py-3 px-4">
                                            <span class="font-bold text-[#485D36]">{{ $tamu->status }}</span>
                                        </td>
                                        <td class="py-3 px-4 font-semibold text-[#485D36]">{{ $tamu->waktu_datang ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-6 flex justify-end">
                            <div class="pagination-wrapper">    
                                {{ $semuatamu->links() }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    
@endsection
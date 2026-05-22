<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TamuKu - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAEDDD; }
        .bg-pink { background-color: #CF8890; }
        .bg-sage { background-color: #757E5F; }
        .bg-ivory { background-color: #F9F0EB; }
        .bg-cookie { background-color: #E9C6B3; }
        .bg-red-custom { background-color: #7F0303; }
        .text-sage { color: #757E5F; }
        .text-pink { color: #CF8890; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-['Poppins']" x-data="{
    sidebarOpen: false,
    openTambahModal: false,
    openEditModal: false, 
    editData: { id: '', nama: '', no_telp: '', jumlah_undangan: '1', instansi: '' },
    openHapusModal: false,
    hapusData: null,
    openQRModal: false,
    qrData: { id: '', nama: '', code: '' }
}">

    <div x-show="sidebarOpen" class="fixed inset-0 z-50 flex" x-cloak>
        <div @click="sidebarOpen = false" x-show="sidebarOpen" 
            x-transition:enter="transition-opacity ease-linear duration-300" 
            x-transition:enter-start="opacity-0" 
            x-transition:enter-end="opacity-100" 
            class="fixed inset-0 bg-black/10 backdrop-blur-light"></div>

        <div x-show="sidebarOpen" 
            x-transition:enter="transition ease-in-out duration-300 transform" 
            x-transition:enter-start="-translate-x-full" 
            x-transition:enter-end="translate-x-0" 
            class="relative flex w-full max-w-xs flex-col bg-ivory shadow-2xl border-r border-cookie">
            
            <div class="p-8 flex items-center gap-3">
                <img src="{{ asset('assets/logo.png') }}" class="w-10 h-10 bg-white rounded-full p-1" alt="Logo">
                <span class="text-2xl font-bold text-pink">TamuKu</span>
            </div>

            <nav class="mt-4 flex-1 space-y-2 px-6">
                <a href="{{ route('admin.dashboard') }}" 
                    class="text-[#485D36] flex items-center gap-4 p-4 rounded-2xl transition font-semibold {{ request()->routeIs('admin.dashboard') ? 'bg-pink text-white font-bold shadow-md' : 'text-pink/60 hover:bg-white/50' }}">
                    <i class="fa-solid fa-chart-pie"></i> Dashboard
                </a>

                <a href="{{ route('tamu.index') }}" 
                    class="text-[#485D36] flex items-center gap-4 p-4 rounded-2xl transition font-semibold {{ request()->is('admin/data-tamu*') ? 'bg-pink text-white font-bold shadow-md' : 'text-pink/60 hover:bg-white/50' }}">
                    <i class="fa-solid fa-address-book"></i> Data Tamu
                </a>

                <a href="/admin/foto-kehadiran" 
                    class="text-[#485D36] flex items-center gap-4 p-4 rounded-2xl transition font-semibold {{ request()->is('admin/foto-kehadiran') ? 'bg-pink text-white font-bold shadow-md' : 'text-pink/60 hover:bg-white/50' }}">
                    <i class="fa-solid fa-images"></i> Foto Tamu
                </a>

                <a href="{{ route('events.index') }}"
                    class="text-[#485D36] flex items-center gap-4 p-4 rounded-2xl text-pink/60 hover:bg-white/50 transition font-semibold">
                    <i class="fa-solid fa-calendar-check"></i> Ganti Acara
                </a>

                <a href="{{ route('admin.kios_absen', session('active_event_id', 1)) }}"
                class="text-[#485D36] flex items-center gap-4 p-4 rounded-2xl text-pink/60 hover:bg-white/50 transition font-semibold">
                    <i class="fa-solid fa-qrcode"></i> Kios Absen
                </a>
            </nav>

            <div class="p-6">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xl w-full bg-red-custom text-white p-4 rounded-2xl flex items-center justify-center gap-4 font-bold hover:bg-[#7F0303]/75 transition shadow-lg">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="flex flex-col min-h-screen">
        <nav class="bg-pink px-8 py-5 flex justify-between items-center text-white sticky top-0 z-40 shadow-lg">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="hover:scale-110 transition flex items-center gap-3">
                    <i class="fa-solid fa-bars text-2xl"></i>
                    <h1 class="text-xl font-extrabold tracking-tight">Admin TamuKu</h1>
                </button>
            </div>
            <div class="flex items-center gap-2 font-bold">
                {{ session('active_event_name', 'Pilih Acara') }} <i class="fa-solid fa-heart text-white/80"></i>
            </div>
        </nav>

        <main class="p-10 transition-all duration-300">
            @yield('content')
        </main>
    </div>

</body>
</html>
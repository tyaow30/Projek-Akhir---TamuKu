<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Acara - TamuKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAEDDD; }
        .bg-pink { background-color: #CF8890; }
        .bg-sage { background-color: #757E5F; }
        .bg-cookie { background-color: #E9C6B3; }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-6">

    <div class="mb-10 text-center">
        <h1 class="text-4xl font-black text-[#757E5F] mb-2">Pilih Acara</h1>
        <p class="text-pink font-semibold italic text-[#757E5F] opacity-75">Silahkan pilih acara yang ingin Anda kelola hari ini.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 w-full max-w-6xl">
        @foreach($events as $event)
        <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border-b-8 border-cookie hover:scale-105 transition-transform duration-300 flex flex-col">
            <div class="bg-pink p-6 text-white text-center">
                <i class="fa-solid fa-calendar-heart text-4xl mb-3"></i>
                <h2 class="text-2xl font-bold tracking-tight">{{ $event->nama_acara }}</h2>
            </div>
            <div class="p-8 text-center flex-1 flex flex-col justify-between">
                <div>
                    <p class="text-gray-500 mb-2 italic">{{ $event->tanggal_acara }}</p>
                    <p class="text-sage font-bold mb-6">{{ $event->lokasi }}</p>
                </div>
                
                <div class="flex items-center gap-3 mt-2">
                    <form action="{{ route('events.pilih', $event->id) }}" method="POST" class="w-2/3">
                        @csrf
                        <button type="submit" class="w-full bg-sage text-white py-3.5 px-4 rounded-2xl font-bold shadow-lg hover:bg-[#485D36] transition uppercase tracking-wider text-lg">
                            Kelola
                        </button>
                    </form>

                    <button type="button" 
                            onclick="konfirmasiHapus('{{ $event->id }}', '{{ addslashes($event->nama_acara) }}')"
                            class="w-1/3 bg-[#7F0303] text-white py-3.5 px-4 rounded-2xl font-bold shadow-md hover:bg-opacity-75 transition uppercase tracking-wider text-lg">
                        Hapus
                    </button>

                    <form id="form-hapus-{{ $event->id }}" action="{{ url('/admin/event/hapus/' . $event->id) }}" method="POST" class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        </div>
        @endforeach

        <a href="{{ route('events.create') }}" class="border-4 border-dashed border-cookie rounded-[2rem] flex flex-col items-center justify-center p-10 hover:bg-cookie/10 transition group">
            <div class="w-20 h-20 bg-cookie rounded-full flex items-center justify-center text-white mb-4 group-hover:scale-110 transition">
                <i class="fa-solid fa-plus text-3xl"></i>
            </div>
            <span class="text-cookie font-black text-xl uppercase">Acara Baru</span>
        </a>
    </div>

    <script>
    function konfirmasiHapus(id, namaAcara) {
        Swal.fire({
            title: 'Apa Anda Yakin?',
            text: `Acara "${namaAcara}" beserta data tamu & foto akan dihapus permanen!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#757E5F', 
            cancelButtonColor: '#7F0303',  
            confirmButtonText: 'YA, HAPUS SEMUA!',
            cancelButtonText: 'BATAL',
            customClass: {
                popup: 'rounded-[2.5rem]',
                confirmButton: 'rounded-xl font-bold px-5 py-3 text-sm',
                cancelButton: 'rounded-xl font-bold px-5 py-3 text-sm'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(`form-hapus-${id}`).submit();
            }
        })
    }
    </script>

</body>
</html>
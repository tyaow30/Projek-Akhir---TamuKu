<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Acara Baru - TamuKu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAEDDD; }
        .bg-pink { background-color: #CF8890; }
        .bg-sage { background-color: #757E5F; }
        .bg-cookie { background-color: #E9C6B3; }
        .text-sage { color: #757E5F; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-2xl bg-white rounded-[3rem] shadow-2xl overflow-hidden border-b-[12px] border-cookie">
        <div class="bg-pink p-10 text-white text-center">
            <h1 class="text-4xl font-black tracking-tight">Acara Baru</h1>
            <p class="opacity-8 italic">Isi detail acara untuk mulai mengelola tamu.</p>
        </div>

        <form action="{{ route('events.store') }}" method="POST" class="pt-4 p-10 space-y-8">
            @csrf
            
            <div>
                <label class="text-xl block text-sage font-bold mb-2 ml-2">Nama Acara</label>
                <input type="text" name="nama_acara" required 
                    placeholder="Contoh: Wedding of John & Jane"
                    class="font-semibold w-full bg-[#F9F0EB] border-none rounded-2xl py-5 px-8 text-[#CF8890] focus:ring-4 focus:ring-pink/20 outline-none text-lg transition duration-300">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="text-xl block text-sage font-bold mb-2 ml-2">Tanggal Acara</label>
                    <input type="date" name="tanggal_acara" required 
                        class="font-semibold w-full bg-[#F9F0EB] border-none rounded-2xl py-5 px-8 text-[#CF8890] focus:ring-4 focus:ring-pink/20 outline-none text-lg transition duration-300">
                </div>
            </div>

            <div class="pt-6 flex gap-4">
                <a href="{{ route('events.index') }}" class="w-1/3 bg-cookie text-white text-center font-bold py-4 rounded-3xl text-2xl hover:bg-[#DEB6A0] transition shadow-lg uppercase">
                    Batal
                </a>
                <button type="submit" class="w-2/3 bg-sage text-white font-bold py-4 rounded-3xl text-2xl tracking-[0.2em] hover:bg-[#485D36] transition shadow-lg uppercase">
                    Simpan Acara
                </button>
            </div>
        </form>
    </div>

</body>
</html>
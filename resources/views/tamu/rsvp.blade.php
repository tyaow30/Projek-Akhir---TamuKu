<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RSVP - {{ $event->nama_acara }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #FAEDDD; }
        .bg-pink { background-color: #CF8890; }
        .bg-sage { background-color: #757E5F; }
        .text-sage { color: #757E5F; }
        .text-pink { color: #CF8890; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-[2.5rem] shadow-xl overflow-hidden border-4 border-white">
        
        <div class="bg-pink p-8 text-white text-center">
            <h1 class="text-4xl font-black tracking-wide">{{ $event->nama_acara }}</h1>
            <p class="text-sm opacity-90 mt-1 italic">Formulir Konfirmasi Kehadiran</p>
        </div>

        <div class="p-8">
            @if(session('sukses'))
                <div class="text-center space-y-6">
                    <div class="bg-emerald-50 text-lg text-[#485D36] p-3 rounded-3xl font-bold border border-emerald-200">
                        RSVP Berhasil Dikirim!
                    </div>
                    <p class="text-[#757E5F] mb-4 text-medium font-medium">
                        Halo <span class="text-pink font-bold">{{ session('nama_tamu') }}</span>, silahkan download QR Code ini untuk ditunjukkan ke panitia saat hari-H:
                    </p>
                </div>

                <div class="flex justify-center mt-4 p-4 bg-[#F9F0EB] rounded-3xl border-2 border-dashed border-[#E9C6B3] w-48 h-48 mx-auto">
                    <img id="qrImage" src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ url('/absen/' . session('token_absen')) }}" 
                        alt="QR Code Absen" class="w-full h-full object-contain">
                </div>
                <p class="text-xs text-gray-400 text-center mt-2 italic">Kode Token: {{ session('token_absen') }}</p>

                <div class="pt-4 flex justify-center w-full">
                    <button onclick="downloadQR()" class="inline-flex items-center justify-center bg-[#CF8890] hover:bg-[#757E5F] transition text-white text-xl font-bold px-4 py-2 rounded-xl shadow gap-2 mx-auto">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                        Download QR Code
                    </button>
                </div>

                <script>
                    function downloadQR() {
                        const qrImgUrl = document.getElementById('qrImage').src;
                        const namaTamu = "{{ session('nama_tamu') }}".replace(/\s+/g, '_'); // Mengubah spasi jadi underscore
                        
                        // Trik fetching gambar agar bisa di-download lokal lewat browser
                        fetch(qrImgUrl)
                            .then(response => response.blob())
                            .then(blob => {
                                const url = window.URL.createObjectURL(blob);
                                const a = document.createElement('a');
                                a.href = url;
                                a.download = `QR_RSVP_${namaTamu}.png`; // Nama file downloadnya
                                document.body.appendChild(a);
                                a.click();
                                window.URL.revokeObjectURL(url);
                                document.body.removeChild(a);
                            })
                            .catch(() => alert('Gagal mendownload gambar, silahkan screenshot.'));
                    }
                </script>

            @elseif(session('info'))
                <div class="text-center p-6 bg-amber-50 text-amber-800 rounded-2xl font-bold border border-amber-200">
                    {{ session('info') }}
                </div>

            @else
                <form action="{{ route('rsvp.simpan', $event->id) }}" method="POST" class="space-y-5">
                    @csrf
                    
                    <div>
                        <label class="block text-medium font-semibold text-sage mb-1 ml-1">Nama Lengkap *</label>
                        <input type="text" name="nama" required placeholder="Masukkan nama Anda..."
                               class="w-full bg-[#F9F0EB] rounded-2xl py-3 px-5 text-pink text-medium outline-none focus:ring-2 focus:ring-[#CF8890] font-bold transition">
                    </div>

                    <div>
                        <label class="block text-medium font-semibold text-sage mb-1 ml-1">Instansi / Organisasi <span class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                        <input type="text" name="instansi" placeholder="Asal instansi atau perusahaan..."
                               class="w-full bg-[#F9F0EB] rounded-2xl py-3 px-5 text-pink text-medium outline-none focus:ring-2 focus:ring-[#CF8890] font-bold transition">
                    </div>

                    <div>
                        <label class="block text-medium font-semibold text-sage mb-1 ml-1">No. WhatsApp / Telepon <span class="text-xs font-normal text-gray-400">(Opsional)</span></label>
                        <input type="tel" name="no_telp" placeholder="Contoh: 081234567xxx"
                               class="w-full bg-[#F9F0EB] rounded-2xl py-3 px-5 text-pink text-medium outline-none focus:ring-2 focus:ring-[#CF8890] font-bold transition">
                    </div>

                    <div>
                        <label class="block text-medium font-semibold text-sage mb-2 ml-1">Konfirmasi Kehadiran *</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="border-2 border-[#E9C6B3] rounded-2xl p-2.5 flex flex-col items-center justify-center cursor-pointer hover:bg-[#F9F0EB] transition">
                                <input type="radio" name="konfirmasi" value="hadir" id="radioHadir" required class="accent-[#CF8890] scale-125 mb-2">
                                <span class="font-bold text-pink text-sm">Ya, Saya Hadir</span>
                            </label>
                            <label class="border-2 border-[#E9C6B3] rounded-2xl p-2.5 flex flex-col items-center justify-center cursor-pointer hover:bg-[#F9F0EB] transition">
                                <input type="radio" name="konfirmasi" value="tidak_hadir" id="radioTidakHadir" required class="accent-[#CF8890] scale-125 mb-2">
                                <span class="font-bold text-[#7F0303] text-sm">Maaf, Berhalangan</span>
                            </label>
                        </div>
                    </div>

                    <div id="jumlahOrangWrapper" class="hidden transition-all duration-300">
                        <label class="block text-medium font-semibold text-sage mb-1 ml-1">Jumlah Orang yang Dibawa *</label>
                        <input type="number" name="jumlah_undangan" id="jumlahOrangInput" value="1" min="1" max="10"
                               class="w-full bg-[#F9F0EB] rounded-2xl py-3 px-5 text-pink text-medium outline-none focus:ring-2 focus:ring-[#CF8890] font-semibold transition" placeholder="Termasuk Anda (Contoh: 1)">
                        <p class="text-[14px] text-gray-400 mt-1 ml-1">*Maksimal membawa 10 orang termasuk Anda.</p>
                    </div>

                    <button type="submit" class="w-full bg-sage hover:bg-[#CF8890] transition text-white py-2.5 rounded-2xl font-bold shadow-lg uppercase tracking-widest text-xl mt-2">
                        Kirim Konfirmasi
                    </button>
                </form>
            @endif
        </div>
    </div>

    <script>
        const radioHadir = document.getElementById('radioHadir');
        const radioTidakHadir = document.getElementById('radioTidakHadir');
        const jumlahOrangWrapper = document.getElementById('jumlahOrangWrapper');
        const jumlahOrangInput = document.getElementById('jumlahOrangInput');

        radioHadir.addEventListener('change', function() {
            if (this.checked) {
                jumlahOrangWrapper.classList.remove('hidden');
                jumlahOrangInput.setAttribute('required', 'required');
            }
        });

        radioTidakHadir.addEventListener('change', function() {
            if (this.checked) {
                jumlahOrangWrapper.classList.add('hidden');
                jumlahOrangInput.removeAttribute('required');
                jumlahOrangInput.value = ''; 
            }
        });
    </script>
</body>
</html>
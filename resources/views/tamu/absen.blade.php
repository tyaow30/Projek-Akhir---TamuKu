<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TamuKu - Digital Guest Book</title>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.25/webcam.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
    
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F0CCD0] min-h-screen flex flex-col items-center justify-center p-4 pt-16 poppins">

    <div class="bg-[#FAEDDD] w-full max-w-6xl rounded-[2.5rem] shadow-lg p-8 flex flex-col items-center relative border-4 border-white"
         x-data="absensiHandler()"
         x-init="initWebcam()">
         
        <div class="absolute -top-5 bg-[#E9C6B3] px-6 py-1.5 rounded-full border-2 border-white shadow-sm flex items-center gap-1">
            <img src="{{ asset('assets/logo_teks.png') }}" class="h-12 w-36" alt="TamuKu">
        </div>

        <h1 class="text-6xl font-black text-[#757E5F] mt-10 tracking-wide text-center">
            {{ $namaEvent->nama_acara ?? $nama_acara ?? 'Selamat Datang di Acara Kami' }}
        </h1>
        
        <div class="mt-4 mb-1 text-center min-h-[40px]">
            <p class="text-[#CF8890] font-semibold text-xl" x-show="step === 'waiting'">
                Silahkan Scan QR Undangan Anda
            </p>
            
            <div x-show="step !== 'waiting'" x-cloak x-transition>
                <h2 class="text-3xl font-black text-[#757E5F]">
                    Selamat Datang, <span class="text-[#CF8890]" x-text="tamuNama">{{ $tamu->nama ?? 'Tamu' }}</span>!
                </h2>
                <p class="text-[#CF8890] font-semibold text-xl mt-1" x-show="step === 'countdown'">
                    Silahkan Ambil Foto Anda
                </p>
            </div>
        </div>

        <div class="relative my-4 w-full aspect-video bg-[#A3A3A3] rounded-2xl border-4 border-white shadow-sm overflow-hidden flex items-center justify-center">
    
            <style>
                #my_camera, #my_camera video {
                    width: 100% !important;
                    height: 100% !important;
                    object-fit: cover !important;
                }
            </style>

            <div id="my_camera" class="w-full h-full object-cover" x-show="step !== 'captured'"></div>
            
            <img :src="rawImage" class="w-full h-full object-cover absolute inset-0" x-show="step === 'captured'" x-cloak>

            <div class="absolute inset-0 bg-black/30 flex items-center justify-center z-50" x-show="countdown > 0" x-cloak>
                <span class="text-white text-8xl font-black font-mono" x-text="countdown"></span>
            </div>
        </div>

        <p class="text-xl font-semibold mb-4 text-center">
            <span class="text-[#CF8890]">Status :</span> 
            <span class="text-[#757E5F]" x-text="statusText"></span>
        </p>
        
    </div>

    <script>
        function absensiHandler() {
            return {
                step: 'waiting',
                statusText: 'Menunggu scan . . .',
                tamuNama: '',
                tamuToken: '',
                countdown: 0,
                rawImage: '',

                initWebcam() {
                    Webcam.set({
                        width: 640,
                        height: 480,
                        dest_width: 640,
                        dest_height: 480,
                        image_format: 'jpeg',
                        jpeg_quality: 95,
                        constraints: { facingMode: 'user' }
                    });
                    
                    Webcam.attach('#my_camera');

                    // --- STRATEGI BUFFER KEYBOARD SCANNER (ANTI-SHIFT & COCOK UNTUK HARDWARE) ---
                    let scannerBuffer = '';
                    let terakhirKetik = Date.now();

                    window.addEventListener('keydown', (e) => {
                        const waktuSekarang = Date.now();

                        // 1. Amankan dari tombol modifier. Kunci utamanya di sini!
                        // Kita abaikan 'Shift', 'Control', dll. agar teks kata "Shift" TIDAK MASUK ke buffer.
                        if (['Shift', 'Control', 'Alt', 'CapsLock', 'Meta', 'Tab'].includes(e.key)) {
                            return;
                        }

                        // 2. Jika scanner mengirim tombol ENTER (Selesai Scan)
                        if (e.key === 'Enter') {
                            e.preventDefault(); // Mencegah form submit/reload tidak sengaja
                            
                            let tokenHasilScan = scannerBuffer.trim();
                            scannerBuffer = ''; // Langsung kosongkan buffer untuk scan berikutnya
                            
                            // Bersihkan sekali lagi buat jaga-jaga kalau ada sisa teks "Shift"
                            tokenHasilScan = tokenHasilScan.replace(/Shift/g, '');
                            
                            console.log("Token bersih yang siap dikirim:", tokenHasilScan);
                            
                            if (tokenHasilScan !== '') {
                                // Jalankan fungsi verifikasi bawaan aplikasi kamu
                                this.verifikasiToken(tokenHasilScan);
                            }
                            return;
                        }

                        // 3. Jika tombol biasa, masukkan ke dalam buffer
                        // Setel toleransi waktu ke 300ms. Kalau jeda ngetik lebih dari ini, berarti diketik manusia (bukan scanner), maka reset.
                        if (waktuSekarang - terakhirKetik > 300) {
                            scannerBuffer = '';
                        }
                        
                        scannerBuffer += e.key;
                        terakhirKetik = waktuSekarang;
                    });

                    // Backup auto-scan pakai kamera webcam langsung
                    Webcam.on('live', () => {
                        const video = document.querySelector('#my_camera video');
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');

                        const cekFrameVideo = () => {
                            if (this.step === 'waiting' && video && video.readyState === video.HAVE_ENOUGH_DATA) {
                                canvas.width = video.videoWidth;
                                canvas.height = video.videoHeight;
                                ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
                                
                                const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
                                const code = jsQR(imageData.data, imageData.width, imageData.height, {
                                    inversionAttempts: "dontInvert",
                                });

                                if (code) {
                                    this.verifikasiToken(code.data);
                                }
                            }
                            requestAnimationFrame(cekFrameVideo);
                        };
                        requestAnimationFrame(cekFrameVideo);
                    });
                },

                verifikasiToken(token) {
                    this.step = 'verifying';
                    this.statusText = 'Memverifikasi QR Code...';

                    let inputToken = token.trim();

                    // Bersihkan mutasi text "Shift"
                    inputToken = inputToken.replace(/Shift/g, '');

                    // Ambil ujung token jika inputnya adalah URL penuh
                    if (inputToken.includes('/')) {
                        let bagianUrl = inputToken.split('/');
                        inputToken = bagianUrl[bagianUrl.length - 1];
                    }

                    // --- PENGGUNAAN BYPASS URL DINAMIS MURNI BROWSER ---
                    // Mengambil domain / IP lokal yang sedang aktif secara real-time
                    let baseDomain = window.location.protocol + "//" + window.location.host;
                    let urlCek = baseDomain + '/absen/cek-token/' + encodeURIComponent(inputToken);

                    console.log("Mencoba menembak URL verifikasi ke:", urlCek);

                    $.ajax({
                        url: urlCek,
                        type: 'GET',
                        dataType: 'json',
                        success: (data) => {
                            console.log("Respon sukses dari server:", data);
                            if (data && (data.success === true || data.success === "true")) {
                                this.tamuNama = data.nama;
                                this.tamuToken = inputToken;
                                this.prosesSuksesScan();
                            } else {
                                alert(data.message || "Token tidak valid / Gagal verifikasi!");
                                this.resetSistem();
                            }
                        },
                        error: (xhr, status, error) => {
                            console.error("STATUS AJX EROR:", status);
                            console.error("TEXT ERROR ASLI:", error);
                            console.error("RESPON TEXT SERVER:", xhr.responseText);
                            alert("Gagal menghubungi server untuk verifikasi! Status: " + xhr.status);
                            this.resetSistem();
                        }
                    });
                },

                prosesSuksesScan() {
                    this.step = 'countdown';
                    this.statusText = 'Kamera aktif'; 
                    
                    this.countdown = 3; 
                    let timer = setInterval(() => {
                        this.countdown--;
                        if (this.countdown <= 0) {
                            clearInterval(timer);
                            this.capture();
                        }
                    }, 1000);
                },

                capture() {
                    Webcam.snap((data_uri) => {
                        this.rawImage = data_uri;
                        this.step = 'captured';
                        this.statusText = 'Foto berhasil diambil!';

                        // --- PENGGUNAAN BYPASS URL DINAMIS MURNI BROWSER ---
                        let baseDomain = window.location.protocol + "//" + window.location.host;
                        let urlSimpan = baseDomain + '/tamu/simpan-absen/' + encodeURIComponent(this.tamuToken);

                        console.log("Mencoba upload foto ke:", urlSimpan);

                        $.ajax({
                            url: urlSimpan,
                            type: 'POST',
                            data: {
                                _token: "{{ csrf_token() }}",
                                foto: this.rawImage
                            },
                            success: (res) => {
                                console.log("Foto Berhasil Disimpan:", res);
                                setTimeout(() => {
                                    this.resetSistem();
                                }, 3000);
                            },
                            error: (err) => {
                                console.error("Detail Eror Simpan Foto:", err.responseText);
                                alert("Koneksi gagal saat menyimpan foto!");
                                this.resetSistem();
                            }
                        });
                    });
                },

                resetSistem() {
                    this.step = 'waiting';
                    this.statusText = 'Menunggu scan . . .';
                    this.tamuNama = '';
                    this.tamuToken = '';
                    this.countdown = 0;
                    this.rawImage = '';
                }
            }
        }
    </script>
</body>
</html>
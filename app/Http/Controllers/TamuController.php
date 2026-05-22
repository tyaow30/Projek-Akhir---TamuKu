<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tamu;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TamuExport;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\Facades\Storage;
use App\Models\Event;
use zipArchive;
use Illuminate\Support\Facades\File;

class TamuController extends Controller
{
    public function index(Request $request)
    {   
        $activeEventId = session('active_event_id');
        
        if (!$activeEventId) {
            return redirect()->route('events.index')->with('error', 'Pilih acara terlebih dahulu!');
        }

        $namaEvent = Event::find($activeEventId);
        $query = Tamu::where('event_id', $activeEventId);

        // Satu query utama untuk filter
        $query = Tamu::where('event_id', $activeEventId);

        // Logic Search & Filter (Tetap sama kyk kode lu)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%$search%")
                ->orWhere('instansi', 'like', "%$search%")
                ->orWhere('no_telp', 'like', "%$search%");
            });
        }

        if ($request->filled('filter') && $request->filter != 'Semua') {
            $query->where('status', $request->filter);
        }

        // Ambil data untuk tabel
        $semuatamu = $query->latest()->paginate(10)->withQueryString();

        // Statistik (Hitung dari tamu yang HANYA di acara ini)
        $tamuUndangan = Tamu::where('event_id', $activeEventId)->sum('jumlah_undangan');
        $totalTamuTerdaftar = Tamu::where('event_id', $activeEventId)->count();
        $jumlahOrangHadir = Tamu::where('event_id', $activeEventId)->where('status', 'Hadir')->sum('jumlah_undangan');
        $belumHadir = Tamu::where('event_id', $activeEventId)->where('status', 'Belum Hadir')->count();

        return view('admin.tamu.index', compact(
            'semuatamu', 'tamuUndangan', 'totalTamuTerdaftar', 'jumlahOrangHadir', 'belumHadir', 'namaEvent'
        ));
    }
    

    public function store(Request $request)
    {
        $activeEventId = session('active_event_id');
        if (!$activeEventId) {
            return redirect()->route('events.index')->with('error', 'Silakan pilih acara terlebih dahulu.');
        }

        $request->validate([
            'nama' => 'required|string|max:255',
            'instansi' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:12',
            'jumlah_undangan' => 'required|integer|min:1|max:10',
        ]);

        Tamu::create([
            'event_id' => $activeEventId,
            'nama' => $request->nama,
            'no_telp' => $request->no_telp,
            'instansi' => $request->instansi,
            'jumlah_undangan' => $request->jumlah_undangan ?? 1,
            'status' => 'Belum Hadir',
            'waktu_datang' => null,
            'foto' => null,
            'token' => \Illuminate\Support\Str::random(10),
        ]);

        return redirect()->back()->with('success', 'Tamu berhasil ditambahkan!');
    }

    public function showCheckin($token)
    {
        $tamu = Tamu::where('token', $token)->firstOrFail();
        return view('admin.checkin', compact('tamu'));
    }

    public function checkin($token)
    {
        // Cari tamunya berdasarkan token
        $tamu = Tamu::where('token', $token)->first();

        if ($tamu) {
            $tamu->status = 'Hadir';
            $tamu->waktu_datang = now();
            $tamu->save(); 

            return redirect()->route('tamu.index')->with('success', 'Berhasil Absen!');
        }

        if ($tamu->status == 'Hadir') {
            return redirect()->route('tamu.index')->with('error', 'Tamu ini sudah melakukan absen pada ' . $tamu->waktu_datang);
        }

        return redirect()->route('tamu.index')->with('error', 'Token tidak valid!');
    }

    public function update(Request $request, $id)
    {
        $tamu = Tamu::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'instansi' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:12',
            'jumlah_undangan' => 'required|integer|min:1|max:10',
        ]);

        $tamu->update([
            'nama' => $request->nama,
            'instansi' => $request->instansi,
            'no_telp' => $request->no_telp,
            'jumlah_undangan' => $request->jumlah_undangan ?? 1,
        ]);

        $tamu->update($request->only(['nama', 'instansi', 'no_telp', 'jumlah_undangan']));
        $tamu->save();

        return redirect()->back()->with('success', 'Data Tamu berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $tamu = Tamu::findOrFail($id);
        $tamu->delete();

        return redirect()->back()->with('success', 'Data Tamu berhasil dihapus!');
    }

    public function exportExcel()
    {
        $activeEventId = session('active_event_id');
        if (!session('active_event_id')) {
            return redirect()->route('events.index')->with('error', 'Silakan pilih acara terlebih dahulu.');
        }

        $eventId = session('active_event_id');
        return Excel::download(new \App\Exports\TamuExport($activeEventId), 'data_tamu.xlsx');
    }

    public function downloadQrCode($id)
    {
        $tamu = Tamu::findOrFail($id);
        
        // Cukup generate token aslinya saja, jangan masukkan url()!
        $qrCode = QrCode::size(300)
            ->margin(1)
            ->generate($tamu->token); 
            
        $fileName = 'qr_code_' . str_replace(' ', '_', $tamu->nama) . '.svg';
        $header=[
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Content-Type'=> 'image/svg+xml',];
        
        return response($qrCode, 200, $header);
    }

    public function dashboard()
    {
        $activeEventId = session('active_event_id');
        if (!$activeEventId) {
            return redirect()->route('events.index');
        }

        // 1. Ambil data tamu buat tabel (Tambahin baris ini!)
        $semuatamu = Tamu::where('event_id', $activeEventId)->latest()->paginate(10);

        // 2. Statistik
        $tamuUndangan = Tamu::where('event_id', $activeEventId)->sum('jumlah_undangan');
        $totalTamuTerdaftar = Tamu::where('event_id', $activeEventId)->count();
        $jumlahOrangHadir = Tamu::where('event_id', $activeEventId)
                                ->where('status', 'Hadir')
                                ->sum('jumlah_undangan');
        $belumHadir = Tamu::where('event_id', $activeEventId)
                            ->where('status', 'Belum Hadir')
                            ->count();

        // 3. Kirim $semuatamu ke view
        return view('admin.dashboard', compact(
            'semuatamu',
            'tamuUndangan', 
            'totalTamuTerdaftar', 
            'jumlahOrangHadir', 
            'belumHadir'
        ));
    }

    public function fotoKehadiran(Request $request)
    {
        $activeEventId = session('active_event_id');
        if (!$activeEventId) return redirect()->route('events.index');

        $query = Tamu::where('event_id', $activeEventId)->whereNotNull('foto');

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $semuafoto = $query->latest()->paginate(10);
        $totalFoto = Tamu::where('event_id', $activeEventId)->whereNotNull('foto')->count();

        return view('admin.tamu.foto', compact('semuafoto', 'totalFoto'));
    }

    public function halamanAbsen($token) {
        $tamu = Tamu::with('event')->where('token', $token)->first();

        // dd($tamu->event);

        if (!$tamu) {
            return response()->view('errors.404', [], 404);
        }

        if ($tamu->status == 'Hadir') {
            return "<h3>Tamu atas nama <b>{$tamu->nama}</b> sudah melaksanakan absensi.</h3>";
        }

        return view('tamu.absen', compact('tamu'));
    }

    public function simpanAbsen(Request $request, $token) {
        // 1. Bersihkan token dari mutasi kata 'Shift'
        $tokenBersih = str_replace('Shift', '', trim($token));

        $tamu = Tamu::with('event')->where('token', $tokenBersih)->first();

        if (!$tamu) {
            return response()->json(['success' => false, 'message' => 'Tamu tidak ditemukan!'], 404);
        }

        // Ambil data foto (base64)
        $img = $request->foto; 
        if (!$img) {
            return response()->json(['success' => false, 'message' => 'Data foto tidak terdeteksi!'], 400);
        }

        $folderPath = "uploads/foto_tamu/";
        
        $image_parts = explode(";base64,", $img);
        $image_type_aux = explode("image/", $image_parts[0]);
        $image_type = $image_type_aux[1];
        $image_base64 = base64_decode($image_parts[1]);
        
        $fileName = time() . '_' . $tamu->id . '.png';
        $file = $folderPath . $fileName;

        // Simpan ke storage/app/public/uploads/foto_tamu
        Storage::disk('public')->put($file, $image_base64);

        // 2. Update status tamu dengan format waktu DATETIME yang didukung database (Y-m-d H:i:s)
        $tamu->update([
            'status' => 'Hadir',
            'waktu_datang' => now(), // Menghasilkan format standar Y-m-d H:i:s yang aman untuk DB
            'foto' => $file
        ]);

        return response()->json(['success' => true, 'message' => 'Absensi dan foto berhasil disimpan!']);
    }

    public function formRsvp($event_id)
    {
        $event = Event::find($event_id);
        if (!$event) {
            return "Maaf, acara tidak ditemukan!";
        }
        return view('tamu.rsvp', compact('event'));
    }

    public function simpanRsvp(Request $request, $event_id)
    {
        // Validasi input data
        $request->validate([
            'nama' => 'required|string|max:255',
            'instansi' => 'nullable|string|max:255',
            'no_telp' => 'nullable|string|max:20',
            'konfirmasi' => 'required|in:hadir,tidak_hadir',
            'jumlah_undangan' => 'required_if:konfirmasi,hadir|nullable|integer|min:1|max:10',
        ]);

        if ($request->konfirmasi === 'tidak_hadir') {
            Tamu::create([
                'event_id' => $event_id,
                'nama' => $request->nama,
                'instansi' => $request->instansi,
                'no_telp' => $request->no_telp,
                'jumlah_undangan' => 0, // Set 0 karena tidak datang
                'token' => null,
                'status' => 'tidak_hadir'
            ]);
            
            return redirect()->back()->with('info', 'Terima kasih atas konfirmasi Anda!');
        }

        // (Generate Token & QR)
        $tokenUnik = Str::random(10);

        $tamu = Tamu::create([
            'event_id' => $event_id,
            'nama' => $request->nama,
            'instansi' => $request->instansi,
            'no_telp' => $request->no_telp,
            'jumlah_undangan' => $request->jumlah_undangan,
            'token' => $tokenUnik,
            'status' => 'Belum Hadir' 
        ]);

        return redirect()->back()->with([
            'sukses' => true,
            'nama_tamu' => $tamu->nama,
            'token_absen' => $tamu->token
        ]);
    }

    // --- SELESAI SIMPAN RSVP, DI SINI PERUBAHAN BARUNYA ---

    public function scannerUtama()
    {
        return view('admin.tamu.scanner');
    }

    public function scannerProses(Request $request)
    {
        // Cari tamu berdasarkan token hasil scan
        $tamu = Tamu::where('token', $request->token)->first();

        if (!$tamu) {
            return response()->json(['status' => 'error', 'message' => 'Waduh bro, QR Code tidak valid!']);
        }

        if ($tamu->status == 'Hadir') {
            return response()->json(['status' => 'warning', 'message' => 'Tamu atas nama ' . $tamu->nama . ' sudah absen sebelumnya!']);
        }

        // Proses hadirkan tamu (format waktu disesuaikan tanpa detik)
        $tamu->update([
            'status' => 'Hadir',
            'waktu_datang' => now()->format('Y-m-d H:i')
        ]);

        return response()->json([
            'status' => 'success', 
            'message' => 'Berhasil! ' . $tamu->nama . ' berhasil check-in.'
        ]);
    }

    public function cekToken($token)
    {
        $tamu = Tamu::where('token', $token)->first();

        if (!$tamu) {
            return response()->json([
                'success' => false,
                'message' => 'Undangan tidak terdaftar!'
            ], 404); // Berikan status 404 dalam bentuk JSON
        }

        return response()->json([
            'success' => true,
            'data' => $tamu
        ]);
    }

    public function downloadAllFoto()
    {
        // 1. Ambil HANYA tamu yang berstatus Hadir dan kolom fotonya isi
        $tamuValid = Tamu::where('status', 'Hadir')
                        ->whereNotNull('foto')
                        ->where('foto', '!=', '')
                        ->get();

        if ($tamuValid->isEmpty()) {
            return back()->with('error', 'Gagal download! Tidak ada data foto tamu yang valid.');
        }

        $zipFileName = 'Foto_Kehadiran_Tamu_' . date('Y-m-d_H-i-s') . '.zip';
        $zipFilePath = storage_path('app/' . $zipFileName); 

        $publicAbsenPath = public_path('storage/uploads/foto_tamu');

        $zip = new ZipArchive;
        if ($zip->open($zipFilePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
            
            foreach ($tamuValid as $tamu) {
                
                // --- TRICK JITU UNTUK FIX DATA DUPAN ---
                // Menggunakan basename() supaya string "uploads/foto_tamu/1779259446_12.png" 
                // otomatis dipotong bersih, diambil nama file ujungnya aja: "1779259446_12.png"
                $namaFileAsli = basename($tamu->foto); 
                
                $fullFilePath = $publicAbsenPath . '/' . $namaFileAsli;

                // Cek apakah file fisiknya beneran ada di laptop lu
                if (File::exists($fullFilePath)) {
                    $namaTamu = $tamu->nama ? $tamu->nama : 'Tamu_Tanpa_Nama';
                    
                    // Bersihkan nama dari karakter aneh ilegal Windows
                    $namaTamuBersih = preg_replace('/[^A-Za-z0-9_\-]/', '_', $namaTamu);
                    
                    // Gabungin nama baru: Dupan_1779259446_12.png
                    $namaFileBaru = $namaTamuBersih . '_' . $namaFileAsli;

                    $zip->addFile($fullFilePath, $namaFileBaru);
                }
            }
            $zip->close();
        }

        if (file_exists($zipFilePath) && filesize($zipFilePath) > 22) {
            return response()->download($zipFilePath)->deleteFileAfterSend(true);
        } else {
            if (file_exists($zipFilePath)) { @unlink($zipFilePath); }
            return back()->with('error', 'Gagal mendownload! File foto fisik tidak ditemukan di folder.');
        }
    }
}
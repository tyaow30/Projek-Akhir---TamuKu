<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Support\Facades\Mail;
use App\Mail\BackupDataExport;
use App\Models\Tamu;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function purge(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        if ($request->query('backup') == 'yes') {
            // 1. Logika kirim Excel ke email admin di sini
            // (Bisa pakai Excel::download atau kirim via Mail)
            // Mail::to('admin@email.com')->send(new BackupDataExport($event));
        }

        // 2. Hapus Event (Tamu otomatis kehapus karena cascade di database)
        $event->delete();

        return response()->json([
            'status' => 'success',
            'message' => "Data acara '{$event->nama_acara}' berhasil dibersihkan!"
        ]);
    }

    public function index()
    {
        $events = Event::all();
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_acara' => 'required|string|max:255',
            'tanggal_acara' => 'required|date',
        ]);

        Event::create([
            'nama_acara' => $request->nama_acara,
            'tanggal_acara' => $request->tanggal_acara,
            'slug' => \Illuminate\Support\Str::slug($request->nama_acara) . '-' . time() . rand(1000, 9999),
        ]);

        $request->session()->forget(['active_event_id', 'active_event_name']);
        $request->session()->put('active_event_id', Event::latest()->first()->id);
        $request->session()->put('active_event_name', $request->nama_acara);
        $request->session()->save();

        return redirect()->route('tamu.index')->with('success', 'Acara ' . $request->nama_acara . ' berhasil ditambahkan!');
    }

    public function pilihAcara(Request $request, $id)
    {
        $event = Event::findOrFail($id);
        $request->session()->forget(['active_event_id', 'active_event_name']);
        $request->session()->put('active_event_id', $event->id);
        $request->session()->put('active_event_name', $event->nama_acara);
        $request->session()->save();
        session(['active_event_id' => $event->id]);
        session(['active_event_name' => $event->nama_acara]);

        return redirect()->route('tamu.index')->with('success', "Sedang mengelola acara '{$event->nama_acara}'!");
    }

    public function destroy($id)
    {
        $event = Event::find($id);

        if (!$event) {
            return redirect()->route('events.index')->with('error', 'Acara tidak ditemukan!');
        }

        DB::transaction(function () use ($event) {
            $paraTamu = Tamu::where('event_id', $event->id)->get();
            foreach ($paraTamu as $tamu) {
                if ($tamu->foto) {
                    $namaFile = str_replace('/storage/', '', $tamu->foto);
                    Storage::disk('public')->delete($namaFile);
                }
            }

            $event->tamus()->delete(); // Hapus semua tamu terkait acara ini
            $event->delete(); // Hapus acara
        });

        Tamu::where('event_id', $event->id)->delete();

        return redirect()->route('events.index')->with('success', "Acara '{$event->nama_acara}' berhasil dihapus!");
    }
}

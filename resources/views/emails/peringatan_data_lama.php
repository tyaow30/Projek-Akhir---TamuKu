<!DOCTYPE html>
<html>
<head>
    <title>Peringatan Data Acara Lama</title>
</head>
<body style="font-family: sans-serif; line-height: 1.6;">
    <h2>Halo Admin,</h2>
    <p>Acara <strong>{{ $acara->nama_acara }}</strong> sudah berusia lebih dari 2 tahun (Dibuat: {{ $acara->created_at->format('d M Y') }}).</p>
    <p>Sesuai kebijakan manajemen data, Anda bisa memilih tindakan berikut:</p>

    <div style="margin-top: 20px;">
        <a href="{{ url('/admin/event/purge/'.$acara->id.'?backup=yes') }}" 
           style="background: #757E5F; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; margin-right: 10px;">
           Simpan ke Excel & Hapus
        </a>

        <a href="{{ url('/admin/event/purge/'.$acara->id.'?backup=no') }}" 
           style="background: #7F0303; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
           Hapus Langsung
        </a>
    </div>

    <p style="margin-top: 30px; font-size: 12px; color: #666;">
        *Jika tidak ada tindakan, data akan tetap tersimpan namun disarankan untuk dibersihkan demi performa database.
    </p>
</body>
</html>
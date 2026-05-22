{{-- MODAL TAMBAH --}}
<div x-show="openTambahModal" class="fixed inset-0 z-[160] flex items-center justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm" x-cloak>
    <div @click.outside="openTambahModal = false" class="bg-[#F9F0EB] w-full max-w-lg p-8 rounded-[3rem] shadow-2xl relative border-4 border-white">
        <h2 class="text-4xl font-bold text-[#CF8890] text-center mb-8">Tambah Data Tamu</h2>
        <form action="{{ route('tamu.store') }}" method="POST">
            @csrf
            <input type="hidden" name="event_id" value="{{ session('active_event_id') }}">
            <div class="relative mb-4">
                <input type="text" name="nama" placeholder="Nama" required class="w-full bg-[#D1D5DB] p-4 rounded-xl outline-none pr-12">
            </div>
            <div class="relative mb-4">
                <input type="text" name="instansi" placeholder="Asal Instansi (Opsional)" class="w-full bg-[#D1D5DB] p-4 rounded-xl outline-none">
            </div>
            <div class="relative mb-6">
                <input type="text" name="no_telp" placeholder="No.Telp" class="w-full bg-[#D1D5DB] p-4 rounded-xl outline-none">
            </div>
            <div class="flex items-center justify-center gap-4 mb-8">
                <span class="text-xl font-semibold">Jumlah Undangan:</span>
                <input type="number" name="jumlah_undangan" value="1" min="1" max="10" class="bg-[#D1D5DB] w-16 text-center py-2 rounded-xl font-bold">
            </div>
            <div class="flex justify-center">
                <button type="submit" class="bg-[#757E5F] text-white text-2xl font-bold px-16 py-3 rounded-full uppercase tracking-widest">SIMPAN</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL EDIT --}}
<div x-show="openEditModal" class="fixed inset-0 z-[160] flex items-center justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm" x-cloak>
    <div @click.outside="openEditModal = false" class="bg-[#F9F0EB] w-full max-w-lg p-8 rounded-[3rem] shadow-2xl relative border-4 border-white">
        <h2 class="text-4xl font-bold text-[#CF8890] text-center mb-8">Edit Data Tamu</h2>
        <form :action="'/tamu/update/' + editData.id" method="POST">
            @csrf
            @method('PUT')

            <div class="relative mb-4">
                <input type="text" name="nama" x-model="editData.nama" required 
                    class="w-full bg-[#D1D5DB] p-4 rounded-xl outline-none">
            </div>

            <div class="relative mb-4">
                <input type="text" name="instansi" x-model="editData.instansi" 
                    placeholder="Asal Instansi"
                    class="w-full bg-[#D1D5DB] p-4 rounded-xl outline-none">
            </div>

            <div class="relative mb-6">
                <input type="text" name="no_telp" x-model="editData.no_telp" 
                    placeholder="No.Telp"
                    class="w-full bg-[#D1D5DB] p-4 rounded-xl outline-none">
            </div>

            <div class="flex items-center justify-center gap-4 mb-8">
                <span class="text-xl font-semibold">Jumlah Undangan :</span>
                <input type="number" name="jumlah_undangan" x-model="editData.jumlah_undangan" 
                    class="bg-[#D1D5DB] w-12 text-center py-2 rounded-xl font-bold">
            </div>

            <div class="flex justify-center gap-4">
                <button type="button" @click="openEditModal = false" class="bg-[#7F0303] text-2xl text-white font-bold px-10 py-3 rounded-full">BATAL</button>
                <button type="submit" class="bg-[#757E5F] text-2xl text-white font-bold px-10 py-3 rounded-full">SIMPAN</button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL HAPUS --}}
<div x-show="openHapusModal" class="fixed inset-0 z-[160] flex items-center justify-center bg-black bg-opacity-50 px-4 backdrop-blur-sm" x-cloak>
    <div @click.outside="openHapusModal = false" class="bg-[#F9F0EB] w-full max-w-lg p-8 rounded-[3rem] text-center border-4 border-white">
        <h2 class="text-4xl font-bold text-[#CF8890] mb-4">Hapus Data?</h2>
        <p class="text-[#CF8890] text-xl mb-10 leading-relaxed px-6">
                Apa Anda yakin ingin menghapus data tamu ini?
        </p>
        <div class="flex justify-center gap-4">
            <button @click="openHapusModal = false" class="bg-[#7F0303] text-2xl text-white font-bold px-12 py-3 rounded-full">BATAL</button>
            <form :action="`/tamu/delete/${hapusData}`" method="POST">
                @csrf @method('DELETE')
                <button type="submit" class="bg-[#757E5F] text-2xl text-white font-bold px-12 py-3 rounded-full">HAPUS</button>
            </form>
        </div>
    </div>
</div>

{{-- MODAL QR --}}
<div x-show="openQRModal" class="fixed inset-0 z-[160] flex items-center justify-center bg-black/50 px-4 backdrop-blur-sm" x-cloak>
    <div @click.outside="openQRModal = false" class="flex flex-col items-center bg-[#F9F0EB] w-full max-w-md p-6 rounded-[3rem] text-center border-4 border-white">
        <h2 class="text-4xl mb-4 font-bold text-[#CF8890]" x-text="qrData.nama"></h2>
        <div class="bg-white p-4 rounded-3xl border-4 border-black mb-5 w-fit">
            <template x-if="qrData.code">
                <img :src="`https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=${qrData.code}`" class="mx-auto w-48 h-48">
            </template>
        </div>
        <div class="flex justify-center gap-4">
            <button @click="openQRModal = false" class="bg-[#7F0303] text-2xl text-white font-bold px-6 py-3 rounded-full uppercase">Tutup</button>
            <a :href="`/admin/tamu/download-qr/` + qrData.id" class="bg-[#757E5F] text-2xl text-white font-bold px-6 py-3 rounded-full uppercase">Download QR</a>
        </div>
    </div>
</div>
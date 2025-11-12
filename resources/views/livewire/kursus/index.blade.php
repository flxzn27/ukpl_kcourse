<div class="p-6 max-w-5xl mx-auto">
    <h2 class="text-3xl font-bold text-orange-600 mb-6 text-center">Manajemen Kursus 🎓</h2>

    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
            <span class="block sm:inline">{{ session('message') }}</span>
        </div>
    @endif

    <!-- Form Tambah / Edit Kursus -->
    <div class="bg-white shadow-md rounded-2xl p-6 border border-orange-100 mb-8">
        <form wire:submit.prevent="store" class="space-y-4">
            <div class="grid md:grid-cols-2 gap-4">
                <input wire:model="nama_kursus"
                       type="text"
                       placeholder="Nama Kursus"
                       class="w-full border border-gray-300 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 p-2.5 rounded-lg">

                <input wire:model="durasi"
                       type="text"
                       placeholder="Durasi (misal: 3 bulan)"
                       class="w-full border border-gray-300 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 p-2.5 rounded-lg">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <select wire:model="instruktur_id"
                        class="w-full border border-gray-300 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 p-2.5 rounded-lg">
                    <option value="">-- Pilih Instruktur --</option>
                    @foreach($instrukturs as $ins)
                        <option value="{{ $ins->id }}">{{ $ins->nama }}</option>
                    @endforeach
                </select>

                <input wire:model="biaya"
                       type="number"
                       step="0.01"
                       placeholder="Biaya (Rp)"
                       class="w-full border border-gray-300 focus:border-orange-500 focus:ring-1 focus:ring-orange-500 p-2.5 rounded-lg">
            </div>

            <div class="flex gap-3 justify-end">
                <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white px-5 py-2 rounded-lg shadow-sm transition">
                    {{ $isEdit ? 'Update' : 'Tambah' }}
                </button>
                @if($isEdit)
                    <button type="button"
                            wire:click="resetForm"
                            class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-lg shadow-sm transition">
                        Batal
                    </button>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Kursus -->
    <div class="bg-white shadow-md rounded-2xl border border-orange-100 overflow-hidden">
        <table class="w-full table-auto text-sm text-left">
            <thead class="bg-orange-500 text-white">
                <tr>
                    <th class="p-3">#</th>
                    <th class="p-3">Kursus</th>
                    <th class="p-3">Durasi</th>
                    <th class="p-3">Instruktur</th>
                    <th class="p-3">Biaya</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kursuses as $i => $k)
                    <tr class="hover:bg-orange-50 transition">
                        <td class="border-t p-3">{{ $i + 1 }}</td>
                        <td class="border-t p-3 font-medium text-gray-800">{{ $k->nama_kursus }}</td>
                        <td class="border-t p-3 text-gray-700">{{ $k->durasi }}</td>
                        <td class="border-t p-3 text-gray-700">{{ $k->instruktur->nama }}</td>
                        <td class="border-t p-3 text-gray-700">Rp{{ number_format($k->biaya, 0, ',', '.') }}</td>
                        <td class="border-t p-3 text-center space-x-3">
                            <button 
                                dusk="edit-kursus-{{ $k->id }}"
                                wire:click="edit({{ $k->id }})" 
                                class="text-orange-600 hover:underline font-semibold">
                                Edit
                            </button>
                            <button 
                                dusk="delete-kursus-{{ $k->id }}"
                                wire:click="delete({{ $k->id }})" 
                                onclick="return confirm('Yakin hapus kursus ini?')" 
                                class="text-red-600 hover:underline font-semibold">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @endforeach

                @if($kursuses->isEmpty())
                    <tr>
                        <td colspan="6" class="text-center py-4 text-gray-500">
                            Belum ada kursus yang terdaftar.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Cuti - PT Digital Nusantara</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-50 text-slate-800 py-10 min-h-screen">

    <div class="max-w-4xl mx-auto px-4">
        <div class="text-center mb-8">
            <h1 class="text-3xl font-extrabold text-indigo-700 tracking-tight">PT DIGITAL NUSANTARA</h1>
            <p class="text-slate-500 mt-1">Sistem Online Pengajuan Cuti Karyawan</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8 mb-10">
            <h2 class="text-xl font-bold text-slate-800 mb-6 pb-2 border-b border-slate-100">Form Pengajuan Cuti</h2>

            <form action="{{ route('cuti.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Karyawan <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nama" value="{{ old('nama') }}"
                            class="w-full px-4 py-2.5 rounded-lg border @error('nama') border-red-400 bg-red-50 @else border-slate-200 @enderror focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                        @error('nama')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">NIP <span
                                class="text-red-500">*</span></label>
                        <input type="text" name="nip" value="{{ old('nip') }}"
                            class="w-full px-4 py-2.5 rounded-lg border @error('nip') border-red-400 bg-red-50 @else border-slate-200 @enderror focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                        @error('nip')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Divisi <span
                                class="text-red-500">*</span></label>
                        <select name="divisi"
                            class="w-full px-4 py-2.5 rounded-lg border @error('divisi') border-red-400 bg-red-50 @else border-slate-200 @enderror focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition bg-white">
                            <option value="">-- Pilih Divisi --</option>
                            @foreach (['IT', 'Keuangan', 'HRD', 'Marketing', 'Operasional'] as $div)
                                <option value="{{ $div }}" {{ old('divisi') == $div ? 'selected' : '' }}>
                                    {{ $div }}</option>
                            @endforeach
                        </select>
                        @error('divisi')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-3">Jenis Cuti <span
                            class="text-red-500">*</span></label>
                    <div
                        class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-slate-50 rounded-xl border border-slate-100">
                        @foreach (['Cuti Tahunan', 'Cuti Sakit', 'Cuti Melahirkan', 'Cuti Urusan Keluarga'] as $jenis)
                            <label class="flex items-center space-x-3 cursor-pointer">
                                <input type="radio" name="jenis_cuti" value="{{ $jenis }}"
                                    {{ old('jenis_cuti') == $jenis ? 'checked' : '' }}
                                    class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-300">
                                <span class="text-sm text-slate-600 font-medium">{{ $jenis }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('jenis_cuti')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Mulai Cuti <span
                                class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai') }}"
                            class="w-full px-4 py-2.5 rounded-lg border @error('tanggal_mulai') border-red-400 bg-red-50 @else border-slate-200 @enderror focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                        @error('tanggal_mulai')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Tanggal Selesai Cuti <span
                                class="text-red-500">*</span></label>
                        <input type="date" name="tanggal_selesai" value="{{ old('tanggal_selesai') }}"
                            class="w-full px-4 py-2.5 rounded-lg border @error('tanggal_selesai') border-red-400 bg-red-50 @else border-slate-200 @enderror focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                        @error('tanggal_selesai')
                            <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Alasan Cuti <span
                            class="text-red-500">*</span></label>
                    <textarea name="alasan" rows="3"
                        class="w-full px-4 py-2.5 rounded-lg border @error('alasan') border-red-400 bg-red-50 @else border-slate-200 @enderror focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition resize-none"
                        placeholder="Tuliskan alasan pengajuan cuti Anda secara detail (minimal 20 karakter)...">{{ old('alasan') }}</textarea>
                    @error('alasan')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor Kontak Darurat <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="kontak_darurat" value="{{ old('kontak_darurat') }}"
                        placeholder="Masukkan nomor telepon yang bisa dihubungi saat darurat..."
                        class="w-full px-4 py-2.5 rounded-lg border @error('kontak_darurat') border-red-400 bg-red-50 @else border-slate-200 @enderror focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 outline-none transition">
                    @error('kontak_darurat')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Surat Pendukung / Dokumen Medis <span
                            class="text-xs text-slate-400">(Opsional, Format PDF max 2MB)</span></label>
                    <input type="file" name="dokumen_pendukung"
                        class="w-full px-4 py-2 rounded-lg border border-slate-200 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition">
                    @error('dokumen_pendukung')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <label class="flex items-start space-x-3 cursor-pointer">
                        <input type="checkbox" name="persetujuan" value="1"
                            {{ old('persetujuan') ? 'checked' : '' }}
                            class="mt-1 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-slate-300 rounded">
                        <span class="text-sm text-slate-600 leading-relaxed font-medium">Saya menyatakan bahwa pengajuan
                            cuti ini telah mendapat persetujuan awal dari atasan.</span>
                    </label>
                    @error('persetujuan')
                        <p class="text-red-500 text-xs mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-2">
                    <button type="submit"
                        class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-indigo-600/10 transition-all cursor-pointer">
                        Kirim Pengajuan Cuti
                    </button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8">
            <h2 class="text-xl font-bold text-slate-800 mb-6">🗓️ Riwayat Pengajuan Cuti Terbaru</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50 text-slate-500 uppercase text-xs font-semibold tracking-wider border-b border-slate-100">
                            <th class="py-3 px-4">Karyawan (NIP)</th>
                            <th class="py-3 px-4">Divisi</th>
                            <th class="py-3 px-4">Jenis Cuti</th>
                            <th class="py-3 px-4">Periode</th>
                            <th class="py-3 px-4">Dokumen</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($riwayat as $r)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="py-3 px-4 font-medium text-slate-900">{{ $r->nama }} <br><span
                                        class="text-xs text-slate-400">{{ $r->nip }}</span></td>
                                <td class="py-3 px-4 text-slate-600">{{ $r->divisi }}</td>
                                <td class="py-3 px-4"><span
                                        class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $r->jenis_cuti }}</span>
                                </td>
                                <td class="py-3 px-4 text-slate-600">{{ $r->tanggal_mulai }} s/d
                                    {{ $r->tanggal_selesai }}</td>
                                <td class="py-3 px-4">
                                    @if ($r->dokumen_pendukung)
                                        <a href="{{ asset('storage/' . $r->dokumen_pendukung) }}" target="_blank"
                                            class="text-indigo-600 hover:underline font-semibold text-xs">Lihat PDF</a>
                                    @else
                                        <span class="text-slate-400 text-xs">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">Belum ada riwayat pengajuan
                                    cuti.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>

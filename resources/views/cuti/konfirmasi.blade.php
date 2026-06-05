<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Berhasil - PT Digital Nusantara</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-slate-50 min-h-screen flex items-center justify-center py-12 px-4">

    @if (session('sukses_data'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    title: 'Berhasil!',
                    text: 'Pengajuan cuti Anda telah sukses disimpan ke database.',
                    icon: 'success',
                    confirmButtonColor: '#4f46e5'
                });
            });
        </script>
    @endif

    @php $data = session('sukses_data'); @endphp

    <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-100 p-8 text-center">
        <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-emerald-100 mb-4">
            <svg class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-slate-900 mb-1">Pengajuan Cuti Berhasil</h1>
        <p class="text-sm text-slate-400 mb-6">Data valid dan berhasil dicatat oleh sistem.</p>

        <div class="bg-slate-50 rounded-xl p-5 text-left space-y-3 border border-slate-100 mb-6 text-sm">
            <div>
                <span class="text-xs font-bold text-slate-400 block uppercase">Nama Karyawan</span>
                <span class="font-medium text-slate-800">{{ data_get($data, 'nama', '-') }}</span>
            </div>
            <div>
                <span class="text-xs font-bold text-slate-400 block uppercase">NIP</span>
                <span class="font-medium text-slate-800">{{ data_get($data, 'nip', '-') }}</span>
            </div>
            <div>
                <span class="text-xs font-bold text-slate-400 block uppercase">Divisi</span>
                <span class="font-medium text-slate-800">{{ data_get($data, 'divisi', '-') }}</span>
            </div>
            <div>
                <span class="text-xs font-bold text-slate-400 block uppercase">Jenis Cuti</span>
                <span class="font-medium text-slate-800">{{ data_get($data, 'jenis_cuti', '-') }}</span>
            </div>
            <div>
                <span class="text-xs font-bold text-slate-400 block uppercase">Periode Cuti</span>
                <span class="font-medium text-slate-800">
                    {{ data_get($data, 'tanggal_mulai', '-') }} s/d {{ data_get($data, 'tanggal_selesai', '-') }}
                </span>
            </div>
            <div>
                <span class="text-xs font-bold text-slate-400 block uppercase">Alasan</span>
                <p class="text-slate-600 mt-0.5">{{ data_get($data, 'alasan', '-') }}</p>
            </div>
        </div>

        <a href="{{ route('cuti.index') }}"
            class="inline-block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-indigo-600/10 transition text-sm">
            Kembali ke Form
        </a>
    </div>

</body>

</html>

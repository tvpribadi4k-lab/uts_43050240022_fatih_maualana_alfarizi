@extends('layouts.app')

@section('title', 'Daftar Ekstrakurikuler')

@section('content')
<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-gray-800">📋 Daftar Siswa Ekstrakurikuler</h2>
    <a href="{{ route('ekstrakurikulers.create') }}" 
       class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition duration-200">
        ➕ Tambah Data
    </a>
</div>

<div class="bg-white shadow-xl rounded-xl overflow-hidden">
    <table class="w-full table-auto">
        <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
            <tr>
                <th class="px-6 py-4 text-left font-semibold">No</th>
                <th class="px-6 py-4 text-left font-semibold">Nama Siswa</th>
                <th class="px-6 py-4 text-left font-semibold">Kelas</th>
                <th class="px-6 py-4 text-left font-semibold">Ekstrakurikuler</th>
                <th class="px-6 py-4 text-left font-semibold">Hari Latihan</th>
                <th class="px-6 py-4 text-left font-semibold">Status</th>
                <th class="px-6 py-4 text-left font-semibold">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200">
            @forelse($ekstrakurikulers as $index => $ekstrakurikuler)
            <tr class="hover:bg-gray-50 transition duration-150">
                <td class="px-6 py-4 font-medium text-gray-900">{{ $loop->iteration }}</td>
                <td class="px-6 py-4">{{ $ekstrakurikuler->nama_siswa }}</td>
                <td class="px-6 py-4 font-semibold text-blue-600">{{ $ekstrakurikuler->kelas }}</td>
                <td class="px-6 py-4">
                    <span class="inline-block bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-semibold">
                        {{ $ekstrakurikuler->ekstrakurikuler }}
                    </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-700">{{ $ekstrakurikuler->hari_latihan }}</td>
                <td class="px-6 py-4">
                    @if($ekstrakurikuler->status_keaktifan === 'aktif')
                        <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm font-semibold">✅ Aktif</span>
                    @else
                        <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-sm font-semibold">❌ Tidak Aktif</span>
                    @endif
                </td>
                <td class="px-6 py-4">
                    <div class="flex space-x-2">
                        <a href="{{ route('ekstrakurikulers.show', $ekstrakurikuler) }}" 
                           class="text-blue-600 hover:text-blue-800 font-medium text-sm">👁️</a>
                        <a href="{{ route('ekstrakurikulers.edit', $ekstrakurikuler) }}" 
                           class="text-yellow-600 hover:text-yellow-800 font-medium text-sm">✏️</a>
                        <form action="{{ route('ekstrakurikulers.destroy', $ekstrakurikuler) }}" method="POST" class="inline" onsubmit="return confirm('Yakin hapus data {{ $ekstrakurikuler->nama_siswa }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800 font-medium text-sm">🗑️</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-6 py-12 text-center text-gray-500 text-xl">📭 Belum ada data ekstrakurikuler</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-8 text-sm text-gray-500 text-center">
    Total data: {{ $ekstrakurikulers->count() }}
</div>
@endsection


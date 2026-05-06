@extends('layouts.app')

@section('title', 'Detail Ekstrakurikuler')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white shadow-2xl rounded-2xl overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-8 py-8 text-white">
            <h2 class="text-4xl font-bold mb-2">👁️ Detail Siswa Ekstrakurikuler</h2>
            <p class="opacity-90">{{ $ekstrakurikuler->nama_siswa }}</p>
        </div>
        
        <div class="p-8 space-y-6">
            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">📋 Informasi Siswa</h3>
                    <div class="space-y-4">
                        <div>
                            <span class="font-semibold text-gray-600">Nama:</span>
                            <span class="ml-2 text-2xl font-bold text-gray-900">{{ $ekstrakurikuler->nama_siswa }}</span>
                        </div>
                        <div>
                            <span class="font-semibold text-gray-600">Kelas:</span>
                            <span class="ml-2 px-4 py-2 bg-blue-100 text-blue-800 rounded-full font-bold text-xl">{{ $ekstrakurikuler->kelas }}</span>
                        </div>
                        <div>
                            <span class="font-semibold text-gray-600">Ekstrakurikuler:</span>
                            <span class="ml-2 px-6 py-3 bg-gradient-to-r from-yellow-400 to-orange-400 text-white rounded-xl font-bold text-lg shadow-lg">{{ $ekstrakurikuler->ekstrakurikuler }}</span>
                        </div>
                        <div>
                            <span class="font-semibold text-gray-600">Hari Latihan:</span>
                            <span class="ml-2 text-xl font-semibold text-gray-900">{{ $ekstrakurikuler->hari_latihan }}</span>
                        </div>
                    </div>
                </div>
                
                <div>
                    <h3 class="text-xl font-bold text-gray-800 mb-4">📊 Status</h3>
                    <div class="bg-gradient-to-br @if($ekstrakurikuler->status_keaktifan === 'aktif') from-green-400 to-green-600 @else from-red-400 to-red-600 @endif p-8 rounded-2xl text-white text-center shadow-2xl">
                        <div class="text-6xl mb-4">
                            @if($ekstrakurikuler->status_keaktifan === 'aktif') ✅ @else ❌ @endif
                        </div>
                        <h4 class="text-2xl font-bold mb-2">{{ $ekstrakurikuler->status_keaktifan === 'aktif' ? 'AKTIF' : 'TIDAK AKTIF' }}</h4>
                        <p class="opacity-90 text-lg">Status Keaktifan Siswa</p>
                    </div>
                </div>
            </div>

            <div class="flex gap-4 pt-6 border-t">
                <a href="{{ route('ekstrakurikulers.edit', $ekstrakurikuler) }}" 
                   class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-xl text-center shadow-lg transition-all duration-200 transform hover:-translate-y-1">
                    ✏️ Edit Data
                </a>
                <a href="{{ route('ekstrakurikulers.index') }}" 
                   class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-xl text-center shadow-lg transition-all duration-200 transform hover:-translate-y-1">
                    ← Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
</div>
@endsection


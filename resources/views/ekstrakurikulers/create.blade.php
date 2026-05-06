@extends('layouts.app')

@section('title', 'Tambah Ekstrakurikuler')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow-2xl rounded-2xl p-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-8 text-center">➕ Tambah Data Siswa Ekstrakurikuler</h2>
        
        <form action="{{ route('ekstrakurikulers.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Siswa <span class="text-red-500">*</span></label>
                <input type="text" name="nama_siswa" value="{{ old('nama_siswa') }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('nama_siswa') border-red-500 @enderror"
                       placeholder="Contoh: Ahmad Santoso" required>
                @error('nama_siswa')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Kelas <span class="text-red-500">*</span></label>
                <input type="text" name="kelas" value="{{ old('kelas') }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('kelas') border-red-500 @enderror"
                       placeholder="Contoh: 3A" required>
                @error('kelas')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Ekstrakurikuler <span class="text-red-500">*</span></label>
                <input type="text" name="ekstrakurikuler" value="{{ old('ekstrakurikuler') }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('ekstrakurikuler') border-red-500 @enderror"
                       placeholder="Contoh: Pramuka" required>
                @error('ekstrakurikuler')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Hari Latihan <span class="text-red-500">*</span></label>
                <input type="text" name="hari_latihan" value="{{ old('hari_latihan') }}" 
                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('hari_latihan') border-red-500 @enderror"
                       placeholder="Contoh: Senin & Rabu" required>
                @error('hari_latihan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status Keaktifan <span class="text-red-500">*</span></label>
                <select name="status_keaktifan" 
                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 @error('status_keaktifan') border-red-500 @enderror" required>
                    <option value="">Pilih Status</option>
                    <option value="aktif" {{ old('status_keaktifan') == 'aktif' ? 'selected' : '' }}>✅ Aktif</option>
                    <option value="tidak aktif" {{ old('status_keaktifan') == 'tidak aktif' ? 'selected' : '' }}>❌ Tidak Aktif</option>
                </select>
                @error('status_keaktifan')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4 pt-4">
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-4 px-6 rounded-xl shadow-lg transition-all duration-200 transform hover:-translate-y-1">
                    💾 Simpan Data
                </button>
                <a href="{{ route('ekstrakurikulers.index') }}" 
                   class="flex-1 bg-gray-500 hover:bg-gray-600 text-white font-bold py-4 px-6 rounded-xl text-center shadow-lg transition-all duration-200 transform hover:-translate-y-1">
                    ← Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection


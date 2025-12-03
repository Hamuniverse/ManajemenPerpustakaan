@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="max-w-3xl mx-auto fade-in">
    <!-- Header -->
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-500 rounded-2xl mb-4 shadow-lg">
            <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
        </div>
        <h1 class="text-4xl font-extrabold mb-3 text-blue-600">
            Tambah Buku Baru
        </h1>
        <p class="text-gray-600">Isi formulir di bawah untuk menambahkan buku ke dalam koleksi perpustakaan</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl shadow-xl p-8 md:p-10 hover-lift">
        <form action="{{ route('books.store') }}" method="POST" id="bookForm">
            @csrf

            <!-- Title -->
            <div class="mb-6 relative">
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">
                    Judul Buku <span class="text-red-500">*</span>
                </label>
                <div class="relative">
                    <input
                        type="text"
                        name="title"
                        id="title"
                        value="{{ old('title') }}"
                        class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 @error('title') @enderror"
                        placeholder="Contoh: Laskar Pelangi"
                        required
                    >
                    <div class="absolute right-4 top-1/2 transform -translate-y-1/2">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                        </svg>
                    </div>
                </div>
                @error('title')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Author -->
            <div class="mb-6 relative">
                <label for="author" class="block text-sm font-semibold text-gray-700 mb-2">
                    Penulis <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    name="author"
                    id="author"
                    value="{{ old('author') }}"
                    class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 @error('author') @enderror"
                    placeholder="Contoh: Andrea Hirata"
                    required
                >
                @error('author')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Publisher -->
            <div class="mb-6 relative">
                <label for="publisher" class="block text-sm font-semibold text-gray-700 mb-2">
                    Penerbit <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    name="publisher"
                    id="publisher"
                    value="{{ old('publisher') }}"
                    class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 @error('publisher') @enderror"
                    placeholder="Contoh: Gramedia Pustaka Utama"
                    required
                >
                @error('publisher')
                    <p class="mt-2 text-sm text-red-600 flex items-center">
                        <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Year & Stock (Grid) -->
            <div class="grid md:grid-cols-2 gap-6 mb-8">
                <!-- Year -->
                <div>
                    <label for="year" class="block text-sm font-semibold text-gray-700 mb-2">
                        Tahun Terbit <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        name="year"
                        id="year"
                        value="{{ old('year') }}"
                        min="1900"
                        max="{{ date('Y') + 1 }}"
                        class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 @error('year') @enderror"
                        placeholder="{{ date('Y') }}"
                        required
                    >
                    @error('year')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Stock -->
                <div>
                    <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">
                        Jumlah Stok <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        name="stock"
                        id="stock"
                        value="{{ old('stock') }}"
                        min="0"
                        class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 @error('stock') @enderror"
                        placeholder="0"
                        required
                    >
                    @error('stock')
                        <p class="mt-2 text-sm text-red-600 flex items-center">
                            <svg class="h-4 w-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>
            </div>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-6 border-t border-gray-200">
                <a href="{{ route('books.index') }}" class="w-full sm:w-auto text-gray-600 hover:text-gray-800 font-medium flex items-center justify-center space-x-2 px-6 py-3 hover:bg-gray-100 rounded-xl transition">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    <span>Kembali</span>
                </a>
                <button
                    type="submit"
                    class="w-full sm:w-auto btn-primary text-white px-8 py-3 rounded-xl font-semibold flex items-center justify-center space-x-2 shadow-lg"
                >
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <span>Simpan Buku</span>
                </button>
            </div>
        </form>
    </div>

    <!-- Info Card -->
    <div class="mt-6 bg-blue-50 border-2 border-blue-200 rounded-2xl p-6">
        <div class="flex items-start space-x-3">
            <svg class="h-6 w-6 text-blue-600 shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <div>
                <h4 class="font-semibold text-gray-900 mb-1">Tips Pengisian Data</h4>
                <ul class="text-sm text-gray-600 space-y-1">
                    <li>• Pastikan judul buku ditulis dengan lengkap dan benar</li>
                    <li>• Gunakan nama lengkap penulis (bukan nama samaran jika memungkinkan)</li>
                    <li>• Tahun terbit harus antara 1900 hingga tahun depan</li>
                    <li>• Stok minimal adalah 0 (untuk buku yang habis)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    // Add animation on input focus
    const inputs = document.querySelectorAll('input');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.classList.add('shadow-lg');
        });

        input.addEventListener('blur', function() {
            this.classList.remove('shadow-lg');
        });
    });

    // Form validation feedback
    const form = document.getElementById('bookForm');
    form.addEventListener('submit', function(e) {
        const button = this.querySelector('button[type="submit"]');
        button.innerHTML = `
            <svg class="animate-spin h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            <span>Menyimpan...</span>
        `;
        button.disabled = true;
    });
</script>
@endsection

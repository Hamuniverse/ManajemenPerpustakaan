@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="max-w-4xl mx-auto fade-in">
    <!-- Back Button -->
    <div class="mb-6">
        <a href="{{ route('books.index') }}" class="inline-flex items-center space-x-2 text-gray-600 hover:text-blue-600 transition group">
            <svg class="h-5 w-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            <span class="font-medium">Kembali ke Daftar Buku</span>
        </a>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Book Cover Mock -->
        <div class="lg:col-span-1">
            <div class="bg-blue-600 rounded-2xl shadow-xl p-8 text-white hover-lift">
                <div class="aspect-3/4 flex flex-col items-center justify-center">
                    <svg class="h-24 w-24 mb-6 opacity-90 floating" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    <h3 class="text-2xl font-bold text-center mb-2">{{ $book->title }}</h3>
                    <p class="text-blue-100 text-center">{{ $book->author }}</p>
                    <div class="mt-6 w-full">
                        <div class="bg-white bg-opacity-20 rounded-full px-4 py-2 text-center backdrop-blur-sm">
                            <p class="text-sm font-medium">Tahun {{ $book->year }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stock Status Card -->
            <div class="mt-6 bg-white rounded-2xl shadow-lg p-6 border-2 {{ $book->stock > 10 ? 'border-green-200' : ($book->stock > 5 ? 'border-yellow-200' : 'border-red-200') }}">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Status Ketersediaan</p>
                        <p class="text-2xl font-bold {{ $book->stock > 10 ? 'text-green-600' : ($book->stock > 5 ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ $book->stock > 10 ? 'Tersedia' : ($book->stock > 5 ? 'Terbatas' : ($book->stock > 0 ? 'Hampir Habis' : 'Habis')) }}
                        </p>
                    </div>
                    <div class="w-16 h-16 rounded-full {{ $book->stock > 10 ? 'bg-green-100' : ($book->stock > 5 ? 'bg-yellow-100' : 'bg-red-100') }} flex items-center justify-center">
                        <span class="text-2xl font-bold {{ $book->stock > 10 ? 'text-green-600' : ($book->stock > 5 ? 'text-yellow-600' : 'text-red-600') }}">
                            {{ $book->stock }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Book Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Header Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h1 class="text-3xl font-extrabold text-gray-900 mb-2">Detail Lengkap</h1>
                        <p class="text-gray-600">Informasi tentang buku ini</p>
                    </div>
                    <div class="flex space-x-2">
                        <a href="{{ route('books.edit', $book) }}"
                           class="p-3 bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl transition-all hover:scale-110 shadow-lg"
                           title="Edit Buku">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku \"{{ $book->title }}\"?\n\nData yang dihapus tidak dapat dikembalikan!')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="p-3 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-all hover:scale-110 shadow-lg"
                                    title="Hapus Buku">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Details Grid -->
                <div class="space-y-4">
                    <!-- Judul -->
                    <div class="flex items-start p-4 bg-blue-50 rounded-2xl border-2 border-blue-100">
                        <div class="shrink-0 w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-4">
                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-blue-600 mb-1">Judul Buku</p>
                            <p class="text-gray-900 font-semibold text-lg">{{ $book->title }}</p>
                        </div>
                    </div>

                    <!-- Penulis -->
                    <div class="flex items-start p-4 bg-indigo-50 rounded-2xl border-2 border-indigo-100">
                        <div class="shrink-0 w-10 h-10 bg-indigo-500 rounded-lg flex items-center justify-center mr-4">
                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-indigo-600 mb-1">Penulis</p>
                            <p class="text-gray-900 font-semibold text-lg">{{ $book->author }}</p>
                        </div>
                    </div>

                    <!-- Penerbit -->
                    <div class="flex items-start p-4 bg-cyan-50 rounded-2xl border-2 border-cyan-100">
                        <div class="shrink-0 w-10 h-10 bg-cyan-500 rounded-lg flex items-center justify-center mr-4">
                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-medium text-cyan-600 mb-1">Penerbit</p>
                            <p class="text-gray-900 font-semibold text-lg">{{ $book->publisher }}</p>
                        </div>
                    </div>

                    <!-- Grid untuk Tahun dan Stok -->
                    <div class="grid md:grid-cols-2 gap-4">
                        <!-- Tahun -->
                        <div class="flex items-start p-4 bg-teal-50 rounded-2xl border-2 border-teal-100">
                            <div class="shrink-0 w-10 h-10 bg-teal-500 rounded-lg flex items-center justify-center mr-4">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-teal-600 mb-1">Tahun Terbit</p>
                                <p class="text-gray-900 font-bold text-2xl">{{ $book->year }}</p>
                            </div>
                        </div>

                        <!-- Stok -->
                        <div class="flex items-start p-4 bg-purple-50 rounded-2xl border-2 border-purple-100">
                            <div class="shrink-0 w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center mr-4">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <div class="flex-1">
                                <p class="text-sm font-medium text-purple-600 mb-1">Jumlah Stok</p>
                                <p class="text-gray-900 font-bold text-2xl">{{ $book->stock }} buku</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metadata Card -->
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="h-6 w-6 mr-2 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Informasi Sistem
                </h3>
                <div class="space-y-3 text-sm">
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                        <span class="text-gray-600 font-medium">Ditambahkan pada</span>
                        <span class="text-gray-900 font-semibold">{{ $book->created_at->format('d M Y, H:i') }} WIB</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                        <span class="text-gray-600 font-medium">Terakhir diperbarui</span>
                        <span class="text-gray-900 font-semibold">{{ $book->updated_at->format('d M Y, H:i') }} WIB</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                        <span class="text-gray-600 font-medium">ID Buku</span>
                        <span class="text-gray-900 font-mono font-semibold">#{{ str_pad($book->id, 4, '0', STR_PAD_LEFT) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

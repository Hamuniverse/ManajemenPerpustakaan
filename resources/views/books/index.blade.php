@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<!-- Hero Section -->
<div class="text-center mb-12 fade-in">
    <h1 class="text-5xl font-extrabold mb-4 text-blue-600">
        Koleksi Buku
    </h1>
    <p class="text-gray-600 text-lg max-w-2xl mx-auto">
        Muhammad Ilham Fajri - 242410102046 - Praktikum Pemrograman Berbasis Web
    </p>
</div>

<div class="bg-white rounded-2xl shadow-xl p-8 slide-in">
    <!-- Header dengan Button -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Daftar Lengkap</h2>
            <p class="text-gray-500 text-sm">Total koleksi buku dalam perpustakaan</p>
        </div>
        <a href="{{ route('books.create') }}" class="btn-primary text-white px-6 py-3 rounded-xl font-semibold flex items-center space-x-2 shadow-lg">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            <span>Tambah Buku</span>
        </a>
    </div>

    <!-- Search Box -->
    <div class="mb-8">
        <div class="relative">
            <input
                type="text"
                id="searchInput"
                placeholder="Cari judul buku, penulis, atau penerbit..."
                class="w-full px-6 py-4 pl-14 bg-white border-2 border-gray-200 rounded-xl focus:ring-4 focus:ring-blue-100 focus:border-blue-500 transition-all duration-300 text-gray-700 placeholder-gray-400"
            >
            <div class="absolute left-5 top-1/2 transform -translate-y-1/2">
                <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
            </div>
        </div>
        <p class="text-xs text-gray-500 mt-2 ml-2">Tips: Ketik minimal 2 karakter untuk mulai pencarian</p>
    </div>

    <!-- Loading Indicator -->
    <div id="loadingIndicator" class="hidden text-center py-12">
        <div class="inline-block relative">
            <div class="w-16 h-16 border-4 border-blue-200 border-t-blue-600 rounded-full animate-spin"></div>
            <div class="absolute inset-0 flex items-center justify-center">
                <svg class="h-6 w-6 text-blue-600 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
            </div>
        </div>
        <p class="mt-4 text-gray-600 font-medium">Mencari buku...</p>
    </div>

    <!-- Table Container -->
    <div id="tableContainer">
        @include('books.table', ['books' => $books])
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const tableContainer = document.getElementById('tableContainer');
    const loadingIndicator = document.getElementById('loadingIndicator');
    let searchTimeout;

    // Function untuk melakukan AJAX request
    function searchBooks(query, page = 1) {
        // Tampilkan loading indicator
        loadingIndicator.classList.remove('hidden');
        tableContainer.style.opacity = '0.5';

        // Setup AJAX request
        const xhr = new XMLHttpRequest();
        const url = `{{ route('books.index') }}?search=${encodeURIComponent(query)}&page=${page}`;

        xhr.open('GET', url, true);
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.setRequestHeader('Accept', 'text/html');

        xhr.onload = function() {
            loadingIndicator.classList.add('hidden');
            tableContainer.style.opacity = '1';

            if (xhr.status === 200) {
                tableContainer.innerHTML = xhr.responseText;
                tableContainer.classList.add('fade-in');

                // Re-attach pagination click handlers
                attachPaginationHandlers();
            } else {
                console.error('Error:', xhr.status);
                tableContainer.innerHTML = '<div class="text-center py-8 text-red-500">Terjadi kesalahan saat memuat data.</div>';
            }
        };

        xhr.onerror = function() {
            loadingIndicator.classList.add('hidden');
            tableContainer.style.opacity = '1';
            console.error('Request failed');
            tableContainer.innerHTML = '<div class="text-center py-8 text-red-500">Gagal terhubung ke server.</div>';
        };

        xhr.send();
    }

    // Event listener untuk search input (live search dengan debounce)
    searchInput.addEventListener('input', function(e) {
        clearTimeout(searchTimeout);

        const query = e.target.value;

        // Hanya search jika minimal 2 karakter atau kosong (untuk reset)
        if (query.length >= 2 || query.length === 0) {
            searchTimeout = setTimeout(function() {
                searchBooks(query);
            }, 500); // Tunggu 500ms setelah user berhenti mengetik
        }
    });

    // Function untuk attach event handlers ke pagination links
    function attachPaginationHandlers() {
        const paginationLinks = document.querySelectorAll('#paginationLinks a');

        paginationLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();

                const url = new URL(this.href);
                const page = url.searchParams.get('page');
                const query = searchInput.value;

                searchBooks(query, page);

                // Smooth scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        });
    }

    // Initial attachment
    attachPaginationHandlers();

    // Add focus effect to search input
    searchInput.addEventListener('focus', function() {
        this.classList.add('ring-4', 'ring-blue-100', 'border-blue-500');
    });

    searchInput.addEventListener('blur', function() {
        this.classList.remove('ring-4', 'ring-blue-100');
    });
</script>
@endsection

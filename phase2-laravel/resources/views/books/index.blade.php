@extends('layouts.app')

@section('title', 'Books')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Books</h1>
        <p class="text-sm text-slate-500 mt-1">Browse the library catalog. Search updates live as you type.</p>
    </div>
    @auth
        @if(auth()->user()->isAdmin())
            <a href="{{ route('books.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                + Add Book
            </a>
        @endif
    @endauth
</div>

<div class="mb-6">
    <label for="book-search" class="sr-only">Search books</label>
    <input id="book-search" type="search" value="{{ request('q') }}" placeholder="Search by title, author, or ISBN..."
           class="w-full max-w-xl rounded-lg border border-slate-300 px-4 py-2.5 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
    <p id="search-status" class="text-xs text-slate-400 mt-2"></p>
</div>

<div id="books-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @forelse($books as $book)
        <x-book-card :book="$book" />
    @empty
        <p class="col-span-full text-center text-slate-500 py-12">No books found.</p>
    @endforelse
</div>

<div id="books-pagination" class="mt-8">
    {{ $books->links() }}
</div>
@endsection

@push('scripts')
<script>
(() => {
    const input = document.getElementById('book-search');
    const grid = document.getElementById('books-grid');
    const status = document.getElementById('search-status');
    const pagination = document.getElementById('books-pagination');
    const searchUrl = @json(route('books.search'));
    let timer = null;

    function cardHtml(book) {
        const initials = (book.title || '').substring(0, 2).toUpperCase();
        const badge = book.copies_available > 0
            ? '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize bg-emerald-100 text-emerald-800">available</span>'
            : '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize bg-rose-100 text-rose-800">unavailable</span>';
        const cover = book.cover_url
            ? `<img src="${book.cover_url}" alt="${book.title}" class="w-full h-full object-cover">`
            : `<div class="text-3xl font-bold text-slate-300">${initials}</div>`;

        return `
            <a href="${book.url}" class="block bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
                <div class="h-40 bg-slate-100 flex items-center justify-center overflow-hidden">${cover}</div>
                <div class="p-4">
                    <h3 class="font-semibold text-slate-900 line-clamp-1">${book.title}</h3>
                    <p class="text-sm text-slate-500 mt-1">${book.author}</p>
                    <div class="mt-3 flex items-center justify-between gap-2">
                        <span class="text-xs font-mono text-slate-400">${book.isbn}</span>
                        ${badge}
                    </div>
                </div>
            </a>`;
    }

    async function liveSearch(q) {
        status.textContent = 'Searching…';
        try {
            const res = await fetch(`${searchUrl}?q=${encodeURIComponent(q)}`, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            const json = await res.json();
            const books = json.data || [];
            if (!books.length) {
                grid.innerHTML = '<p class="col-span-full text-center text-slate-500 py-12">No books found.</p>';
            } else {
                grid.innerHTML = books.map(cardHtml).join('');
            }
            if (pagination) pagination.innerHTML = '';
            status.textContent = `${books.length} result${books.length === 1 ? '' : 's'}`;
        } catch (e) {
            status.textContent = 'Search failed. Try again.';
        }
    }

    input?.addEventListener('input', () => {
        clearTimeout(timer);
        const q = input.value.trim();
        timer = setTimeout(() => liveSearch(q), 300);
    });
})();
</script>
@endpush

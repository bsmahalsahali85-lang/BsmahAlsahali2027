@props(['book'])

<a href="{{ route('books.show', $book) }}"
   class="block bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden hover:shadow-md transition">
    <div class="h-40 bg-slate-100 flex items-center justify-center overflow-hidden">
        @if($book->cover_image)
            <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
        @else
            <div class="text-3xl font-bold text-slate-300">{{ strtoupper(substr($book->title, 0, 2)) }}</div>
        @endif
    </div>
    <div class="p-4">
        <h3 class="font-semibold text-slate-900 line-clamp-1">{{ $book->title }}</h3>
        <p class="text-sm text-slate-500 mt-1">{{ $book->author }}</p>
        <div class="mt-3 flex items-center justify-between gap-2">
            <span class="text-xs font-mono text-slate-400">{{ $book->isbn }}</span>
            <x-status-badge :status="$book->copies_available > 0 ? 'available' : 'unavailable'" />
        </div>
    </div>
</a>

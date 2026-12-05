@extends('layouts.app')

@section('title', $book->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('books.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to Books</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-slate-100 rounded-lg overflow-hidden h-72 flex items-center justify-center">
        @if($book->cover_image)
            <img src="{{ Storage::url($book->cover_image) }}" alt="{{ $book->title }}" class="w-full h-full object-cover">
        @else
            <div class="text-center text-slate-400">
                <div class="text-5xl font-bold">{{ strtoupper(substr($book->title, 0, 2)) }}</div>
                <div class="text-xs mt-2">No Cover Uploaded</div>
            </div>
        @endif
    </div>

    <div class="md:col-span-2 flex flex-col">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-slate-900">{{ $book->title }}</h1>
                <p class="text-slate-500 mt-1">by {{ $book->author }}</p>
            </div>
            <x-status-badge :status="$book->copies_available > 0 ? 'available' : 'unavailable'" />
        </div>

        <dl class="grid grid-cols-3 gap-4 my-5 py-4 border-y border-slate-100 text-sm">
            <div>
                <dt class="text-xs uppercase text-slate-400 font-semibold">ISBN</dt>
                <dd class="font-mono font-semibold mt-1">{{ $book->isbn }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-slate-400 font-semibold">Published</dt>
                <dd class="font-semibold mt-1">{{ $book->published_year }}</dd>
            </div>
            <div>
                <dt class="text-xs uppercase text-slate-400 font-semibold">Copies Available</dt>
                <dd class="font-semibold mt-1">{{ $book->copies_available }}</dd>
            </div>
        </dl>

        @if($book->description)
            <p class="text-sm text-slate-700 leading-relaxed mb-6">{{ $book->description }}</p>
        @endif

        <div class="mt-auto flex flex-wrap items-center gap-3">
            @auth
                @if($book->copies_available > 0)
                    <a href="{{ route('borrowings.create', ['book_id' => $book->id]) }}"
                       class="bg-emerald-600 hover:bg-emerald-500 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                        Borrow This Book
                    </a>
                @endif

                @if(auth()->user()->isAdmin())
                    <a href="{{ route('books.edit', $book) }}"
                       class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                        Edit Book
                    </a>
                    <form method="POST" action="{{ route('books.destroy', $book) }}" onsubmit="return confirm('Delete this book?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bg-rose-600 hover:bg-rose-500 text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                            Delete
                        </button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="text-sm text-indigo-600 font-medium hover:underline">
                    Log in to borrow this book &rarr;
                </a>
            @endauth
        </div>
    </div>
</div>

<div class="mt-8 bg-white border border-slate-200 rounded-xl shadow-sm p-6">
    <h2 class="text-lg font-bold mb-4">Borrowing Records ({{ $book->borrowings->count() }})</h2>
    @if($book->borrowings->isEmpty())
        <p class="text-sm text-slate-500">No borrowing history for this book yet.</p>
    @else
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Borrower</th>
                        <th class="px-4 py-3">Borrowed At</th>
                        <th class="px-4 py-3">Due Date</th>
                        <th class="px-4 py-3">Returned At</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($book->borrowings as $borrowing)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $borrowing->borrower_name }}</td>
                            <td class="px-4 py-3">{{ $borrowing->borrowed_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">{{ $borrowing->due_date->format('Y-m-d') }}</td>
                            <td class="px-4 py-3">{{ $borrowing->returned_at?->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-4 py-3"><x-status-badge :status="$borrowing->status" /></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection

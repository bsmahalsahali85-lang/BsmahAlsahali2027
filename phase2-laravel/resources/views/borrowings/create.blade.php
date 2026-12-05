@extends('layouts.app')

@section('title', 'Borrow a Book')

@section('content')
<div class="max-w-xl mx-auto">
    <a href="{{ route('borrowings.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to Borrowings</a>
    <h1 class="text-2xl font-bold mt-2 mb-5">Borrow a Book</h1>

    <form method="POST" action="{{ route('borrowings.store') }}"
          class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 space-y-4">
        @csrf

        <div>
            <label for="book_id" class="block text-sm font-medium text-slate-700 mb-1">Select Book *</label>
            <select id="book_id" name="book_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <option value="">-- Choose an available book --</option>
                @foreach($books as $book)
                    <option value="{{ $book->id }}" @selected(old('book_id', $selectedBookId) == $book->id)>
                        {{ $book->title }} — {{ $book->author }} ({{ $book->copies_available }} available)
                    </option>
                @endforeach
            </select>
            @error('book_id')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="borrower_name" class="block text-sm font-medium text-slate-700 mb-1">Borrower Name *</label>
            <input id="borrower_name" type="text" name="borrower_name" value="{{ old('borrower_name', auth()->user()->name) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('borrower_name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="due_date" class="block text-sm font-medium text-slate-700 mb-1">Due Date *</label>
            <input id="due_date" type="date" name="due_date" value="{{ old('due_date', now()->addDays(14)->toDateString()) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('due_date')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-2 rounded-lg text-sm font-semibold">
                Confirm Borrowing
            </button>
            <a href="{{ route('borrowings.index') }}" class="border border-slate-300 px-4 py-2 rounded-lg text-sm text-slate-700">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

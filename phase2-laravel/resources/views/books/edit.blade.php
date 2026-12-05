@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('books.show', $book) }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to Book</a>
    <h1 class="text-2xl font-bold mt-2 mb-5">Edit Book</h1>

    <form method="POST" action="{{ route('books.update', $book) }}" enctype="multipart/form-data"
          class="bg-white border border-slate-200 rounded-xl shadow-sm p-6 space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm font-medium text-slate-700 mb-1">Title *</label>
            <input id="title" type="text" name="title" value="{{ old('title', $book->title) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('title')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="author" class="block text-sm font-medium text-slate-700 mb-1">Author *</label>
            <input id="author" type="text" name="author" value="{{ old('author', $book->author) }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('author')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="isbn" class="block text-sm font-medium text-slate-700 mb-1">ISBN *</label>
                <input id="isbn" type="text" name="isbn" value="{{ old('isbn', $book->isbn) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('isbn')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="published_year" class="block text-sm font-medium text-slate-700 mb-1">Published Year *</label>
                <input id="published_year" type="number" name="published_year" value="{{ old('published_year', $book->published_year) }}" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('published_year')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="copies_available" class="block text-sm font-medium text-slate-700 mb-1">Copies *</label>
                <input id="copies_available" type="number" name="copies_available" value="{{ old('copies_available', $book->copies_available) }}" min="0" required
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('copies_available')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="cover_image" class="block text-sm font-medium text-slate-700 mb-1">Replace Cover Image</label>
            <input id="cover_image" type="file" name="cover_image" accept="image/*"
                   class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
            @error('cover_image')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-slate-700 mb-1">Description</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('description', $book->description) }}</textarea>
            @error('description')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-500 text-white px-5 py-2 rounded-lg text-sm font-semibold">
                Update Book
            </button>
            <a href="{{ route('books.show', $book) }}" class="border border-slate-300 px-4 py-2 rounded-lg text-sm text-slate-700">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Borrowings')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Borrowings</h1>
        <p class="text-sm text-slate-500 mt-1">
            {{ auth()->user()->isAdmin() ? 'All library borrowing records.' : 'Your borrowed books.' }}
        </p>
    </div>
    <a href="{{ route('borrowings.create') }}" class="bg-indigo-600 hover:bg-indigo-500 text-white px-4 py-2 rounded-lg text-sm font-semibold">
        + Borrow a Book
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500">
            <tr>
                <th class="px-4 py-3">Book</th>
                <th class="px-4 py-3">Borrower</th>
                <th class="px-4 py-3">Borrowed</th>
                <th class="px-4 py-3">Due Date</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($borrowings as $borrowing)
                <tr>
                    <td class="px-4 py-3 font-medium">
                        <a href="{{ route('books.show', $borrowing->book) }}" class="text-indigo-600 hover:underline">
                            {{ $borrowing->book->title }}
                        </a>
                    </td>
                    <td class="px-4 py-3">{{ $borrowing->borrower_name }}</td>
                    <td class="px-4 py-3">{{ $borrowing->borrowed_at->format('Y-m-d') }}</td>
                    <td class="px-4 py-3">{{ $borrowing->due_date->format('Y-m-d') }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$borrowing->status" /></td>
                    <td class="px-4 py-3 flex items-center gap-2">
                        @if($borrowing->status === 'borrowed')
                            <form method="POST" action="{{ route('borrowings.update', $borrowing) }}">
                                @csrf
                                @method('PUT')
                                <input type="hidden" name="status" value="returned">
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white px-3 py-1 rounded text-xs font-semibold">
                                    Mark Returned
                                </button>
                            </form>
                        @endif
                        @if(auth()->user()->isAdmin())
                            <form method="POST" action="{{ route('borrowings.destroy', $borrowing) }}" onsubmit="return confirm('Delete this record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline text-xs font-semibold">Delete</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">No borrowing records yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $borrowings->links() }}
</div>
@endsection

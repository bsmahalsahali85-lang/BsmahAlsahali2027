@extends('layouts.app')

@section('title', 'Borrowing Details')

@section('content')
<div class="max-w-xl mx-auto bg-white border border-slate-200 rounded-xl shadow-sm p-6">
    <a href="{{ route('borrowings.index') }}" class="text-sm text-indigo-600 hover:underline">&larr; Back to Borrowings</a>
    <h1 class="text-xl font-bold mt-2 mb-4">Borrowing #{{ $borrowing->id }}</h1>

    <dl class="space-y-2 text-sm">
        <div><dt class="text-slate-500">Book:</dt><dd class="font-semibold">{{ $borrowing->book->title }}</dd></div>
        <div><dt class="text-slate-500">Borrower:</dt><dd class="font-semibold">{{ $borrowing->borrower_name }}</dd></div>
        <div><dt class="text-slate-500">Borrowed At:</dt><dd>{{ $borrowing->borrowed_at->format('Y-m-d') }}</dd></div>
        <div><dt class="text-slate-500">Due Date:</dt><dd>{{ $borrowing->due_date->format('Y-m-d') }}</dd></div>
        <div><dt class="text-slate-500">Status:</dt><dd><x-status-badge :status="$borrowing->status" /></dd></div>
    </dl>
</div>
@endsection

<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBorrowingRequest;
use App\Http\Requests\UpdateBorrowingRequest;
use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $query = Borrowing::with('book')->latest();

        if (! $user->isAdmin()) {
            $query->where('user_id', $user->id);
        }

        $borrowings = $query->paginate(15);

        return view('borrowings.index', compact('borrowings'));
    }

    public function create(Request $request): View
    {
        $books = Book::where('copies_available', '>', 0)->orderBy('title')->get();
        $selectedBookId = $request->integer('book_id') ?: null;

        return view('borrowings.create', compact('books', 'selectedBookId'));
    }

    public function store(StoreBorrowingRequest $request): RedirectResponse
    {
        $borrowing = DB::transaction(function () use ($request) {
            $book = Book::whereKey($request->validated('book_id'))
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->copies_available < 1) {
                abort(422, 'No copies available.');
            }

            $book->decrement('copies_available');

            return Borrowing::create([
                'book_id' => $book->id,
                'user_id' => $request->user()->id,
                'borrower_name' => $request->validated('borrower_name'),
                'borrowed_at' => now(),
                'due_date' => $request->validated('due_date'),
                'status' => 'borrowed',
            ]);
        });

        return redirect()->route('borrowings.show', $borrowing)
            ->with('success', 'Book borrowed successfully.');
    }

    public function show(Borrowing $borrowing): View
    {
        $this->authorizeAccess($borrowing);
        $borrowing->load('book');

        return view('borrowings.show', compact('borrowing'));
    }

    public function update(UpdateBorrowingRequest $request, Borrowing $borrowing): RedirectResponse
    {
        if ($request->validated('status') === 'returned' && $borrowing->status !== 'returned') {
            DB::transaction(function () use ($borrowing) {
                $borrowing->update([
                    'status' => 'returned',
                    'returned_at' => now(),
                ]);
                $borrowing->book()->increment('copies_available');
            });
        }

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing updated successfully.');
    }

    public function destroy(Borrowing $borrowing): RedirectResponse
    {
        abort_unless(auth()->user()->isAdmin(), 403);

        DB::transaction(function () use ($borrowing) {
            if ($borrowing->status === 'borrowed') {
                $borrowing->book()->increment('copies_available');
            }
            $borrowing->delete();
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Borrowing deleted successfully.');
    }

    private function authorizeAccess(Borrowing $borrowing): void
    {
        $user = auth()->user();
        abort_unless($user->isAdmin() || $borrowing->user_id === $user->id, 403);
    }
}

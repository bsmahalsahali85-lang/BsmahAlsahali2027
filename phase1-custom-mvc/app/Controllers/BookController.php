<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Book;
use App\Models\Borrowing;

class BookController extends Controller
{
    private Book $bookModel;
    private Borrowing $borrowingModel;

    public function __construct()
    {
        $this->bookModel = new Book();
        $this->borrowingModel = new Borrowing();
    }

    public function index(): void
    {
        $query = trim((string) ($_GET['q'] ?? ''));
        $books = $query !== ''
            ? $this->bookModel->search($query)
            : $this->bookModel->all('id DESC');

        $this->render('books/index', [
            'pageTitle' => 'Library Catalog',
            'books'     => $books,
            'query'     => $query,
        ]);
    }

    public function show(string $id): void
    {
        $book = $this->bookModel->find((int) $id);
        if (!$book) {
            http_response_code(404);
            exit('Book not found.');
        }

        $borrowings = $this->borrowingModel->forBook((int) $id);

        $this->render('books/show', [
            'pageTitle'  => $book['title'],
            'book'       => $book,
            'borrowings' => $borrowings,
        ]);
    }

    public function create(): void
    {
        $this->requireAuth();

        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);

        $this->render('books/create', [
            'pageTitle' => 'Add New Book',
            'errors'    => $errors,
        ]);
        clear_old();
    }

    public function store(): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $data = $this->extractInput();
        $errors = $this->validate($data);

        if (!empty($errors)) {
            $_SESSION['_errors'] = $errors;
            set_old($data);
            $this->redirect('/books/create');
        }

        $this->bookModel->create($data);
        clear_old();
        flash('success', 'Book added successfully.');
        $this->redirect('/books');
    }

    public function edit(string $id): void
    {
        $this->requireAuth();

        $book = $this->bookModel->find((int) $id);
        if (!$book) {
            http_response_code(404);
            exit('Book not found.');
        }

        $errors = $_SESSION['_errors'] ?? [];
        unset($_SESSION['_errors']);

        $this->render('books/edit', [
            'pageTitle' => 'Edit Book',
            'book'      => $book,
            'errors'    => $errors,
        ]);
        clear_old();
    }

    public function update(string $id): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $bookId = (int) $id;
        $book = $this->bookModel->find($bookId);
        if (!$book) {
            http_response_code(404);
            exit('Book not found.');
        }

        $data = $this->extractInput();
        $errors = $this->validate($data, $bookId);

        if (!empty($errors)) {
            $_SESSION['_errors'] = $errors;
            set_old($data);
            $this->redirect('/books/' . $bookId . '/edit');
        }

        $this->bookModel->update($bookId, $data);
        clear_old();
        flash('success', 'Book updated successfully.');
        $this->redirect('/books');
    }

    public function delete(string $id): void
    {
        $this->requireAuth();
        $this->verifyCsrf();

        $this->bookModel->delete((int) $id);
        flash('success', 'Book deleted successfully.');
        $this->redirect('/books');
    }

    private function extractInput(): array
    {
        return [
            'title'            => trim((string) ($_POST['title'] ?? '')),
            'author'           => trim((string) ($_POST['author'] ?? '')),
            'isbn'             => trim((string) ($_POST['isbn'] ?? '')),
            'published_year'   => trim((string) ($_POST['published_year'] ?? '')),
            'copies_available' => trim((string) ($_POST['copies_available'] ?? '')),
            'description'      => trim((string) ($_POST['description'] ?? '')),
        ];
    }

    private function validate(array $data, ?int $excludeId = null): array
    {
        $errors = [];
        $currentYear = (int) date('Y');

        if ($data['title'] === '' || mb_strlen($data['title']) > 200) {
            $errors['title'] = 'Title is required and must be under 200 characters.';
        }

        if ($data['author'] === '' || mb_strlen($data['author']) > 150) {
            $errors['author'] = 'Author is required and must be under 150 characters.';
        }

        if ($data['isbn'] === '' || mb_strlen($data['isbn']) > 30) {
            $errors['isbn'] = 'ISBN is required and must be under 30 characters.';
        } elseif ($this->bookModel->isbnExists($data['isbn'], $excludeId)) {
            $errors['isbn'] = 'This ISBN already exists in the catalog.';
        }

        $year = filter_var($data['published_year'], FILTER_VALIDATE_INT);
        if ($year === false || $year < 1450 || $year > $currentYear + 1) {
            $errors['published_year'] = "Published year must be a valid year between 1450 and " . ($currentYear + 1) . ".";
        }

        $copies = filter_var($data['copies_available'], FILTER_VALIDATE_INT);
        if ($copies === false || $copies < 0 || $copies > 1000) {
            $errors['copies_available'] = 'Copies available must be a number between 0 and 1000.';
        }

        return $errors;
    }
}

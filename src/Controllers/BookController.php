<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Response;

class BookController
{
    public function index(): void
    {
        $books = $this->getBooks();

        Response::view('books/index', [
            'title' => 'Book List',
            'books' => $books,
            'created' => ($_GET['created'] ?? '') === '1'
        ]);
    }

    public function create(): void
    {
        Response::view('books/create', [
            'title' => 'Create Book',
            'error' => null
        ]);
    }

    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $author = trim($_POST['author'] ?? '');
        $genre = trim($_POST['genre'] ?? '');
        $availableQuantity = (int) ($_POST['availableQuantity'] ?? 0);

        if ($name === '' || $author === '' || $genre === '' || $availableQuantity < 0) {
            Response::view('books/create', [
                'title' => 'Create Book',
                'error' => 'Please enter book name, author, genre and available quantity correctly.'
            ], 422);
        }

        Response::redirect('/books?created=1');
    }

    private function getBooks(): array
    {
        return require dirname(__DIR__) . '/Data/books.php';
    }

    public function apiIndex(): void
    {
        Response::json(200, [
            'status' => 'ok',
            'message' => 'List of books',
            'data' => $this->getBooks()
        ]);
    }
}

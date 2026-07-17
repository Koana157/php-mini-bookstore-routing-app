<?php
$title = $title ?? 'Books';
$books = $books ?? [];
$created = $created ?? false;

function stockStatus(int $availableQuantity): string
{
    if ($availableQuantity <= 0) {
        return 'Out of stock';
    }

    if ($availableQuantity <= 5) {
        return 'Low stock';
    }

    return 'Available';
}

function stockClass(int $availableQuantity): string
{
    if ($availableQuantity <= 0) {
        return 'danger';
    }

    if ($availableQuantity <= 5) {
        return 'warning';
    }

    return 'success';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <header class="topbar">
        <strong>PHP Mini Bookstore Routing App</strong>
        <nav>
            <a href="/">Home</a>
            <a href="/about">About</a>
            <a href="/books">Books</a>
            <a href="/books/create">Create Book</a>
            <a href="/health">Health</a>
            <a href="/login">Login</a>
            <a href="/logout">Logout</a>
        </nav>
    </header>

    <main class="container">
        <?php if ($created): ?>
            <div class="alert success">
                Book form submitted successfully. Redirect response worked.
            </div>
        <?php endif; ?>

        <div class="page-header">
            <div>
                <h1>Book List</h1>
                <p>This page is handled by BookController@index.</p>
            </div>

            <a class="button" href="/books/create">Create Book</a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Name</th>
                    <th>Author</th>
                    <th>Genre</th>
                    <th>Available Quantity</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($books as $book): ?>
                    <tr>
                        <td><?= htmlspecialchars($book['sku']) ?></td>
                        <td><?= htmlspecialchars($book['name']) ?></td>
                        <td><?= htmlspecialchars($book['author']) ?></td>
                        <td><?= htmlspecialchars($book['genre'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars((string) $book['availableQuantity']) ?></td>
                        <td>
                            <span class="badge <?= stockClass((int) $book['availableQuantity']) ?>">
                                <?= stockStatus((int) $book['availableQuantity']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
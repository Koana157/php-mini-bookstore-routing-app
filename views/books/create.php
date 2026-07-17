<?php
$title = $title ?? 'Create Book';
$error = $error ?? null;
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
        <h1>Create Book</h1>
        <p>This form submits to <code>POST /books</code>.</p>

        <?php if ($error): ?>
            <div class="alert danger">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <form class="form-card" method="POST" action="/books">
            <div class="form-group">
                <label>Book name</label>
                <input type="text" name="name" placeholder="Harry Potter and the Sorcerer's Stone">
            </div>

            <div class="form-group">
                <label>Author</label>
                <input type="text" name="author" placeholder="J.K. Rowling">
            </div>

            <div class="form-group">
                <label>Genre</label>
                <input type="text" name="genre" placeholder="Fantasy">
            </div>

            <div class="form-group">
                <label>Available Quantity</label>
                <input type="number" name="availableQuantity" placeholder="10">
            </div>

            <button class="button" type="submit">Save Book</button>
            <a class="button secondary" href="/books">Back to Books</a>
        </form>
    </main>
</body>
</html>
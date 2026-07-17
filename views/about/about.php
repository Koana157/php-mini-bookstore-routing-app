<?php
$title = $title ?? 'About Us';
$message = $message ?? 'Welcome to the app.';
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
        <section class="hero">
            <h1><?= htmlspecialchars($title) ?></h1>
            <p><?= htmlspecialchars($message) ?></p>
        </section>
    </main>
</body>
</html>
<?php
// Use JSON file for storage instead of MySQL
$file = "books.json";

// Load existing books or initialize empty array
$books = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

// Add new book
if (isset($_POST['add'])) {
    $title  = trim($_POST['title']);
    $author = trim($_POST['author']);
    $year   = trim($_POST['year']);
    $isbn   = trim($_POST['isbn']);

    if ($title && $author && $year && $isbn) {
        $books[] = [
            "id"     => uniqid(),
            "title"  => $title,
            "author" => $author,
            "year"   => $year,
            "isbn"   => $isbn
        ];
        file_put_contents($file, json_encode($books, JSON_PRETTY_PRINT));
        header("Location: index.php");
        exit;
    }
}

// Delete a book
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $books = array_filter($books, fn($b) => $b['id'] !== $id);
    file_put_contents($file, json_encode(array_values($books), JSON_PRETTY_PRINT));
    header("Location: index.php");
    exit;
}

// Search books
$search = $_GET['search'] ?? "";
$results = $search
    ? array_filter($books, fn($b) =>
        stripos($b['title'], $search) !== false ||
        stripos($b['author'], $search) !== false ||
        stripos($b['isbn'], $search) !== false)
    : $books;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Library System (PHP Only)</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 30px; background: #f9f9f9; }
        h1 { color: #333; }
        form { margin-bottom: 20px; }
        input, button { padding: 8px; margin: 4px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; }
        th { background: #eee; }
        a.delete { color: red; text-decoration: none; }
    </style>
</head>
<body>
    <h1>📚 Library Management System</h1>

    <h2>Add Book</h2>
    <form method="post">
        <input type="text" name="title" placeholder="Title" required>
        <input type="text" name="author" placeholder="Author" required>
        <input type="number" name="year" placeholder="Year" required>
        <input type="text" name="isbn" placeholder="ISBN" required>
        <button type="submit" name="add">Add</button>
    </form>

    <h2>Search</h2>
    <form method="get">
        <input type="text" name="search" placeholder="Search title/author/ISBN" value="<?= htmlspecialchars($search) ?>">
        <button type="submit">Search</button>
        <a href="index.php">Reset</a>
    </form>

    <h2>Catalog</h2>
    <table>
        <tr>
            <th>Title</th><th>Author</th><th>Year</th><th>ISBN</th><th>Action</th>
        </tr>
        <?php if ($results): ?>
            <?php foreach ($results as $b): ?>
            <tr>
                <td><?= htmlspecialchars($b['title']) ?></td>
                <td><?= htmlspecialchars($b['author']) ?></td>
                <td><?= htmlspecialchars($b['year']) ?></td>
                <td><?= htmlspecialchars($b['isbn']) ?></td>
                <td><a class="delete" href="?delete=<?= $b['id'] ?>" onclick="return confirm('Delete this book?')">Delete</a></td>
            </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5">No books found.</td></tr>
        <?php endif; ?>
    </table>
</body>
</html>

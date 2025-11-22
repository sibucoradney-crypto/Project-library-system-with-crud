<?php
include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $publisher = trim($_POST['publisher']);
    $year = $_POST['year'];
    $quantity = $_POST['quantity'];

    if (!$title || !$author) {
        $error = "Title and Author are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO books (title, author, publisher, year_published, quantity) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssii", $title, $author, $publisher, $year, $quantity);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Add New Book</h2>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-4 rounded shadow-sm">
        <div class="mb-3">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Author <span class="text-danger">*</span></label>
            <input type="text" name="author" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Publisher</label>
            <input type="text" name="publisher" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Year Published</label>
            <input type="number" name="year" min="1900" max="2100" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" min="1" value="1" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Add Book</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>

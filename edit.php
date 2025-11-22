
<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>



<?php
include 'db.php';

$id = $_GET['id'];
$book = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();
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
        $stmt = $conn->prepare("UPDATE books SET title=?, author=?, publisher=?, year_published=?, quantity=? WHERE id=?");
        $stmt->bind_param("sssiii", $title, $author, $publisher, $year, $quantity, $id);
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
    <title>Edit Book</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4 text-center">Edit Book</h2>

    <?php if($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-4 rounded shadow-sm">
        <div class="mb-3">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" value="<?= $book['title'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Author <span class="text-danger">*</span></label>
            <input type="text" name="author" class="form-control" value="<?= $book['author'] ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Publisher</label>
            <input type="text" name="publisher" class="form-control" value="<?= $book['publisher'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Year Published</label>
            <input type="number" name="year" min="1900" max="2100" class="form-control" value="<?= $book['year_published'] ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="number" name="quantity" min="1" class="form-control" value="<?= $book['quantity'] ?>">
        </div>

        <button type="submit" class="btn btn-primary">Update Book</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

</body>
</html>

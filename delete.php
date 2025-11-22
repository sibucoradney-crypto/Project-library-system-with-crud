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

$conn->query("DELETE FROM books WHERE id=$id");
header("Location: index.php");
?>

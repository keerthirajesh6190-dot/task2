<?php
include 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO posts (title, content, user_id) VALUES ('$title', '$content', '$user_id')";
    mysqli_query($conn, $sql);
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Add Post</title>
</head>
<body>
    <div class="container">
        <h1>Create Post</h1>
        <form method="POST">
            <input type="text" name="title" placeholder="Enter title" required>
            <textarea name="content" placeholder="Enter content" required></textarea>
            <button type="submit">Add Post</button>
        </form>
    </div>
</body>
</html>

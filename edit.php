<?php
include 'db.php';
session_start();

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM posts WHERE id=$id");
$post = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $content = $_POST['content'];

    mysqli_query($conn, "UPDATE posts SET title='$title', content='$content' WHERE id=$id");
    header("Location: index.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Edit Post</title>
</head>
<body>
    <div class="container">
        <h1>Edit Post</h1>
        <form method="POST">
            <input type="text" name="title" value="<?= $post['title'] ?>" required>
            <textarea name="content" required><?= $post['content'] ?></textarea>
            <button type="submit">Update Post</button>
        </form>
    </div>
</body>
</html>

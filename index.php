<?php
include 'db.php';
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>My Blog</title>
</head>
<body>
    <div class="navbar">
        <div><a href="index.php">My Blog</a></div>
        <div>
            <?php if(isset($_SESSION['user_id'])): ?>
                <a href="create.php">New Post</a>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="container">
        <h1>Recent Posts</h1>
        <?php
        $sql = "SELECT posts.*, users.username FROM posts JOIN users ON posts.user_id = users.id ORDER BY created_at DESC";
        $result = mysqli_query($conn, $sql);

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<div class='post'>";
            echo "<h2>{$row['title']}</h2>";
            echo "<p>{$row['content']}</p>";
            echo "<small>By {$row['username']} on {$row['created_at']}</small><br>";
            if(isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']){
                echo "<a href='edit.php?id={$row['id']}'>Edit</a> ";
                echo "<a href='delete.php?id={$row['id']}'>Delete</a>";
            }
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>

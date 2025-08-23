<?php
session_start();
include 'db.php';
?>
<form method="get" action="index.php" style="margin-bottom:15px;">
    <input type="text" name="search" placeholder="Search posts..." 
           value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
    <button type="submit">Search</button>
</form>

// Search query
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

// Pagination setup
$limit = 5; // posts per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

// Count total posts for pagination
$count_sql = "SELECT COUNT(*) AS total FROM posts WHERE title LIKE '%$search%' OR content LIKE '%$search%'";
$count_result = mysqli_query($conn, $count_sql);
$total_posts = mysqli_fetch_assoc($count_result)['total'];
$total_pages = ceil($total_posts / $limit);

// Fetch posts with search + pagination
$sql = "SELECT posts.*, users.username 
        FROM posts 
        JOIN users ON posts.user_id = users.id
        WHERE posts.title LIKE '%$search%' OR posts.content LIKE '%$search%'
        ORDER BY posts.created_at DESC
        LIMIT $start, $limit";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Blog Home</title>

    <link rel="stylesheet" href="style.css">
        <title>My Blog</title>

</head>
<body>
<h1>Welcome to Blog</h1>

<!-- Search Form -->
<form method="GET" action="index.php">
    <input type="text" name="search" placeholder="Search posts..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<?php if (isset($_SESSION['user_id'])): ?>
    <p><a href="add_post.php">Add Post</a> | <a href="logout.php">Logout</a></p>
<?php else: ?>
    <p><a href="login.php">Login</a> | <a href="register.php">Register</a></p>
<?php endif; ?>

<!-- Posts -->
<?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="post">
        <h2><?php echo htmlspecialchars($row['title']); ?></h2>
        <p><?php echo nl2br(htmlspecialchars(substr($row['content'], 0, 150))) . '...'; ?></p>
        <small>By <?php echo $row['username']; ?> on <?php echo $row['created_at']; ?></small><br>
        <a href="view_post.php?id=<?php echo $row['id']; ?>">Read More</a>
        <?php if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $row['user_id']): ?>
            | <a href="edit_post.php?id=<?php echo $row['id']; ?>">Edit</a>
            | <a href="delete_post.php?id=<?php echo $row['id']; ?>">Delete</a>
        <?php endif; ?>
    </div>
    <hr>
<?php endwhile; ?>

<!-- Pagination -->
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?php echo $page - 1; ?>&search=<?php echo urlencode($search); ?>">Prev</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>" 
           <?php if ($i == $page) echo 'style="font-weight:bold;"'; ?>>
           <?php echo $i; ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $total_pages): ?>
        <a href="?page=<?php echo $page + 1; ?>&search=<?php echo urlencode($search); ?>">Next</a>
    <?php endif; ?>
</div>

</body>
</html>

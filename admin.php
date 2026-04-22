<?php
session_start();
require_once 'db.php';

// Gatekeeper: Check if admin is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$message = '';

// Handle Add Resource
if (isset($_POST['add_resource'])) {
    $title = $_POST['title'];
    $author = $_POST['author'];
    $category = $_POST['category'];
    $price = $_POST['price'];

    $sql = "INSERT INTO resources (title, author, category, price) VALUES (?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$title, $author, $category, $price])) {
        $message = "Resource added successfully!";
    }
}

// Handle Delete Resource
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM resources WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute([$id])) {
        $message = "Resource deleted successfully!";
    }
}

// Fetch all resources
$stmt = $pdo->query("SELECT * FROM resources ORDER BY created_at DESC");
$resources = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Edu-Stream</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Edu-Stream Admin</h1>
    </header>
    <?php include 'nav.php'; ?>
    <main>
        <div class="container">
            <h2>Manage Inventory</h2>
            
            <?php if ($message): ?>
                <div class="alert alert-success"><?php echo $message; ?></div>
            <?php endif; ?>

            <form id="resourceForm" method="POST" action="admin.php">
                <div class="form-group">
                    <label for="title">Resource Title</label>
                    <input type="text" id="title" name="title" placeholder="e.g. Data Structures" required>
                </div>
                <div class="form-group">
                    <label for="author">Author</label>
                    <input type="text" id="author" name="author" placeholder="e.g. Mark Allen Weiss" required>
                </div>
                <div class="form-group">
                    <label for="category">Category</label>
                    <select id="category" name="category">
                        <option value="Book">Book</option>
                        <option value="Notes">Notes</option>
                        <option value="Lab Manual">Lab Manual</option>
                        <option value="Research Paper">Research Paper</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="price">Price (₹)</label>
                    <input type="number" step="0.01" id="price" name="price" placeholder="0.00" required>
                </div>
                <button type="submit" name="add_resource" class="btn btn-primary">Add to Catalog</button>
            </form>

            <h2 style="margin-top: 2rem;">Current Inventory</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resources as $res): ?>
                        <tr>
                            <td><?php echo $res['id']; ?></td>
                            <td><?php echo htmlspecialchars($res['title']); ?></td>
                            <td><?php echo htmlspecialchars($res['author']); ?></td>
                            <td><?php echo $res['category']; ?></td>
                            <td>₹<?php echo number_format($res['price'], 2); ?></td>
                            <td>
                                <a href="admin.php?delete=<?php echo $res['id']; ?>" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
    <footer>
    </footer>
    <script src="script.js"></script>
</body>
</html>

<nav>
    <a href="index.php">Home</a>
    <a href="departments.php">Departments</a>

    <?php if (isset($_SESSION['role'])): ?>
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <a href="admin.php">Admin Panel</a>
        <?php endif; ?>
        <a href="logout.php" style="color: #ffcccc;">Logout (<?php echo htmlspecialchars($_SESSION['username']); ?>)</a>
    <?php else: ?>
        <a href="login.php">Admin Login</a>
    <?php endif; ?>
</nav>
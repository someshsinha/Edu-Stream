<?php
session_start();
require_once 'db.php';

// Fetch all resources
$stmt = $pdo->query("SELECT * FROM resources ORDER BY created_at DESC");
$resources = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edu-Stream: Academic Catalog</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Edu-Stream: Academic Catalog</h1>
    </header>
    <?php include 'nav.php'; ?>
    <main>
        <h2>Available Resources</h2>
        <div class="catalog-grid">
            <?php if (empty($resources)): ?>
                <p>No resources available at the moment.</p>
            <?php else: ?>
                <?php foreach ($resources as $res): ?>
                    <div class="resource-card" onclick="showModal('<?php echo addslashes($res['title']); ?>', '<?php echo addslashes($res['author']); ?>', '<?php echo addslashes($res['category']); ?>', '<?php echo number_format($res['price'], 2); ?>')">
                        <span style="font-size: 0.8rem; color: #777;"><?php echo $res['category']; ?></span>
                        <h3 style="margin: 0.5rem 0;"><?php echo htmlspecialchars($res['title']); ?></h3>
                        <p><strong>Author:</strong> <?php echo htmlspecialchars($res['author']); ?></p>
                        <p style="color: var(--secondary-color); font-weight: bold; margin-top: 1rem; font-size: 1.2rem;">
                            ₹<?php echo number_format($res['price'], 2); ?>
                        </p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </main>

    <!-- Resource Detail Modal -->
    <div id="resourceModal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="closeModal()">&times;</span>
            <h2 id="modalTitle">Resource Details</h2>
            <div class="modal-details">
                <p><strong>Author:</strong> <span id="modalAuthor"></span></p>
                <p><strong>Category:</strong> <span id="modalCategory"></span></p>
                <p><strong>Price:</strong> ₹<span id="modalPrice"></span></p>
                <hr style="margin: 1.5rem 0; opacity: 0.2;">
                <button class="btn btn-primary" onclick="alert('Downloading...')">Download Resource</button>
                <button class="btn" style="background: #eee;" onclick="closeModal()">Close</button>
            </div>
        </div>
    </div>

    <footer>
    </footer>
    <script src="script.js"></script>
</body>
</html>

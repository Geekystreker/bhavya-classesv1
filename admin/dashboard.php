<?php
require_once __DIR__ . '/../includes/admin_auth.php';
admin_require_login();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home | Bhavya Classes</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <main class="section">
        <div class="container">
            <div class="admin-header">
                <h1 class="section-title">Admin Home</h1>
                <div class="hero-buttons">
                    <a class="btn btn-outline" href="../index.php">View Website</a>
                    <a class="btn btn-accent" href="logout.php">Logout</a>
                </div>
            </div>

            <div class="admin-list">
                <article class="card">
                    <h3>Free Courses</h3>
                    <p>Add, search, and remove free course listings.</p>
                    <a class="btn btn-primary" href="free-courses.php">Open</a>
                </article>
                <article class="card">
                    <h3>Paid Courses</h3>
                    <p>Manage premium batches with pricing and enquiry links.</p>
                    <a class="btn btn-primary" href="paid-courses.php">Open</a>
                </article>
                <article class="card">
                    <h3>Notes</h3>
                    <p>Upload and organize notes links class-wise.</p>
                    <a class="btn btn-primary" href="notes.php">Open</a>
                </article>
                <article class="card">
                    <h3>YouTube Videos</h3>
                    <p>Add and maintain video entries.</p>
                    <a class="btn btn-primary" href="videos.php">Open</a>
                </article>
            </div>
        </div>
    </main>
</body>
</html>

<header class="site-header">
    <div class="container nav-wrap">
        <a class="logo" href="index.php" aria-label="Bhavya Classes Home">
            <span class="logo-mark">
                <img src="images/channels4_profile.jpg" alt="Bhavya Classes Logo">
            </span>
            <span class="logo-text">Bhavya Classes</span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="navbar" id="navbar">
            <a href="index.php" class="<?php echo ($currentPage === 'index.php') ? 'active' : ''; ?>">Home</a>
            <a href="about.php" class="<?php echo ($currentPage === 'about.php') ? 'active' : ''; ?>">About</a>
            <a href="free-courses.php" class="<?php echo ($currentPage === 'free-courses.php' || $currentPage === 'courses.php') ? 'active' : ''; ?>">Free</a>
            <a href="paid-courses.php" class="<?php echo ($currentPage === 'paid-courses.php') ? 'active' : ''; ?>">Paid</a>
            <a href="notes.php" class="<?php echo ($currentPage === 'notes.php') ? 'active' : ''; ?>">Notes</a>
            <a href="videos.php" class="<?php echo ($currentPage === 'videos.php') ? 'active' : ''; ?>">Videos</a>
            <a href="contact.php" class="<?php echo ($currentPage === 'contact.php') ? 'active' : ''; ?>">Contact</a>
            <a href="tel:+919999999999" class="nav-cta">Call Now</a>
        </nav>
    </div>
</header>

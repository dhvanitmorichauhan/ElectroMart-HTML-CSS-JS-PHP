<?php session_start(); ?>

<ul class="navbar-nav">
    <?php if (isset($_SESSION['user_id'])): ?>
        <li class="nav-item">
            <span class="nav-link">Hi, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
        </li>
    <?php else: ?>
        <li class="nav-item">
            <a class="nav-link" href="login.php">Login</a>
        </li>
    <?php endif; ?>
</ul>
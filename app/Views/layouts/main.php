<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <?php if (isset($extraCss)): ?>
        <?= $extraCss ?>
    <?php endif; ?>
    <!-- Feather Icons -->
    <script src="https://unpkg.com/feather-icons"></script>
    <!-- Theme Switcher -->
    <script>
        (function() {
            const theme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', theme);
        })();
    </script>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <a href="<?= url() ?>" class="logo">
                    <span class="logo-icon"><i data-feather="shopping-cart"></i></span>
                    <span class="logo-text"><?= e(APP_NAME) ?></span>
                </a>

                <nav class="nav">
                    <a href="<?= url() ?>" class="nav-link">Home</a>
                    <a href="<?= url('products') ?>" class="nav-link">Products</a>
                </nav>

                <div class="header-actions">
                    <button id="themeToggle" class="theme-btn" title="Toggle Dark Mode">
                        <i data-feather="moon" class="sun-icon"></i>
                        <i data-feather="sun" class="moon-icon"></i>
                    </button>

                    <a href="<?= url('cart') ?>" class="cart-btn">
                        <span class="cart-icon"><i data-feather="shopping-bag"></i></span>
                        <span class="cart-count" id="cartCount">0</span>
                    </a>

                    <?php if (\App\Helpers\Auth::check()): ?>
                        <div class="user-menu">
                            <button class="user-btn">
                                <span class="user-avatar"><?= substr(\App\Helpers\Auth::name() ?? '', 0, 1) ?></span>
                                <span class="user-name"><?= e(\App\Helpers\Auth::name()) ?></span>
                            </button>
                            <div class="user-dropdown">
                                <?php if (\App\Helpers\Auth::isAdmin()): ?>
                                    <a href="<?= url('admin') ?>" class="dropdown-item">Dashboard</a>
                                <?php endif; ?>
                                <a href="<?= url('profile') ?>" class="dropdown-item">My Profile</a>
                                <a href="<?= url('orders') ?>" class="dropdown-item">My Orders</a>
                                <hr class="dropdown-divider">
                                <a href="<?= url('logout') ?>" class="dropdown-item">Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="<?= url('login') ?>" class="btn btn-outline">Login</a>
                        <a href="<?= url('register') ?>" class="btn btn-primary">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Flash Messages -->
    <?php
    $successMsg = flash('success');
    $errorMsg = flash('error');
    ?>
    <?php if ($successMsg || $errorMsg): ?>
        <div class="container">
            <?php if ($successMsg): ?>
                <div class="alert alert-success"><?= e($successMsg) ?></div>
            <?php endif; ?>
            <?php if ($errorMsg): ?>
                <div class="alert alert-error"><?= e($errorMsg) ?></div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- Main Content -->
    <main class="main">
        <?= $content ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h4>About</h4>
                    <p>Your one-stop shop for quality products at great prices.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <a href="<?= url('products') ?>">Products</a>
                    <a href="<?= url('cart') ?>">Cart</a>
                    <a href="<?= url('orders') ?>">Orders</a>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: support@example.com</p>
                    <p>Phone: +60 12-345 6789</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= e(APP_NAME) ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="<?= asset('js/app.js') ?>"></script>
    <script>
        feather.replace();
    </script>
    <?php if (isset($extraJs)): ?>
        <?= $extraJs ?>
    <?php endif; ?>
</body>

</html>
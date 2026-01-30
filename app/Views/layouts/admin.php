<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Admin') ?> - <?= e(APP_NAME) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/admin.css') ?>">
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

<body class="admin-body">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <a href="<?= url('admin') ?>" class="sidebar-logo">
                <span class="logo-icon"><i data-feather="shopping-cart"></i></span>
                <span class="logo-text">Admin</span>
            </a>
        </div>

        <nav class="sidebar-nav">
            <a href="<?= url('admin') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/admin/dashboard') !== false || $_SERVER['REQUEST_URI'] === '/ecommerce/public/admin' ? 'active' : '' ?>">
                <span class="nav-icon"><i data-feather="activity"></i></span>
                <span>Dashboard</span>
            </a>
            <a href="<?= url('admin/products') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/admin/products') !== false ? 'active' : '' ?>">
                <span class="nav-icon"><i data-feather="box"></i></span>
                <span>Products</span>
            </a>
            <a href="<?= url('admin/categories') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/admin/categories') !== false ? 'active' : '' ?>">
                <span class="nav-icon"><i data-feather="folder"></i></span>
                <span>Categories</span>
            </a>
            <a href="<?= url('admin/orders') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/admin/orders') !== false ? 'active' : '' ?>">
                <span class="nav-icon"><i data-feather="shopping-bag"></i></span>
                <span>Orders</span>
            </a>
            <a href="<?= url('admin/customers') ?>" class="nav-item <?= strpos($_SERVER['REQUEST_URI'], '/admin/customers') !== false ? 'active' : '' ?>">
                <span class="nav-icon"><i data-feather="users"></i></span>
                <span>Customers</span>
            </a>

            <div class="nav-divider"></div>

            <a href="<?= url() ?>" class="nav-item" target="_blank">
                <span class="nav-icon"><i data-feather="external-link"></i></span>
                <span>View Store</span>
            </a>
            <a href="<?= url('logout') ?>" class="nav-item">
                <span class="nav-icon"><i data-feather="log-out"></i></span>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <div class="admin-main">
        <!-- Top Bar -->
        <header class="admin-header">
            <div class="admin-header-left">
                <button class="sidebar-toggle" id="sidebarToggle"><i data-feather="menu"></i></button>
                <h1 class="page-title"><?= e($pageTitle ?? 'Dashboard') ?></h1>
            </div>
            <div class="admin-header-right">
                <button id="themeToggle" class="theme-btn" title="Toggle Dark Mode" style="margin-right: var(--spacing-4);">
                    <i data-feather="moon" class="sun-icon"></i>
                    <i data-feather="sun" class="moon-icon"></i>
                </button>
                <span class="admin-user">
                    <span class="user-avatar"><?= substr(\App\Helpers\Auth::name() ?? 'A', 0, 1) ?></span>
                    <span><?= e(\App\Helpers\Auth::name()) ?></span>
                </span>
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

        <!-- Page Content -->
        <div class="admin-content">
            <?= $content ?>
        </div>
    </div>

    <script src="<?= asset('js/app.js') ?>"></script>
    <script>
        feather.replace();

        // Sidebar toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', function() {
            document.body.classList.toggle('sidebar-collapsed');
        });
    </script>
</body>

</html>
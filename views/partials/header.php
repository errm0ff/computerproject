<?php
$isLoggedIn = !empty($_SESSION['user_id']);

$userPrivilege = (int) ($_SESSION['user_privilege'] ?? 0);

$userName = htmlspecialchars(
    $_SESSION['user_name'] ?? 'User',
    ENT_QUOTES,
    'UTF-8'
);

$currentPath = parse_url(
    $_SERVER['REQUEST_URI'] ?? '',
    PHP_URL_PATH
) ?: '';

$basePath = '/computerproject';

function isActiveNav(string $path, string $currentPath): bool
{
    $path = rtrim($path, '/');
    $currentPath = rtrim($currentPath, '/');

    return $currentPath === $path
        || str_starts_with($currentPath, $path . '/');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="/computerproject/assets/css/jobs.css">
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token"
          content="<?= htmlspecialchars(
              $_SESSION['csrf_token'] ?? '',
              ENT_QUOTES,
              'UTF-8'
          ) ?>">

    <title><?= htmlspecialchars(
        $title ?? 'Job Portal',
        ENT_QUOTES,
        'UTF-8'
    ) ?></title>

    <meta name="theme-color" content="#ffffff">

    <link rel="stylesheet"
          href="/computerproject/assets/css/bootstrap.min.css">

    <link rel="stylesheet"
          href="/computerproject/assets/css/layout.css">
</head>

<body>

<div class="site-shell">

    <header class="site-header">
        <div class="site-header-inner">

            <!-- BRAND -->
            <a href="<?= $basePath ?>/jobs"
               class="site-brand"
               aria-label="Job Portal home">

                <span class="site-brand-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none">
                        <rect x="3" y="7" width="18" height="14"
                              rx="2" stroke="currentColor"
                              stroke-width="1.8"/>
                        <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"
                              stroke="currentColor"
                              stroke-width="1.8"/>
                        <path d="M3 13h18M10 13v2h4v-2"
                              stroke="currentColor"
                              stroke-width="1.8"/>
                    </svg>
                </span>

                <span class="site-brand-name">
                    Job<span>Portal</span><span class="brand-dot">.</span>
                </span>
            </a>

            <!-- MOBILE MENU BUTTON -->
            <button
                type="button"
                class="site-menu-toggle"
                id="site-menu-toggle"
                aria-label="Open navigation menu"
                aria-controls="site-navigation"
                aria-expanded="false">

                <span></span>
                <span></span>
                <span></span>
            </button>

            <!-- NAVIGATION -->
            <nav class="site-navigation"
                 id="site-navigation"
                 aria-label="Main navigation">

                <div class="site-nav-links">

                    <a href="<?= $basePath ?>/jobs"
                       class="site-nav-link <?= isActiveNav(
                           $basePath . '/jobs',
                           $currentPath
                       ) ? 'active' : '' ?>">
                        Find Jobs
                    </a>

                    <a href="<?= $basePath ?>/about"
                       class="site-nav-link <?= isActiveNav(
                           $basePath . '/about',
                           $currentPath
                       ) ? 'active' : '' ?>">
                        About Us
                    </a>

                    <a href="<?= $basePath ?>/contact"
                       class="site-nav-link <?= isActiveNav(
                           $basePath . '/contact',
                           $currentPath
                       ) ? 'active' : '' ?>">
                        Contact
                    </a>

                    <?php if ($isLoggedIn && $userPrivilege === 1): ?>
                        <a href="<?= $basePath ?>/applications"
                           class="site-nav-link <?= isActiveNav(
                               $basePath . '/applications',
                               $currentPath
                           ) ? 'active' : '' ?>">
                            My Applications
                        </a>
                    <?php endif; ?>

                    <?php if ($isLoggedIn && $userPrivilege === 2): ?>
                        <a href="<?= $basePath ?>/employer"
                           class="site-nav-link <?= isActiveNav(
                               $basePath . '/employer',
                               $currentPath
                           ) ? 'active' : '' ?>">
                            Employer Dashboard
                        </a>
                    <?php endif; ?>

                    <?php if ($isLoggedIn && $userPrivilege === 3): ?>
                        <a href="<?= $basePath ?>/admin"
                           class="site-nav-link <?= isActiveNav(
                               $basePath . '/admin',
                               $currentPath
                           ) ? 'active' : '' ?>">
                            Admin Panel
                        </a>
                    <?php endif; ?>

                </div>

                <!-- AUTHENTICATION -->
                <div class="site-nav-auth">

                    <?php if ($isLoggedIn): ?>

                        <div class="site-user">
                            <span class="site-user-avatar" aria-hidden="true">
                                <?= htmlspecialchars(
                                    mb_strtoupper(
                                        mb_substr(
                                            $_SESSION['user_name'] ?? 'U',
                                            0,
                                            1
                                        )
                                    ),
                                    ENT_QUOTES,
                                    'UTF-8'
                                ) ?>
                            </span>

                            <span class="site-user-name">
                                <?= $userName ?>
                            </span>
                        </div>

                        <button
                            type="button"
                            class="site-logout-button"
                            id="logout-button">
                            Logout
                        </button>

                    <?php else: ?>

                        <a href="<?= $basePath ?>/auth/login"
                           class="site-login-link">
                            Log in
                        </a>

                        <a href="<?= $basePath ?>/register"
                           class="site-register-button">
                            Sign up
                            <span aria-hidden="true">→</span>
                        </a>

                    <?php endif; ?>

                </div>

            </nav>

        </div>
    </header>

    <div id="site-content" class="site-content">
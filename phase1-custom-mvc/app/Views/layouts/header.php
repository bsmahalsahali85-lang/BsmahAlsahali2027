<?php
$success = flash('success');
$error = flash('error');
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Library System') ?> — SENG 494 Phase 1</title>
    <link rel="stylesheet" href="<?= e(url('css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= e(url('books')) ?>" class="brand">Library System <span class="badge">Phase 1 MVC</span></a>
        <nav class="nav">
            <a href="<?= e(url('books')) ?>">Books</a>
            <?php if ($user): ?>
                <a href="<?= e(url('books/create')) ?>">+ Add Book</a>
                <span class="nav-user">Hi, <?= e($user['name']) ?></span>
                <form action="<?= e(url('logout')) ?>" method="POST" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-outline btn-sm">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('login')) ?>" class="btn btn-primary btn-sm">Login</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main-content">
    <?php if ($success): ?>
        <div class="alert alert-success"><?= e($success) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

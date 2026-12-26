<?php
/**
 * Layout público para la pantalla de bienvenida e inicio de sesión.
 *
 * @var \App\View\AppView $this
 */

$pageTitle = 'Sandra Bulon | Gestión de ferretería';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <?= $this->Html->charset() ?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f6f2">
    <title><?= h($pageTitle) ?><?= $this->fetch('title') ? ' | ' . $this->fetch('title') : '' ?></title>
    <?= $this->Html->meta('icon', 'favicon.svg', ['type' => 'image/svg+xml']) ?>
    <?= $this->Html->css(['normalize.min', 'sandra-bulon']) ?>
    <?= $this->fetch('meta') ?>
    <?= $this->fetch('css') ?>
    <?= $this->fetch('script') ?>
</head>
<body class="auth-page">
    <div class="auth-wrapper">
        <?= $this->fetch('content') ?>
    </div>
</body>
</html>

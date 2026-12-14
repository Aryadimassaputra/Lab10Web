<<<<<<< HEAD
<?php
$assetBase = BASE_URL !== '' ? rtrim(BASE_URL, '/') : rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
if ($assetBase === '/' || $assetBase === '.') $assetBase = '';
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Praktikum 11 — Autentikasi PHP</title><link rel="stylesheet" href="<?= h($assetBase . '/assets/style.css') ?>?v=2"></head><body><header class="top"><a class="brand" href="<?= h(url(Auth::check()?'dashboard/index':'auth/login')) ?>">Lab10Web <span>Praktikum 11</span></a><span>Autentikasi & Manajemen Sesi</span></header><main class="layout">
=======
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f8; color: #222; }
    header { background: #1f3a5f; color: #fff; padding: 12px 24px; }
    header h1 { margin: 0; font-size: 20px; }
    .layout { display: flex; min-height: 70vh; }
    nav { width: 200px; background: #fff; padding: 16px; border-right: 1px solid #ddd; }
    nav a { display: block; padding: 6px 0; color: #1f3a5f; text-decoration: none; }
    nav a:hover { text-decoration: underline; }
    nav h4 { margin: 14px 0 4px; font-size: 13px; color: #777; text-transform: uppercase; }
    main { flex: 1; padding: 20px 28px; }
    table { border-collapse: collapse; background: #fff; }
    th, td { border: 1px solid #ccc; padding: 6px 10px; vertical-align: top; }
    th { background: #e8edf3; }
    input[type=text], input[type=email], input[type=number], input[type=date], input[type=password], select, textarea { width: 320px; padding: 5px; }
    button { padding: 6px 14px; cursor: pointer; }
    .alert { padding: 8px 12px; margin-bottom: 12px; border-radius: 4px; }
    .alert.ok { background: #dff3e1; border: 1px solid #8fcf97; }
    .alert.error { background: #fde3e3; border: 1px solid #e29a9a; }
    .error { color: #b00020; }
    footer { text-align: center; padding: 12px; color: #666; font-size: 13px; }
    form.inline { display: inline; }
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
>>>>>>> origin/main

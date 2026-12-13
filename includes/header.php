<?php
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$siteUrl = 'https://authorbooks.gt.tc';
$canonicalUrl = $siteUrl . strtok($_SERVER['REQUEST_URI'], '?');
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Pulkit Khatri — Author | Kids Stories, Thrillers & Fiction' ?></title>
    <meta name="description" content="<?= $metaDesc ?? 'Official website of Pulkit Khatri, author of kids bedtime stories, fiction, thriller and psychological medical thriller novels.' ?>">
    <meta name="keywords" content="<?= $metaKeywords ?? 'Pulkit Khatri, author, kids bedtime stories, thriller books, psychological thriller, medical thriller, fiction, ebooks, Google Play books, Indian author' ?>">
    <meta name="author" content="Pulkit Khatri">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="<?= $canonicalUrl ?>">

    <!-- Open Graph -->
    <meta property="og:type" content="<?= $ogType ?? 'website' ?>">
    <meta property="og:title" content="<?= $pageTitle ?? 'Pulkit Khatri — Author' ?>">
    <meta property="og:description" content="<?= $metaDesc ?? 'Official website of Pulkit Khatri, author of kids bedtime stories, fiction, thriller and psychological medical thriller novels.' ?>">
    <meta property="og:url" content="<?= $canonicalUrl ?>">
    <meta property="og:image" content="<?= $ogImage ?? $siteUrl.'/assets/images/author/pulkit.jpg' ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:site_name" content="Pulkit Khatri — Author">
    <meta property="og:locale" content="en_IN">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= $pageTitle ?? 'Pulkit Khatri — Author' ?>">
    <meta name="twitter:description" content="<?= $metaDesc ?? 'Official website of Pulkit Khatri.' ?>">
    <meta name="twitter:image" content="<?= $ogImage ?? $siteUrl.'/assets/images/author/pulkit.jpg' ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= BASE ?>/assets/images/favicon.ico">
    <link rel="shortcut icon" type="image/x-icon" href="<?= BASE ?>/assets/images/favicon.ico">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= BASE ?>/assets/images/icon.png">
    <link rel="icon" type="image/png" sizes="16x16" href="<?= BASE ?>/assets/images/icon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="<?= BASE ?>/assets/images/icon.png">
    <link rel="manifest" href="<?= BASE ?>/site.webmanifest">
    <meta name="theme-color" content="#c9a84c">

    <!-- Structured Data -->
    <?php if (!empty($schemaJson)): ?>
    <script type="application/ld+json"><?= $schemaJson ?></script>
    <?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE ?>/assets/css/style.css">
    <script>var BASE_JS = '<?= BASE ?>';</script>
    <!-- Google Analytics -->
    <?php $googleAnalyticsId = defined('GA_ID') ? GA_ID : ''; ?>
    <?php if (!empty($googleAnalyticsId)): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= $googleAnalyticsId ?>"></script>
    <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?= $googleAnalyticsId ?>');</script>
    <?php endif; ?>
</head>
<body>
<div id="preloader"><div class="loader-ring"></div></div>

<header class="site-header" id="siteHeader">
    <div class="header-inner container">
        <a href="<?= BASE ?>/" class="logo">
            <img src="<?= BASE ?>/assets/images/icon.png" alt="PK" style="width:52px;height:52px;border-radius:var(--radius);object-fit:cover">
            <span class="logo-text">Pulkit<br> <em>Khatri</em></span>
        </a>
        <nav class="main-nav" id="mainNav">
            <a href="<?= BASE ?>/" class="<?= $currentPage==='index'?'active':'' ?>">Home</a>
            <a href="<?= BASE ?>/releases" class="<?= $currentPage==='releases'?'active':'' ?>">Releases</a>
            <a href="<?= BASE ?>/contact" class="<?= $currentPage==='contact'?'active':'' ?>">Contact</a>
            <a href="<?= BASE ?>/about" class="<?= $currentPage==='about'?'active':'' ?>">About</a>
        </nav>
        <button class="nav-toggle" id="navToggle" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

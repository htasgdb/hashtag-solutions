<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?php echo $page_description ?? 'Hashtag Solutions — The Only Business Partner You Need. 16 divisions, 3 countries, one partner for e-commerce, AI, marketing, logistics and more.'; ?>">
  <meta name="author" content="HT Advanced Solutions Group Pty Ltd">
  <title><?php echo $page_title ?? 'Hashtag Solutions'; ?> | Hashtag Solutions</title>

  <!-- Open Graph -->
  <meta property="og:title" content="<?php echo $page_title ?? 'Hashtag Solutions'; ?>">
  <meta property="og:description" content="<?php echo $page_description ?? 'The Only Business Partner You Need.'; ?>">
  <meta property="og:image" content="/images/brand/og-image.jpg">
  <meta property="og:type" content="website">

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="/images/brand/favicon.ico">
  <link rel="icon" type="image/png" sizes="192x192" href="/images/brand/favicon-192.png">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;900&display=swap" rel="stylesheet">

  <!-- Styles -->
  <link rel="stylesheet" href="/css/variables.css">
  <link rel="stylesheet" href="/css/base.css">
  <link rel="stylesheet" href="/css/components.css">
  <link rel="stylesheet" href="/css/responsive.css">
  <?php if (isset($page_css)) : ?>
  <link rel="stylesheet" href="/css/pages/<?php echo $page_css; ?>.css">
  <?php endif; ?>
</head>
<body class="<?php echo $body_class ?? ''; ?>">

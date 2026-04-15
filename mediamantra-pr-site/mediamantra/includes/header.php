<?php
/**
 * header.php — Site Header / Navbar
 * Include at the top of every page.
 * Requires $page_title to be set before including.
 */
$page_title = $page_title ?? 'Media Mantra — Corporate PR Agency';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Media Mantra is a premier corporate PR agency delivering strategic communications, media relations, and brand storytelling for industry leaders." />
  <title><?= htmlspecialchars($page_title) ?></title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />

  <!-- Stylesheet -->
  <link rel="stylesheet" href="assets/css/style.css" />

  <!-- Favicon (inline SVG data URI) -->
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='7' fill='%230c0c0e'/><text x='16' y='23' text-anchor='middle' font-size='18' font-family='Georgia,serif' fill='%23c9a84c' font-style='italic'>M</text></svg>" />
</head>
<body>

<!-- ── Announcement Bar ── -->
<div class="announcement-bar">
  🏆 Media Mantra named Asia's Top PR Agency 2024 &nbsp;—&nbsp;
  <a href="#contact">Talk to us →</a>
</div>

<!-- ── Site Header ── -->
<header class="site-header" id="site-header">
  <div class="container">
    <nav class="navbar">

      <!-- Logo -->
      <a href="index.php" class="nav-logo" aria-label="Media Mantra Home">
        <div class="logo-mark">M</div>
        <span class="logo-text">Media <span>Mantra</span></span>
      </a>

      <!-- Nav Menu -->
      <ul class="nav-menu" id="nav-menu" role="menubar">
        <li><a href="#home"       role="menuitem">Home</a></li>
        <li><a href="#services"   role="menuitem">Services</a></li>
        <li><a href="#about"      role="menuitem">About</a></li>
        <li><a href="#highlights" role="menuitem">Work</a></li>
        <li><a href="#contact"    role="menuitem">Contact</a></li>
      </ul>

      <!-- Actions -->
      <div class="nav-actions">
        <a href="#contact" class="btn btn-primary">Get a Proposal</a>
        <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
      </div>

    </nav>
  </div>
</header>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="Assets/favicon1.png">
    
    <!-- 
      This font import is needed so the preloader can use it.
      Using 'display=swap' makes it load efficiently.
    -->
    <!-- FIX: Corrected 'rel.preconnect"' to 'rel="preconnect"' -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;700&display=swap" rel="stylesheet">

    <title>Tea Carbon | Home </title>
    
    <style>
      /* This style makes the main content invisible *before* JavaScript runs,
        preventing any flash of content before the preloader is ready.
        The preloader script will remove this (by changing opacity).
      */
      #main-content {
        opacity: 0;
      }
      
      /* --- FALLBACK FIX: ---
        This prevents the main content (while hidden) from causing
        a horizontal scrollbar, which was likely the overflow
        you were seeing. The preloader script now also handles
        this with JavaScript for a smoother experience.
      */
      html, body {
        overflow-x: hidden;
      }
    </style>
</head>
<body>

    <!-- 
      STEP 1: Include the preloader as the VERY FIRST thing 
      inside the <body>.
    -->
    <?php include 'preloader.php'; ?>

    <!-- 
      STEP 2: Wrap your *entire* page content in a <main> tag
      with the ID "main-content".
      The preloader script will target this ID to fade in your site.
    -->
    <main id="main-content">
        <?php include 'navbar.php'; ?>
        <?php include 'hero.php'; ?>
        <?php include 'home-about.php'; ?>
        <?php include 'home-section.php'; ?>
        <?php include 'Technology.php'; ?>
        <?php include 'environment.php'; ?>
        <?php include 'home-esg-section.php'; ?>
        <?php include 'home-community-section.php'; ?>
        <?php include 'home-collaborations-section.php'; ?>
        <?php include 'home-about-rlabb-section.php'; ?>
        <?php include 'Featured.php'; ?>
        <?php include 'home-join-movement-section.php'; ?>
        
        <?php include 'footer.php'; ?>
    </main>

</body>
</html>


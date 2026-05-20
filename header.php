<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YoKaRecipe</title>
    
    <link rel="stylesheet" href="style.css?v=5.0">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <?php 
    include 'sidebar.php'; 
    ?>

    <nav class="navbar">
        <div class="container nav-layout">
            
            <a href="index.php" class="logo">YoKa<span>Recipe</span></a>
            
            <div class="nav-search-wrapper">
                <input type="text" id="navRecipeSearch" placeholder="Search recipes, ingredients..." autocomplete="off" class="nav-search-input">
                
                <div id="navSearchResults" class="search-suggestions"></div>
            </div>

            <div class="hamburger-menu" onclick="toggleSidebar()">
                <div class="hamburger-bar" id="bar1"></div>
                <div class="hamburger-bar" id="bar2"></div>
                <div class="hamburger-bar" id="bar3"></div>
            </div>

        </div>
    </nav>
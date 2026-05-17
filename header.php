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
        <div class="container" style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
            
            <a href="index.php" class="logo" style="flex-shrink: 0;">YoKa<span>Recipe</span></a>
            
            <div class="nav-search-wrapper" style="flex-grow: 1; max-width: 500px; margin: 0 20px; position: relative;">
                <input type="text" id="navRecipeSearch" placeholder="Search recipes, ingredients..." autocomplete="off" class="nav-search-input">
                
                <div id="navSearchResults" class="search-suggestions" style="display: none; position: absolute; top: 110%; left: 0; width: 100%; background: var(--white); border-radius: 10px; box-shadow: 0 10px 30px var(--shadow); overflow: hidden; z-index: 1000; border: 1px solid var(--border);"></div>
            </div>

            <div class="hamburger-menu" onclick="toggleSidebar()" style="cursor: pointer; display: flex; flex-direction: column; gap: 6px; flex-shrink: 0; padding: 5px;">
                <div style="width: 30px; height: 3px; background-color: var(--dark); border-radius: 2px; transition: 0.3s;" id="bar1"></div>
                <div style="width: 30px; height: 3px; background-color: var(--dark); border-radius: 2px; transition: 0.3s;" id="bar2"></div>
                <div style="width: 30px; height: 3px; background-color: var(--dark); border-radius: 2px; transition: 0.3s;" id="bar3"></div>
            </div>

        </div>
    </nav>
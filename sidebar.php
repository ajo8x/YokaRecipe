<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
<div class="hamburger-sidebar" id="hamburgerSidebar">
    
    <div class="sidebar-header">
        <a href="index.php" class="logo logo-sidebar">YoKa<span>Recipe</span></a>
        <div class="close-btn" onclick="toggleSidebar()">&times;</div>
    </div>

    <?php if(isset($_SESSION['user_id'])): ?>
        <div class="sidebar-profile">
            <?php 
                $user_photo = !empty($_SESSION['user_photo']) ? htmlspecialchars($_SESSION['user_photo']) : 'https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png'; 
            ?>
            <img src="<?php echo $user_photo; ?>" alt="Profile">
            <h3 class="sidebar-user-name"><?php echo htmlspecialchars(ucfirst($_SESSION['user_name'])); ?></h3>
        </div>

        <div class="sidebar-links">
            <a href="index.php">🏠 Home</a>
            <a href="category.php">📋 Categories</a>
            <a href="profile.php?view=edit">⚙️ Edit Profile</a>
            <a href="profile.php?view=recipes">👨‍🍳 My Recipes</a>
            <a href="profile.php?view=favorites">❤️ Favorites</a>
            <a href="add_recipe.php">➕ Add Recipe</a>
            <a href="#" id="themeToggle">🌙 Dark Theme</a>
            
            <div class="sidebar-divider">
                <a href="login.php?action=logout" class="logout-link">🚪 Logout</a>
            </div>
        </div>

    <?php else: ?>
        <div class="sidebar-links">
            <a href="index.php">🏠 Home</a>
            <a href="category.php">📋 Categories</a>
            <a href="#" id="themeToggle">🌙 Dark Theme</a>
            
            <div class="sidebar-footer">
                <a href="login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>">🔑 Login</a>
                <a href="register.php">✨ Create Account</a>
            </div>
        </div>
    <?php endif; ?>

</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('hamburgerSidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        sidebar.classList.toggle('active');
        overlay.classList.toggle('active');
        
        if (sidebar.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    }
</script>
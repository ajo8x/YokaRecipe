<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<style>
    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1049;
        opacity: 0;
        visibility: hidden;
        transition: 0.3s ease;
    }
    
    .sidebar-overlay.active {
        opacity: 1;
        visibility: visible;
    }

    .hamburger-sidebar {
        position: fixed;
        top: 0;
        right: -350px;
        width: 320px;
        height: 100vh;
        background-color: var(--white);
        z-index: 1050;
        box-shadow: -5px 0 25px var(--shadow);
        transition: right 0.4s cubic-bezier(0.77, 0, 0.175, 1);
        display: flex;
        flex-direction: column;
        overflow-y: auto;
    }

    .hamburger-sidebar.active {
        right: 0; 
    }

    .sidebar-header {
        padding: 30px 25px 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        border-bottom: 1px solid var(--border);
    }

    .close-btn {
        font-size: 2rem;
        cursor: pointer;
        color: var(--text-muted);
        line-height: 1;
        transition: 0.2s;
    }

    .close-btn:hover {
        color: var(--primary);
        transform: rotate(90deg);
    }

    .sidebar-profile {
        padding: 25px;
        text-align: center;
        border-bottom: 1px solid var(--border);
        background: var(--light);
    }

    .sidebar-profile img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--primary);
        margin-bottom: 10px;
    }

    .sidebar-links {
        list-style: none;
        padding: 20px 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .sidebar-links a {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 15px 30px;
        text-decoration: none;
        color: var(--dark);
        font-weight: 500;
        font-size: 1.1rem;
        transition: background 0.2s, color 0.2s, padding-left 0.2s;
    }

    .sidebar-links a:hover {
        background: var(--light);
        color: var(--primary);
        padding-left: 35px;
        border-left: 4px solid var(--primary);
    }

    .sidebar-links .logout-link:hover {
        color: #d63031;
        border-left: 4px solid #d63031;
    }
</style>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>
<div class="hamburger-sidebar" id="hamburgerSidebar">
    
    <div class="sidebar-header">
        <a href="index.php" class="logo" style="font-size: 1.5rem;">YoKa<span>Recipe</span></a>
        <div class="close-btn" onclick="toggleSidebar()">&times;</div>
    </div>

    <?php if(isset($_SESSION['user_id'])): ?>
        <div class="sidebar-profile">
            <?php 
                $user_photo = !empty($_SESSION['user_photo']) ? htmlspecialchars($_SESSION['user_photo']) : 'https://cdn.pixabay.com/photo/2015/10/05/22/37/blank-profile-picture-973460_1280.png'; 
            ?>
            <img src="<?php echo $user_photo; ?>" alt="Profile">
            <h3 style="color: var(--dark); margin: 0; font-size: 1.2rem;"><?php echo htmlspecialchars(ucfirst($_SESSION['user_name'])); ?></h3>
        </div>

        <div class="sidebar-links">
            <a href="index.php">🏠 Home</a>
            <a href="category.php">📋 Categories</a>
            <a href="profile.php?view=edit">⚙️ Edit Profile</a>
            <a href="profile.php?view=recipes">👨‍🍳 My Recipes</a>
            <a href="profile.php?view=favorites">❤️ Favorites</a>
            <a href="add_recipe.php">➕ Add Recipe</a>
            <a href="#" id="themeToggle">🌙 Dark Theme</a>
            
            <div style="margin-top: auto; border-top: 1px solid var(--border);">
                <a href="login.php?action=logout" class="logout-link">🚪 Logout</a>
            </div>
        </div>

    <?php else: ?>
        <div class="sidebar-links">
            <a href="index.php">🏠 Home</a>
            <a href="category.php">📋 Categories</a>
            <a href="#" id="themeToggle">🌙 Dark Theme</a>
            
            <div style="margin-top: 20px; border-top: 1px solid var(--border); padding-top: 20px;">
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
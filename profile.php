<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$user_id = $_SESSION['user_id'];
$view = isset($_GET['view']) ? $_GET['view'] : 'recipes';

$user_sql = "SELECT * FROM USERS WHERE USER_ID = ?";
$user_result = run_query($user_sql, [$user_id]);

if (!$user_result || $user_result->num_rows === 0) {
    session_destroy();
    header("Location: login.php");
    exit();
}
$current_user = $user_result->fetch_assoc();

$my_recipes_sql = "SELECT * FROM RECIPES WHERE USER_ID = ? ORDER BY RECIPE_ID DESC";
$my_recipes_result = run_query($my_recipes_sql, [$user_id]);
$my_recipes = [];
if ($my_recipes_result && $my_recipes_result->num_rows > 0) {
    while ($row = $my_recipes_result->fetch_assoc()) {
        $my_recipes[] = $row;
    }
}

$fav_recipes_sql = "SELECT r.* FROM RECIPES r 
                    INNER JOIN FAVORITES f ON r.RECIPE_ID = f.RECIPE_ID 
                    WHERE f.USER_ID = ? 
                    ORDER BY f.FAVORITE_ID DESC";
$fav_recipes_result = run_query($fav_recipes_sql, [$user_id]);
$favorite_recipes = [];
if ($fav_recipes_result && $fav_recipes_result->num_rows > 0) {
    while ($row = $fav_recipes_result->fetch_assoc()) {
        $favorite_recipes[] = $row;
    }
}

$reports_sql = "SELECT rep.REPORT_ID, rep.REPORT_REASON, rep.CREATED_AT, r.RECIPE_ID, r.TITLE 
                FROM REPORTS rep JOIN RECIPES r ON rep.RECIPE_ID = r.RECIPE_ID 
                WHERE r.USER_ID = ? ORDER BY rep.CREATED_AT DESC";
$reports_result = run_query($reports_sql, [$user_id]);
$my_reports = [];
if ($reports_result && $reports_result->num_rows > 0) {
    while ($row = $reports_result->fetch_assoc()) { 
        $my_reports[] = $row; 
    }
}

$name = htmlspecialchars($current_user['FULL_NAME']);
$email = htmlspecialchars($current_user['EMAIL']);
$photo = !empty($current_user['PROFILE_PHOTO']) ? htmlspecialchars($current_user['PROFILE_PHOTO']) : 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=400';

include 'header.php'; 
?>

<style>
    .profile-header {
        background: var(--white);
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px var(--shadow);
        border: 1px solid var(--border);
        text-align: center;
        margin-bottom: 40px;
        margin-top: 100px;
    }
    .profile-avatar {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--primary);
        margin: 0 auto 20px;
        box-shadow: 0 5px 15px rgba(93, 1, 1, 0.2);
    }
    .profile-nav {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 40px;
        border-bottom: 2px solid var(--border);
        padding-bottom: 20px;
    }
    .profile-tab {
        padding: 10px 25px;
        font-weight: 600;
        color: var(--text-muted);
        text-decoration: none;
        border-radius: 8px;
        transition: 0.3s;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .profile-tab:hover {
        background: var(--light);
        color: var(--primary);
    }
    .profile-tab.active {
        background: var(--primary);
        color: white;
        box-shadow: 0 4px 15px rgba(93, 1, 1, 0.3);
    }
    .dual-tags {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
    }
    .notification-badge {
        background: #e74c3c;
        color: white;
        font-size: 0.75rem;
        padding: 2px 8px;
        border-radius: 50px;
        font-weight: bold;
    }
</style>

    <main class="container" style="min-height: 80vh;">

        <div class="profile-header">
            <img src="<?php echo $photo; ?>" alt="Profile Photo" class="profile-avatar">
            <h1 style="color: var(--dark); margin-bottom: 5px;"><?php echo $name; ?></h1>
            <p style="color: var(--text-muted); font-size: 1.1rem; margin-bottom: 20px;">@<?php echo explode('@', $email)[0]; ?> • Chef Level: Master</p>
            
            <div style="display: flex; justify-content: center; gap: 30px; border-top: 1px solid var(--border); padding-top: 20px; max-width: 400px; margin: 0 auto;">
                <div>
                    <strong style="display: block; font-size: 1.5rem; color: var(--primary);"><?php echo count($my_recipes); ?></strong>
                    <span style="color: var(--text-muted); font-size: 0.9rem;">Recipes</span>
                </div>
                <div>
                    <strong style="display: block; font-size: 1.5rem; color: var(--primary);"><?php echo count($favorite_recipes); ?></strong>
                    <span style="color: var(--text-muted); font-size: 0.9rem;">Favorites</span>
                </div>
            </div>
        </div>

        <div class="profile-nav">
            <a href="profile.php?view=recipes" class="profile-tab <?php echo $view == 'recipes' ? 'active' : ''; ?>">👨‍🍳 My Recipes</a>
            <a href="profile.php?view=favorites" class="profile-tab <?php echo $view == 'favorites' ? 'active' : ''; ?>">❤️ Favorites</a>
            <a href="profile.php?view=edit" class="profile-tab <?php echo $view == 'edit' ? 'active' : ''; ?>">⚙️ Edit Profile</a>
            <a href="profile.php?view=reports" class="profile-tab <?php echo $view == 'reports' ? 'active' : ''; ?>">
                🚩 Reports 
                <?php if(count($my_reports) > 0): ?>
                    <span class="notification-badge"><?php echo count($my_reports); ?></span>
                <?php endif; ?>
            </a>
        </div>

        <div>
            <?php 
            if ($view == 'recipes'): 
            ?>
                <div class="recipe-grid">
                    <?php if (count($my_recipes) > 0): ?>
                        <?php foreach ($my_recipes as $recipe): 
                            $img = !empty($recipe['IMAGE_URL']) ? htmlspecialchars($recipe['IMAGE_URL']) : 'https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=800';
                            $cat = !empty($recipe['CATEGORY']) ? htmlspecialchars(str_replace('_', ' ', $recipe['CATEGORY'])) : 'Uncategorized';
                            $country = !empty($recipe['COUNTRY']) && $recipe['COUNTRY'] != 'global' ? htmlspecialchars($recipe['COUNTRY']) : 'Global';
                        ?>
                            <div class="recipe-card">
                                <div class="recipe-img" style="background-image: url('<?php echo $img; ?>');"></div>
                                <div class="recipe-content">
                                    <div class="dual-tags">
                                        <span class="tag" style="text-transform: capitalize;"><?php echo $cat; ?></span>
                                        <?php if($country != 'Global'): ?>
                                            <span class="tag" style="text-transform: capitalize; background: #e8f8f5; color: #00b894;">📍 <?php echo $country; ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h3><?php echo htmlspecialchars($recipe['TITLE']); ?></h3>
                                    
                                    <div class="recipe-footer" style="margin-top: 15px; display: flex; align-items: center; gap: 15px;">
                                        <a href="edit_recipe.php?id=<?php echo $recipe['RECIPE_ID']; ?>" style="color: #f39c12; text-decoration: none; font-weight: bold;">✏️ Edit</a>
                                        <a href="javascript:void(0);" onclick="deleteRecipe(<?php echo $recipe['RECIPE_ID']; ?>)" style="color: #e74c3c; text-decoration: none; font-weight: bold;">🗑️ Delete</a>
                                        <a href="recipe.php?id=<?php echo $recipe['RECIPE_ID']; ?>" class="btn-view" style="margin-left: auto;">View ➡️</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1 / -1; text-align: center; padding: 60px; background: var(--white); border-radius: 15px; border: 1px dashed var(--border);">
                            <h3 style="color: var(--dark); margin-bottom: 10px;">You haven't published any recipes yet!</h3>
                            <p style="color: var(--text-muted); margin-bottom: 20px;">Share your culinary masterpieces with the world.</p>
                            <a href="add_recipe.php" class="btn-main">➕ Add Your First Recipe</a>
                        </div>
                    <?php endif; ?>
                </div>

            <?php 
            elseif ($view == 'favorites'): 
            ?>
                <div class="recipe-grid">
                    <?php if (count($favorite_recipes) > 0): ?>
                        <?php foreach ($favorite_recipes as $recipe): 
                            $img = !empty($recipe['IMAGE_URL']) ? htmlspecialchars($recipe['IMAGE_URL']) : 'https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=800';
                            $cat = !empty($recipe['CATEGORY']) ? htmlspecialchars(str_replace('_', ' ', $recipe['CATEGORY'])) : 'Uncategorized';
                            $country = !empty($recipe['COUNTRY']) && $recipe['COUNTRY'] != 'global' ? htmlspecialchars($recipe['COUNTRY']) : 'Global';
                        ?>
                            <div class="recipe-card">
                                <div class="recipe-img" style="background-image: url('<?php echo $img; ?>');"></div>
                                <div class="recipe-content">
                                    <div class="dual-tags">
                                        <span class="tag" style="text-transform: capitalize;"><?php echo $cat; ?></span>
                                        <?php if($country != 'Global'): ?>
                                            <span class="tag" style="text-transform: capitalize; background: #e8f8f5; color: #00b894;">📍 <?php echo $country; ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <h3><?php echo htmlspecialchars($recipe['TITLE']); ?></h3>
                                    <div class="recipe-footer" style="margin-top: 15px;">
                                        <span style="color: var(--primary);">❤️ Saved</span>
                                        <a href="recipe.php?id=<?php echo $recipe['RECIPE_ID']; ?>" class="btn-view">View ➡️</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="grid-column: 1 / -1; text-align: center; padding: 60px; background: var(--white); border-radius: 15px; border: 1px dashed var(--border);">
                            <h3 style="color: var(--dark); margin-bottom: 10px;">Your favorites list is empty.</h3>
                            <p style="color: var(--text-muted); margin-bottom: 20px;">Explore recipes and click the heart icon to save them here!</p>
                            <a href="category.php" class="btn-main">🔍 Explore Recipes</a>
                        </div>
                    <?php endif; ?>
                </div>

            <?php 
            elseif ($view == 'reports'): 
            ?>
                <div class="form-box" style="margin: 0 auto;">
                    <h2 style="color: var(--dark); margin-bottom: 25px; border-bottom: 2px solid var(--border); padding-bottom: 10px;">Community Reports</h2>
                    
                    <?php if(count($my_reports) > 0): ?>
                        <div style="overflow-x: auto;">
                            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                                <thead>
                                    <tr style="background: var(--light); color: var(--dark); border-bottom: 2px solid var(--border);">
                                        <th style="padding: 15px;">Your Recipe</th>
                                        <th style="padding: 15px;">User Feedback</th>
                                        <th style="padding: 15px;">Date</th>
                                        <th style="padding: 15px; text-align: right;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($my_reports as $report): ?>
                                        <tr style="border-bottom: 1px solid var(--border);">
                                            <td style="padding: 15px;">
                                                <a href="recipe.php?id=<?php echo $report['RECIPE_ID']; ?>" style="color: var(--primary); font-weight: bold; text-decoration: none;">
                                                    <?php echo htmlspecialchars($report['TITLE']); ?>
                                                </a>
                                            </td>
                                            <td style="padding: 15px; color: #e74c3c; font-weight: 500;">
                                                "<?php echo htmlspecialchars($report['REPORT_REASON']); ?>"
                                            </td>
                                            <td style="padding: 15px; color: var(--text-muted); font-size: 0.9rem;">
                                                <?php echo date("M j, Y", strtotime($report['CREATED_AT'])); ?>
                                            </td>
                                            <td style="padding: 15px; text-align: right;">
                                                <a href="edit_recipe.php?id=<?php echo $report['RECIPE_ID']; ?>" style="background: var(--light); color: var(--dark); text-decoration: none; border: 1px solid var(--border); padding: 8px 12px; border-radius: 6px; margin-right: 5px;">✏️ Fix Recipe</a>
                                                <button onclick="dismissReport(<?php echo $report['REPORT_ID']; ?>)" style="background: #e74c3c; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer;">Acknowledge</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div style="text-align: center; padding: 40px; background: #e8f8f5; border-radius: 12px; border: 1px dashed #00b894;">
                            <h3 style="color: #00b894; margin-bottom: 5px;">🎉 All Clear!</h3>
                            <p style="color: var(--text-muted);">None of your recipes have active reports.</p>
                        </div>
                    <?php endif; ?>
                </div>
            <?php 
            elseif ($view == 'edit'): 
            ?>
                <div class="form-box" style="max-width: 600px; margin: 0 auto;">
                    <h2 style="color: var(--dark); margin-bottom: 25px; border-bottom: 2px solid var(--border); padding-bottom: 10px;">Account Settings</h2>
                    
                    <form id="editProfileForm" onsubmit="submitProfileUpdate(event)" enctype="multipart/form-data">
                        
                        <div style="margin-bottom: 20px;">
                            <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">Full Name</label>
                            <input type="text" id="edit_name" value="<?php echo $name; ?>" required style="width: 100%; padding: 12px; border-radius: 8px;">
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">Email Address</label>
                            <input type="email" id="edit_email" value="<?php echo $email; ?>" required style="width: 100%; padding: 12px; border-radius: 8px;">
                        </div>

                        <div style="margin-bottom: 20px;">
                            <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">Profile Photo</label>
                            <input type="file" id="edit_photo_file" accept="image/png, image/jpeg, image/gif" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); background: var(--white);">
                            <small style="color: var(--text-muted); display: block; margin-top: 5px;">Upload a local JPG or PNG file. Leave blank to keep current photo.</small>
                        </div>

                        <div style="margin-bottom: 30px; padding: 20px; background: var(--light); border-radius: 8px; border: 1px solid var(--border);">
                            <h4 style="color: var(--dark); margin-bottom: 15px;">Change Password</h4>
                            <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">New Password (Optional)</label>
                            <input type="password" id="edit_password" placeholder="Leave blank to keep current password" style="width: 100%; padding: 12px; border-radius: 8px;">
                        </div>

                        <button type="submit" id="saveProfileBtn" class="btn-main" style="width: 100%;">Save Changes</button>
                    </form>
                </div>

            <?php endif; ?>
        </div>

    </main>

    <script src="profile.js?v=5.0"></script>

<?php include 'footer.php'; ?>
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

require_once 'db.php';

$active_category = isset($_GET['cat']) ? strtolower($_GET['cat']) : 'all';
$active_country = isset($_GET['country']) ? strtolower($_GET['country']) : 'all';

$sql = "SELECT * FROM RECIPES ORDER BY RECIPE_ID DESC";
$result = run_query($sql);
$all_recipes = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $all_recipes[] = $row;
    }
}

include 'header.php'; 

$filtered_recipes = [];
if (!empty($all_recipes)) {
    foreach ($all_recipes as $recipe) {
        $db_cat = isset($recipe['CATEGORY']) ? strtolower($recipe['CATEGORY']) : '';
        $db_country = isset($recipe['COUNTRY']) ? strtolower($recipe['COUNTRY']) : 'global';
        
        $match_cat = ($active_category == 'all' || $db_cat == $active_category);
        $match_country = ($active_country == 'all' || $db_country == $active_country);

        if ($match_cat && $match_country) {
            $filtered_recipes[] = $recipe;
        }
    }
}
?>

<style>
    .category-nav {
        display: flex;
        gap: 15px;
        overflow-x: auto;
        padding-bottom: 10px;
        margin-bottom: 20px;
        scrollbar-width: none; 
    }
    .category-nav::-webkit-scrollbar { display: none; }
    
    .category-btn {
        padding: 8px 20px;
        border-radius: 50px;
        border: 2px solid var(--primary);
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        white-space: nowrap;
        transition: all 0.3s ease;
        background: transparent;
        font-size: 0.9rem;
    }
    .category-btn:hover { background: rgba(93, 1, 1, 0.1); }
    .category-btn.active {
        background: var(--primary);
        color: #ffffff;
        box-shadow: 0 4px 15px rgba(93, 1, 1, 0.3);
    }
    
    .filter-label {
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 10px;
        display: block;
        font-size: 1.1rem;
    }

    .category-page-wrapper {
        padding-top: 120px;
        padding-bottom: 80px;
        min-height: 80vh;
    }
    
    .dual-tags {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
    }
</style>

    <main class="container category-page-wrapper">
        
        <div class="section-title" style="text-align: left; margin-bottom: 30px;">
            <h1 style="font-size: 2.8rem; color: var(--dark); line-height: 1.2;">Explore Recipes</h1>
            <p style="color: var(--text-muted); font-size: 1.1rem; margin-top: 10px;">Filter by food type and regional cuisine.</p>
        </div>

        <span class="filter-label">Food Type:</span>
        <div class="category-nav">
            <a href="category.php?cat=all&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'all' ? 'active' : ''; ?>">All Food</a>
            <a href="category.php?cat=breakfast&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'breakfast' ? 'active' : ''; ?>">🍳 Breakfast</a>
            <a href="category.php?cat=main_course&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'main_course' ? 'active' : ''; ?>">🍲 Main Course</a>
            <a href="category.php?cat=vegan&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'vegan' ? 'active' : ''; ?>">🥗 Vegan</a>
            <a href="category.php?cat=dessert&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'dessert' ? 'active' : ''; ?>">🍰 Desserts</a>
        </div>

        <span class="filter-label" style="margin-top: 10px;">Cuisine Region:</span>
        <div class="category-nav" style="margin-bottom: 40px;">
            <a href="category.php?cat=<?php echo $active_category; ?>&country=all" class="category-btn <?php echo $active_country == 'all' ? 'active' : ''; ?>">🌍 Global</a>
            <a href="category.php?cat=<?php echo $active_category; ?>&country=iraq" class="category-btn <?php echo $active_country == 'iraq' ? 'active' : ''; ?>">🇮🇶 Iraqi</a>
            <a href="category.php?cat=<?php echo $active_category; ?>&country=turkey" class="category-btn <?php echo $active_country == 'turkey' ? 'active' : ''; ?>">🇹🇷 Turkish</a>
            <a href="category.php?cat=<?php echo $active_category; ?>&country=egypt" class="category-btn <?php echo $active_country == 'egypt' ? 'active' : ''; ?>">🇪🇬 Egyptian</a>
        </div>

        <?php if (count($filtered_recipes) > 0): ?>
            <div class="recipe-grid">
                <?php foreach ($filtered_recipes as $recipe): 
                    $id = htmlspecialchars($recipe['RECIPE_ID']);
                    $title = htmlspecialchars($recipe['TITLE']);
                    
                    $cat_display = !empty($recipe['CATEGORY']) ? htmlspecialchars(str_replace('_', ' ', $recipe['CATEGORY'])) : 'General';
                    $country_display = !empty($recipe['COUNTRY']) && $recipe['COUNTRY'] != 'global' ? htmlspecialchars($recipe['COUNTRY']) : 'Global';
                    
                    $time = !empty($recipe['PREP_TIME']) ? htmlspecialchars($recipe['PREP_TIME']) . ' mins' : '-- mins';
                    $img = !empty($recipe['IMAGE_URL']) ? htmlspecialchars($recipe['IMAGE_URL']) : 'https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=800';
                ?>
                    <div class="recipe-card">
                        <div class="recipe-img" style="background-image: url('<?php echo $img; ?>');"></div>
                        <div class="recipe-content">
                            
                            <div class="dual-tags">
                                <span class="tag" style="text-transform: capitalize;"><?php echo $cat_display; ?></span>
                                <span class="tag" style="text-transform: capitalize; background: #e8f8f5; color: #00b894;">📍 <?php echo $country_display; ?></span>
                            </div>
                            
                            <h3><?php echo $title; ?></h3>
                            <div class="recipe-footer" style="margin-top: 15px;">
                                <span>⏱ <?php echo $time; ?></span>
                                <a href="recipe.php?id=<?php echo $id; ?>" class="btn-view">View Recipe</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 60px 20px; background: var(--white); border-radius: 15px; border: 1px dashed var(--border);">
                <div style="font-size: 4rem; margin-bottom: 15px;">🍽️</div>
                <h3 style="color: var(--dark); margin-bottom: 10px;">No recipes found!</h3>
                <p style="color: var(--text-muted); margin-bottom: 20px;">We don't have any recipes that match this specific food type and country.</p>
                <a href="add_recipe.php" class="btn-main">Be the first to add one!</a>
            </div>
        <?php endif; ?>

    </main>

<?php include 'footer.php'; ?>
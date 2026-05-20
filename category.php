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

?>

    <main class="container category-page-wrapper">
        
        <div class="section-title category-page-title">
            <h1>Explore Recipes</h1>
            <p>Filter by food type and regional cuisine.</p>
        </div>

        <span class="filter-label">Food Type:</span>
        <div class="category-nav">
            <a href="category.php?cat=all&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'all' ? 'active' : ''; ?>">All Food</a>
            <a href="category.php?cat=breakfast&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'breakfast' ? 'active' : ''; ?>">🍳 Breakfast</a>
            <a href="category.php?cat=main_course&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'main_course' ? 'active' : ''; ?>">🍲 Main Course</a>
            <a href="category.php?cat=vegan&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'vegan' ? 'active' : ''; ?>">🥗 Vegan</a>
            <a href="category.php?cat=dessert&country=<?php echo $active_country; ?>" class="category-btn <?php echo $active_category == 'dessert' ? 'active' : ''; ?>">🍰 Desserts</a>
        </div>

        <span class="filter-label filter-label-secondary">Cuisine Region:</span>
        <div class="category-nav category-nav-secondary">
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
                                <span class="tag tag-capitalize"><?php echo $cat_display; ?></span>
                                <span class="tag tag-country">📍 <?php echo $country_display; ?></span>
                            </div>
                            
                            <h3><?php echo $title; ?></h3>
                            <div class="recipe-footer recipe-footer-category">
                                <span>⏱ <?php echo $time; ?></span>
                                <a href="recipe.php?id=<?php echo $id; ?>" class="btn-view">View Recipe</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="category-empty-state">
                <div class="category-empty-icon">🍽️</div>
                <h3>No recipes found!</h3>
                <p>We don't have any recipes that match this specific food type and country.</p>
                <a href="add_recipe.php" class="btn-main">Be the first to add one!</a>
            </div>
        <?php endif; ?>

    </main>

<?php include 'footer.php'; ?>
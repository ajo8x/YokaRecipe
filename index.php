<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

$top_sql = "SELECT r.RECIPE_ID, r.TITLE, r.INSTRUCTIONS, r.IMAGE_URL, 
                   COALESCE(AVG(rt.RATING_VALUE), 0) AS AVG_RATING
            FROM RECIPES r
            LEFT JOIN RATINGS rt ON r.RECIPE_ID = rt.RECIPE_ID
            GROUP BY r.RECIPE_ID, r.TITLE, r.INSTRUCTIONS, r.IMAGE_URL
            ORDER BY AVG_RATING DESC
            LIMIT 5";

$top_result = run_query($top_sql);
$slideshow_recipes = [];
if ($top_result && $top_result->num_rows > 0) {
    while ($row = $top_result->fetch_assoc()) {
        $slideshow_recipes[] = $row;
    }
}

$recent_sql = "SELECT RECIPE_ID, TITLE, CATEGORY, PREP_TIME, IMAGE_URL 
               FROM RECIPES 
               ORDER BY RECIPE_ID DESC 
               LIMIT 12";

$recent_result = run_query($recent_sql);
$recent_recipes = [];
if ($recent_result && $recent_result->num_rows > 0) {
    while ($row = $recent_result->fetch_assoc()) {
        $recent_recipes[] = $row;
    }
}

include 'header.php'; 
?>

<section class="hero-slideshow">
    <?php if(count($slideshow_recipes) > 0): ?>
        <?php foreach ($slideshow_recipes as $index => $r): 
            $img = !empty($r['IMAGE_URL']) ? htmlspecialchars($r['IMAGE_URL']) : 'https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=1600';
            
            $clean_instructions = str_replace('||', ' ', $r['INSTRUCTIONS']);
            $preview_text = !empty($clean_instructions) ? substr(htmlspecialchars($clean_instructions), 0, 120) . '...' : 'Click to view full recipe details.';
        ?>
            <div class="hero-slide fade" style="display: <?php echo $index === 0 ? 'block' : 'none'; ?>; height: 100%;">
                <div class="hero-slide-bg" style="background-image: url('<?php echo $img; ?>');">
                    <div class="hero-slide-overlay">
                        <div class="hero-slide-content">
                            <span class="hero-slide-badge">⭐ Top Rated #<?php echo $index + 1; ?></span>
                            <h2 class="hero-slide-title"><?php echo htmlspecialchars($r['TITLE']); ?></h2>
                            <p class="hero-slide-description"><?php echo $preview_text; ?></p>
                            <a href="recipe.php?id=<?php echo $r['RECIPE_ID']; ?>" class="btn-main btn-hero">View Recipe</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <a class="prev" onclick="changeSlide(-1)" style="position: absolute; top: 50%; left: 20px; color: white; font-size: 2rem; cursor: pointer; user-select: none; z-index: 10;">&#10094;</a>
        <a class="next" onclick="changeSlide(1)" style="position: absolute; top: 50%; right: 20px; color: white; font-size: 2rem; cursor: pointer; user-select: none; z-index: 10;">&#10095;</a>

        <div style="position: absolute; bottom: 20px; width: 100%; text-align: center; z-index: 10;">
            <?php for($i=0; $i < count($slideshow_recipes); $i++): ?>
                <span class="dot" onclick="setSlide(<?php echo $i+1; ?>)" style="height: 12px; width: 12px; margin: 0 5px; background-color: rgba(255,255,255,0.5); border-radius: 50%; display: inline-block; cursor: pointer; transition: 0.3s;"></span>
            <?php endfor; ?>
        </div>
    <?php else: ?>
        <div style="height: 100%; display: flex; align-items: center; justify-content: center; color: white; background: #222;">
            <div style="text-align: center;">
                <h2>Welcome to YoKaRecipe!</h2>
                <p>Be the first to publish a recipe today.</p>
            </div>
        </div>
    <?php endif; ?>
</section>

<section class="recipe-section container" style="margin-bottom: 80px;">
    <div class="section-title">
        <h2>Latest Discoveries</h2>
        <div class="underline"></div>
    </div>

    <div class="recipe-grid">
        <?php if(count($recent_recipes) > 0): ?>
            <?php foreach ($recent_recipes as $recipe): 
                $id = $recipe['RECIPE_ID'];
                $img = !empty($recipe['IMAGE_URL']) ? htmlspecialchars($recipe['IMAGE_URL']) : 'https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=800';
                $cat = !empty($recipe['CATEGORY']) ? htmlspecialchars(str_replace('_', ' ', $recipe['CATEGORY'])) : 'General';
            ?>
                <div class="recipe-card">
                    <div class="recipe-img" style="background-image: url('<?php echo $img; ?>');"></div>
                    <div class="recipe-content">
                        <span class="tag"><?php echo $cat; ?></span>
                        <h3><?php echo htmlspecialchars($recipe['TITLE']); ?></h3>
                        <div class="recipe-footer">
                            <span>⏱ <?php echo (int)$recipe['PREP_TIME']; ?> mins</span>
                            <a href="recipe.php?id=<?php echo $id; ?>" class="btn-view">View Recipe</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; color: var(--text-muted); width: 100%;">No recipes have been published yet.</p>
        <?php endif; ?>
    </div>

    <?php if(count($recent_recipes) > 0): ?>
    <div style="text-align: center; margin-top: 60px;">
        <a href="category.php" class="btn-main" style="background: transparent; border: 2px solid var(--primary); color: var(--primary) !important;">Browse All Recipes</a>
    </div>
    <?php endif; ?>
</section>

<?php include 'footer.php'; ?>
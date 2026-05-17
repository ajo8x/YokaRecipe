<?php 
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once 'db.php';

$requested_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($requested_id === 0) { header("Location: index.php"); exit(); }

$recipe_sql = "SELECT r.*, u.FULL_NAME AS AUTHOR_NAME FROM RECIPES r LEFT JOIN USERS u ON r.USER_ID = u.USER_ID WHERE r.RECIPE_ID = ?";
$recipe_result = run_query($recipe_sql, [$requested_id]);
if (!$recipe_result || $recipe_result->num_rows === 0) { header("Location: index.php"); exit(); }
$current_recipe = $recipe_result->fetch_assoc();

$rating_sql = "SELECT COUNT(*) as REVIEWS_COUNT, COALESCE(AVG(RATING_VALUE), 0) as AVG_RATING FROM RATINGS WHERE RECIPE_ID = ?";
$rating_result = run_query($rating_sql, [$requested_id]);
$rating_data = $rating_result->fetch_assoc();
$reviews_count = $rating_data['REVIEWS_COUNT'];
$average_rating = $reviews_count > 0 ? number_format($rating_data['AVG_RATING'], 1) : null;

$comments_sql = "SELECT c.*, u.FULL_NAME, u.PROFILE_PHOTO, rt.RATING_VALUE 
                 FROM COMMENTS c 
                 LEFT JOIN USERS u ON c.USER_ID = u.USER_ID 
                 LEFT JOIN RATINGS rt ON c.USER_ID = rt.USER_ID AND c.RECIPE_ID = rt.RECIPE_ID
                 WHERE c.RECIPE_ID = ? 
                 ORDER BY c.CREATED_AT DESC";
$comments_result = run_query($comments_sql, [$requested_id]);
$recipe_comments = [];
if ($comments_result && $comments_result->num_rows > 0) {
    while ($row = $comments_result->fetch_assoc()) { $recipe_comments[] = $row; }
}

$is_favorited = false;
$user_past_rating = 0; 

if (isset($_SESSION['user_id'])) {
    $fav_sql = "SELECT COUNT(*) as IS_FAV FROM FAVORITES WHERE RECIPE_ID = ? AND USER_ID = ?";
    $fav_result = run_query($fav_sql, [$requested_id, $_SESSION['user_id']]);
    if ($fav_result->fetch_assoc()['IS_FAV'] > 0) { $is_favorited = true; }

    $ur_sql = "SELECT RATING_VALUE FROM RATINGS WHERE RECIPE_ID = ? AND USER_ID = ?";
    $ur_result = run_query($ur_sql, [$requested_id, $_SESSION['user_id']]);
    if ($ur_result && $ur_result->num_rows > 0) {
        $user_past_rating = $ur_result->fetch_assoc()['RATING_VALUE'];
    }
}

$title = htmlspecialchars($current_recipe['TITLE']);
$category = !empty($current_recipe['CATEGORY']) ? htmlspecialchars($current_recipe['CATEGORY']) : 'Uncategorized';
$country = !empty($current_recipe['COUNTRY']) && $current_recipe['COUNTRY'] != 'global' ? htmlspecialchars($current_recipe['COUNTRY']) : 'Global';
$prep_time = !empty($current_recipe['PREP_TIME']) ? htmlspecialchars($current_recipe['PREP_TIME']) : '--';
$image = !empty($current_recipe['IMAGE_URL']) ? htmlspecialchars($current_recipe['IMAGE_URL']) : 'https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=1200';
$author_id = isset($current_recipe['USER_ID']) ? $current_recipe['USER_ID'] : 0;
$author_name = !empty($current_recipe['AUTHOR_NAME']) ? htmlspecialchars($current_recipe['AUTHOR_NAME']) : 'Community Chef';
$is_author = (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $author_id);

$raw_ingredients = !empty($current_recipe['INGREDIENTS']) ? $current_recipe['INGREDIENTS'] : '';
$raw_instructions = !empty($current_recipe['INSTRUCTIONS']) ? $current_recipe['INSTRUCTIONS'] : '';

$ingredients_array = strpos($raw_ingredients, '||') !== false ? explode('||', $raw_ingredients) : explode(',', $raw_ingredients);
$instructions_array = strpos($raw_instructions, '||') !== false ? explode('||', $raw_instructions) : explode('.', $raw_instructions);

$ingredients_array = array_filter(array_map('trim', $ingredients_array));
$instructions_array = array_filter(array_map('trim', $instructions_array));

include 'header.php'; 
?>

    <style>
        .step-container { margin-bottom: 30px; display: flex; align-items: flex-start; }
        .step-number { background: var(--dark); color: var(--light); width: 35px; height: 35px; border-radius: 50%; display: flex; justify-content: center; align-items: center; font-weight: bold; flex-shrink: 0; margin-right: 18px; margin-top: 2px; }
        .step-text { color: var(--dark); font-size: 1.1rem; line-height: 1.8; }
        .ingredient-item { padding: 12px 0; border-bottom: 1px dashed var(--border); display: flex; align-items: center; font-size: 1.05rem; color: var(--dark); }
        .ingredient-item::before { content: "•"; color: var(--primary); font-size: 1.5rem; margin-right: 10px; line-height: 0; }
        .comment-stars { color: var(--star-color); font-size: 1rem; margin-top: 5px; text-shadow: 0 0 2px rgba(0,0,0,0.1); }
    </style>

    <header style="background-image: url('<?php echo $image; ?>') !important; background-size: cover !important; background-position: center !important; background-repeat: no-repeat !important; height: 450px; position: relative; margin-top: 80px;">
        <div style="background: linear-gradient(to bottom, rgba(0,0,0,0.2), rgba(0,0,0,0.85)); position: absolute; top: 0; left: 0; width: 100%; height: 100%; display: flex; align-items: flex-end; padding-bottom: 50px;">
            <div class="container" style="color: white; position: relative;">
                <div style="display: flex; gap: 10px; margin-bottom: 15px;">
                    <span class="tag" style="background: var(--primary); color: white; padding: 6px 18px; border-radius: 50px; font-weight: bold; font-size: 0.85rem; text-transform: uppercase;">
                        <?php echo str_replace('_', ' ', $category); ?>
                    </span>
                    <span class="tag" style="background: rgba(255,255,255,0.2); backdrop-filter: blur(5px); color: white; padding: 6px 18px; border-radius: 50px; font-weight: bold; font-size: 0.85rem; text-transform: uppercase; border: 1px solid rgba(255,255,255,0.3);">
                        📍 <?php echo $country; ?>
                    </span>
                </div>
                <h1 style="font-size: 3.5rem; margin-bottom: 15px; line-height: 1.1;"><?php echo $title; ?></h1>
                <div style="display: flex; gap: 20px; font-size: 1.05rem; align-items: center; flex-wrap: wrap;">
                    <span>👨‍🍳 By <strong><?php echo $author_name; ?></strong></span>
                    <span>⏱ <?php echo $prep_time; ?> mins</span>
                    <?php if ($average_rating): ?>
                    <span style="color: #f1c40f;">⭐ <?php echo $average_rating; ?> (<?php echo $reviews_count; ?> Reviews)</span>
                    <?php else: ?>
                        <span style="color: #f1c40f; opacity: 0.8;">⭐ No reviews yet</span>
                    <?php endif; ?>
                    
                    <?php if(isset($_SESSION['user_id']) && !$is_author): ?>
                        <button onclick="openReportModal(<?php echo $requested_id; ?>)" style="background: transparent; border: none; color: #ff7675; cursor: pointer; font-size: 0.95rem; margin-left: 10px; font-weight: 600; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">🚩 Report</button>
                    <?php endif; ?>
                    
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <button id="favoriteBtn" onclick="toggleFavorite(<?php echo $requested_id; ?>)" style="margin-left: auto; background: <?php echo $is_favorited ? 'var(--primary)' : 'rgba(255,255,255,0.2)'; ?>; border: 2px solid <?php echo $is_favorited ? 'var(--primary)' : 'white'; ?>; color: white; padding: 8px 20px; border-radius: 50px; cursor: pointer; font-weight: 600; font-size: 1rem; transition: 0.3s; display: flex; align-items: center; gap: 8px; backdrop-filter: blur(5px);">
                            <span id="heartIcon" style="font-size: 1.2rem;"><?php echo $is_favorited ? '❤️' : '🤍'; ?></span> Save
                        </button>
                    <?php else: ?>
                        <a href="login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" style="margin-left: auto; background: rgba(255,255,255,0.2); border: 2px solid white; color: white; padding: 8px 20px; border-radius: 50px; text-decoration: none; display: flex; align-items: center; gap: 8px; backdrop-filter: blur(5px);">
                            <span style="font-size: 1.2rem;">🤍</span> Login to Save
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <main class="container" style="padding: 50px 20px;">
        
        <?php if ($is_author): ?>
            <div style="background: var(--white); border: 1px solid var(--border); padding: 15px 20px; border-radius: 12px; margin-bottom: 40px; display: flex; justify-content: space-between; align-items: center;">
                <div><strong style="color: var(--dark);">Author Controls</strong></div>
                <div style="display: flex; gap: 10px;">
                    <a href="edit_recipe.php?id=<?php echo $requested_id; ?>" class="btn-main" style="padding: 10px 20px;">✏️ Edit</a>
                    <button onclick="deleteRecipe(<?php echo $requested_id; ?>, 'profile.php?view=recipes')" class="btn-main" style="padding: 10px 20px; background: #e74c3c;">🗑️ Delete</button>
                </div>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 50px;">
            
            <section>
                <h3 style="color: var(--dark); font-size: 1.8rem; margin-bottom: 30px; border-bottom: 2px solid var(--border); padding-bottom: 10px;">Directions</h3>
                <div>
                    <?php foreach ($instructions_array as $index => $step): ?>
                        <div class="step-container">
                            <div class="step-number"><?php echo $index + 1; ?></div>
                            <div class="step-text"><?php echo nl2br(htmlspecialchars($step)); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div style="margin-top: 60px; padding-top: 40px; border-top: 2px solid var(--border);">
                    <h3 style="color: var(--dark); margin-bottom: 15px;">Rate this Recipe</h3>
                    <?php if(isset($_SESSION['user_id'])): ?>
                        <p style="color: var(--text-muted); margin-bottom: 15px;">What did you think, <?php echo htmlspecialchars(ucfirst($_SESSION['user_name'])); ?>?</p>
                        
                        <div class="rating-system">
                            <span class="star <?php echo $user_past_rating == 5 ? 'active' : ''; ?>" data-value="5" data-recipe-id="<?php echo $requested_id; ?>">★</span>
                            <span class="star <?php echo $user_past_rating == 4 ? 'active' : ''; ?>" data-value="4" data-recipe-id="<?php echo $requested_id; ?>">★</span>
                            <span class="star <?php echo $user_past_rating == 3 ? 'active' : ''; ?>" data-value="3" data-recipe-id="<?php echo $requested_id; ?>">★</span>
                            <span class="star <?php echo $user_past_rating == 2 ? 'active' : ''; ?>" data-value="2" data-recipe-id="<?php echo $requested_id; ?>">★</span>
                            <span class="star <?php echo $user_past_rating == 1 ? 'active' : ''; ?>" data-value="1" data-recipe-id="<?php echo $requested_id; ?>">★</span>
                        </div>
                    <?php else: ?>
                        <a href="login.php?redirect=<?php echo urlencode($_SERVER['REQUEST_URI']); ?>" style="color: var(--primary); font-weight: bold; text-decoration: none;">Log in to rate ➡️</a>
                    <?php endif; ?>
                </div>

                <div class="comments-container">
                    <h3 style="color: var(--dark); margin-bottom: 25px;">Reviews (<?php echo count($recipe_comments); ?>)</h3>

                    <?php if(count($recipe_comments) > 0): ?>
                        <?php foreach($recipe_comments as $comment): 
                            $c_name = !empty($comment['FULL_NAME']) ? htmlspecialchars($comment['FULL_NAME']) : 'Chef';
                            $c_photo = !empty($comment['PROFILE_PHOTO']) ? htmlspecialchars($comment['PROFILE_PHOTO']) : 'https://images.unsplash.com/photo-1577219491135-ce391730fb2c?w=100';
                            $c_date = date("M j, Y", strtotime($comment['CREATED_AT']));
                            $c_rating = !empty($comment['RATING_VALUE']) ? (int)$comment['RATING_VALUE'] : 0;
                        ?>
                            <div class="comment-box">
                                <img src="<?php echo $c_photo; ?>" alt="Avatar" class="comment-avatar">
                                <div class="comment-content">
                                    <div class="comment-author">
                                        <?php echo $c_name; ?>
                                        <div style="display: flex; align-items: center; gap: 10px;">
                                            <span class="comment-date"><?php echo $c_date; ?></span>
                                            
                                            <?php if ($is_author || (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $comment['USER_ID'])): ?>
                                                <a href="javascript:void(0);" onclick="deleteComment(<?php echo $comment['COMMENT_ID']; ?>)" style="color: #e74c3c; font-size: 0.9rem; text-decoration: none; padding-left: 10px; border-left: 1px solid var(--border);" title="Delete Comment">🗑️</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <?php if($c_rating > 0): ?>
                                        <div class="comment-stars">
                                            <?php echo str_repeat("★", $c_rating) . str_repeat("☆", 5 - $c_rating); ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="comment-text" style="margin-top: <?php echo $c_rating > 0 ? '5px' : '10px'; ?>;">
                                        <?php echo nl2br(htmlspecialchars($comment['COMMENT_TEXT'])); ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: var(--text-muted); font-style: italic; margin-bottom: 30px;">Be the first to share your thoughts!</p>
                    <?php endif; ?>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <div style="margin-top: 40px; background: var(--light); padding: 25px; border-radius: 12px; border: 1px solid var(--border);">
                            <form onsubmit="submitComment(event, <?php echo $requested_id; ?>)">
                                <textarea id="commentText" rows="4" placeholder="How did it turn out?" required style="width: 100%; padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 15px; resize: vertical;"></textarea>
                                <button type="submit" id="commentSubmitBtn" class="btn-main">Post Review</button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>
            </section>

            <aside>
                <div style="background: var(--white); padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px var(--shadow); border: 1px solid var(--border); position: sticky; top: 100px;">
                    <h3 style="color: var(--dark); font-size: 1.5rem; margin-bottom: 20px; padding-bottom: 10px; border-bottom: 2px solid var(--border);">Ingredients</h3>
                    <div style="padding: 0;">
                        <?php foreach ($ingredients_array as $ingredient): ?>
                            <div class="ingredient-item">
                                <?php echo htmlspecialchars($ingredient); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </aside>

        </div>
    </main>
    <div id="reportModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(0,0,0,0.6); z-index: 9999; justify-content: center; align-items: center; backdrop-filter: blur(5px);">
        <div style="background: var(--white); padding: 30px; border-radius: 15px; width: 90%; max-width: 450px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); border: 1px solid var(--border);">
            <h3 style="color: var(--dark); margin-bottom: 15px;">🚩 Report this Recipe</h3>
            <p style="color: var(--text-muted); font-size: 0.95rem; margin-bottom: 20px;">Please tell the author what needs to be fixed or why this recipe is incorrect.</p>
            
            <form onsubmit="submitCustomReport(event)">
                <input type="hidden" id="reportRecipeId">
                <textarea id="reportReason" rows="4" required placeholder="Example: Step 3 is missing an ingredient..." style="width: 100%; padding: 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 20px; font-family: inherit; background: var(--light) !important; color: var(--dark) !important; resize: vertical;"></textarea>
                
                <div style="display: flex; justify-content: flex-end; gap: 15px;">
                    <button type="button" onclick="closeReportModal()" style="padding: 10px 20px; border-radius: 8px; border: 1px solid var(--border); background: transparent; color: var(--text-muted); cursor: pointer; font-weight: 600;">Cancel</button>
                    <button type="submit" class="btn-main" style="padding: 10px 20px;">Submit Report</button>
                </div>
            </form>
        </div>
    </div>

<?php include 'footer.php'; ?>
<?php
$query = isset($_GET['q']) ? trim($_GET['q']) : '';

if (empty($query)) {
    exit;
}

require_once 'db.php';

$sql = "SELECT RECIPE_ID, TITLE, CATEGORY, IMAGE_URL 
        FROM RECIPES 
        WHERE TITLE LIKE ? OR CATEGORY LIKE ?";

$search_term = "%" . $query . "%";
$result = run_query($sql, [$search_term, $search_term]);

$results = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $results[] = $row;
    }
}

if (count($results) > 0) {
    
    $display_limit = 5;
    $count = 0;

    foreach ($results as $recipe) {
        if ($count >= $display_limit) break;

        $id = htmlspecialchars($recipe['RECIPE_ID']);
        $display_title = htmlspecialchars($recipe['TITLE']);
        $display_category = !empty($recipe['CATEGORY']) ? htmlspecialchars(str_replace('_', ' ', $recipe['CATEGORY'])) : 'Uncategorized';
        $img = !empty($recipe['IMAGE_URL']) ? htmlspecialchars($recipe['IMAGE_URL']) : 'https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=100';

        echo '
        <a href="recipe.php?id=' . $id . '" class="search-result-item">
            <img src="' . $img . '" alt="' . $display_title . '" class="search-result-img">
            <div>
                <h4 class="search-result-title">' . $display_title . '</h4>
                <span class="search-result-category">' . $display_category . '</span>
            </div>
        </a>';
        
        $count++;
    }

    if (count($results) > $display_limit) {
        $remaining = count($results) - $display_limit;
        echo '<div class="search-result-more">+ ' . $remaining . ' more recipes found</div>';
    }

} else {
    echo '<div class="search-result-empty">No recipes found matching "' . htmlspecialchars($query) . '".</div>';
}
?>
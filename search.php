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
        <a href="recipe.php?id=' . $id . '" style="display: flex; align-items: center; padding: 12px 20px; border-bottom: 1px solid var(--border); text-decoration: none; transition: background 0.2s;" onmouseover="this.style.background=\'var(--light)\'" onmouseout="this.style.background=\'transparent\'">
            <img src="' . $img . '" alt="' . $display_title . '" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px; margin-right: 15px;">
            <div>
                <h4 style="margin: 0; font-size: 1rem; color: var(--dark);">' . $display_title . '</h4>
                <span style="font-size: 0.75rem; color: var(--primary); font-weight: bold; text-transform: uppercase;">' . $display_category . '</span>
            </div>
        </a>';
        
        $count++;
    }

    if (count($results) > $display_limit) {
        $remaining = count($results) - $display_limit;
        echo '<div style="padding: 12px; text-align: center; font-size: 0.85rem; color: var(--text-muted); background: var(--light); border-top: 1px solid var(--border); font-weight: 600;">+ ' . $remaining . ' more recipes found</div>';
    }

} else {
    echo '<div style="padding: 20px; text-align: center; color: var(--text-muted); font-style: italic;">
            No recipes found matching "' . htmlspecialchars($query) . '".
          </div>';
}
?>
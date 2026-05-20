<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit();
}

require_once 'db.php';

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $country = trim($_POST['country']);
    $prep_time = (int)trim($_POST['prep_time']);
    $user_id = $_SESSION['user_id'];

    $ingredients_raw = isset($_POST['ingredients']) ? $_POST['ingredients'] : [];
    $instructions_raw = isset($_POST['instructions']) ? $_POST['instructions'] : [];
    
    if (!is_array($ingredients_raw)) $ingredients_raw = [$ingredients_raw];
    if (!is_array($instructions_raw)) $instructions_raw = [$instructions_raw];

    $ingredients = implode("||", array_filter(array_map('trim', $ingredients_raw)));
    $instructions = implode("||", array_filter(array_map('trim', $instructions_raw)));

    $final_photo_path = 'https://images.unsplash.com/photo-1495521821757-a1efb6729352?w=800'; 
    if (isset($_FILES['recipe_photo']) && $_FILES['recipe_photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true); 
        
        $file_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", basename($_FILES['recipe_photo']['name']));
        $target_file = $upload_dir . $file_name;
        
        $file_extension = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
        if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
            if (move_uploaded_file($_FILES['recipe_photo']['tmp_name'], $target_file)) {
                $final_photo_path = $target_file;
            }
        }
    }

    if (empty($title) || empty($category) || empty($country) || empty($ingredients) || empty($instructions)) {
        $error_message = 'Please fill in all required fields.';
    } else {
        $sql = "INSERT INTO RECIPES (TITLE, CATEGORY, COUNTRY, PREP_TIME, IMAGE_URL, INGREDIENTS, INSTRUCTIONS, USER_ID) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $params = [$title, $category, $country, $prep_time > 0 ? $prep_time : 0, $final_photo_path, $ingredients, $instructions, $user_id];

        if (run_query($sql, $params)) {
            $success_message = 'Recipe published successfully! Redirecting...';
            header("refresh:2;url=profile.php?view=recipes"); 
        } else {
            $error_message = 'Database Error: Could not save recipe.';
        }
    }
}

include 'header.php'; 
?>

    <main class="page-container">
        <div class="container">
            <div class="form-box" style="max-width: 800px; margin: 0 auto;">
                <div class="form-heading">
                    <h1>Share Your Recipe</h1>
                </div>

                <?php if (!empty($error_message)): ?>
                    <div class="error-message">❌ <?php echo $error_message; ?></div>
                <?php endif; ?>

                <?php if (!empty($success_message)): ?>
                    <div class="success-message">✅ <?php echo $success_message; ?></div>
                <?php else: ?>

                    <form action="add_recipe.php" method="POST" enctype="multipart/form-data">
                        
                        <div class="form-grid-2">
                            <div class="form-field">
                                <label>Recipe Title *</label>
                                <input type="text" name="title" required class="dynamic-input">
                            </div>
                            <div class="form-field">
                                <label>Food Type *</label>
                                <select name="category" required class="dynamic-input">
                                    <option value="" disabled selected>Select...</option>
                                    <option value="breakfast">Breakfast</option>
                                    <option value="main_course">Main Course</option>
                                    <option value="vegan">Vegan</option>
                                    <option value="dessert">Dessert</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-grid-2">
                            <div class="form-field">
                                <label>Cuisine Region *</label>
                                <select name="country" required class="dynamic-input">
                                    <option value="global" selected>Global</option>
                                    <option value="iraq">Iraqi 🇮🇶</option>
                                    <option value="turkey">Turkish 🇹🇷</option>
                                    <option value="egypt">Egyptian 🇪🇬</option>
                                </select>
                            </div>
                            <div class="form-field">
                                <label>Prep Time (Mins)</label>
                                <input type="number" name="prep_time" class="dynamic-input">
                            </div>
                        </div>

                        <div class="form-field">
                            <label>Recipe Photo</label>
                            <div class="file-upload-wrapper">
                                <input type="file" name="recipe_photo" id="recipe_photo" accept="image/*" class="file-upload-input">
                                <label for="recipe_photo" class="file-upload-label">
                                    <span style="font-size: 2.5rem; margin-bottom: 5px; display: block;">📸</span>
                                    <span id="file-name-display">Click to browse or drag an image here</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-field">
                            <label>Ingredients *</label>
                            <div id="ingredients-wrapper">
                                <input type="text" name="ingredients[]" placeholder="e.g., 1/2 tsp Salt" required class="dynamic-input">
                            </div>
                            <button type="button" class="add-btn-small" onclick="addField('ingredients-wrapper', 'ingredients[]', 'e.g., 2 Cups Flour')">+ Add Another Ingredient</button>
                        </div>

                        <div class="form-field">
                            <label>Steps/Instructions *</label>
                            <div id="instructions-wrapper">
                                <textarea name="instructions[]" rows="2" placeholder="e.g., Mix the flour and eggs." required class="dynamic-input" style="resize: vertical;"></textarea>
                            </div>
                            <button type="button" class="add-btn-small" onclick="addTextarea('instructions-wrapper', 'instructions[]', 'e.g., Bake for 20 minutes.')">+ Add Next Step</button>
                        </div>

                        <div style="text-align: right;">
                            <button type="submit" class="btn-main" style="padding: 15px 40px; font-size: 1.1rem;">Publish Recipe 🚀</button>
                        </div>
                    </form>

                <?php endif; ?>
            </div>
        </main>

    <script src="add-recipe.js?v=5.0"></script>

<?php include 'footer.php'; ?>
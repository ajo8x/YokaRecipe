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
$user_id = $_SESSION['user_id'];

$recipe_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($recipe_id === 0) {
    header("Location: profile.php?view=recipes");
    exit();
}

$fetch_sql = "SELECT * FROM RECIPES WHERE RECIPE_ID = ? AND USER_ID = ?";
$fetch_result = run_query($fetch_sql, [$recipe_id, $user_id]);

if (!$fetch_result || $fetch_result->num_rows === 0) {
    header("Location: profile.php?view=recipes");
    exit();
}

$current_recipe = $fetch_result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $country = trim($_POST['country']);
    $prep_time = (int)trim($_POST['prep_time']);

    $ingredients_raw = isset($_POST['ingredients']) ? $_POST['ingredients'] : [];
    $instructions_raw = isset($_POST['instructions']) ? $_POST['instructions'] : [];
    
    if (!is_array($ingredients_raw)) $ingredients_raw = [$ingredients_raw];
    if (!is_array($instructions_raw)) $instructions_raw = [$instructions_raw];

    $ingredients = implode("||", array_filter(array_map('trim', $ingredients_raw)));
    $instructions = implode("||", array_filter(array_map('trim', $instructions_raw)));

    $final_photo_path = $current_recipe['IMAGE_URL']; 
    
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
        $update_sql = "UPDATE RECIPES SET TITLE = ?, CATEGORY = ?, COUNTRY = ?, PREP_TIME = ?, IMAGE_URL = ?, INGREDIENTS = ?, INSTRUCTIONS = ? WHERE RECIPE_ID = ? AND USER_ID = ?";
        $params = [$title, $category, $country, $prep_time > 0 ? $prep_time : 0, $final_photo_path, $ingredients, $instructions, $recipe_id, $user_id];

        if (run_query($update_sql, $params)) {
            $success_message = 'Recipe updated successfully! Redirecting...';
            
            $current_recipe['TITLE'] = $title;
            $current_recipe['CATEGORY'] = $category;
            $current_recipe['COUNTRY'] = $country;
            $current_recipe['PREP_TIME'] = $prep_time;
            $current_recipe['IMAGE_URL'] = $final_photo_path;
            $current_recipe['INGREDIENTS'] = $ingredients;
            $current_recipe['INSTRUCTIONS'] = $instructions;

            header("refresh:2;url=recipe.php?id=" . $recipe_id); 
        } else {
            $error_message = 'Database Error: Could not update recipe.';
        }
    }
}

$existing_ingredients = strpos($current_recipe['INGREDIENTS'], '||') !== false ? explode('||', $current_recipe['INGREDIENTS']) : explode(',', $current_recipe['INGREDIENTS']);
$existing_instructions = strpos($current_recipe['INSTRUCTIONS'], '||') !== false ? explode('||', $current_recipe['INSTRUCTIONS']) : explode('.', $current_recipe['INSTRUCTIONS']);

$existing_ingredients = array_filter(array_map('trim', $existing_ingredients));
$existing_instructions = array_filter(array_map('trim', $existing_instructions));

include 'header.php'; 
?>

    <style>
        .dynamic-input { width: 100%; padding: 12px 15px; border-radius: 8px; border: 1px solid var(--border); margin-bottom: 10px; font-family: inherit; }
        .add-btn-small { background: transparent; color: var(--primary); border: 2px dashed var(--primary); padding: 8px 15px; border-radius: 8px; cursor: pointer; font-weight: 600; width: 100%; transition: 0.2s; margin-bottom: 5px; }
        .add-btn-small:hover { background: rgba(93,1,1,0.05); }
        
        .file-upload-wrapper { position: relative; width: 100%; height: 140px; border: 2px dashed var(--border); border-radius: 8px; background: var(--light); transition: 0.3s; text-align: center; display: flex; align-items: center; justify-content: center; overflow: hidden; cursor: pointer; }
        .file-upload-wrapper:hover { border-color: var(--primary); background: rgba(93,1,1,0.02); }
        .file-upload-input { position: absolute; left: 0; top: 0; height: 100%; width: 100%; opacity: 0; cursor: pointer; z-index: 10; }
        .file-upload-label { color: var(--text-muted); font-weight: 600; pointer-events: none; }
    </style>

    <main class="container" style="padding: 120px 20px 80px; min-height: 80vh;">
        <div class="form-box" style="max-width: 800px; margin: 0 auto;">
            <div style="text-align: center; margin-bottom: 40px;">
                <h1 style="color: var(--dark); font-size: 2.5rem;">Edit Recipe</h1>
                <p style="color: var(--text-muted);"><a href="recipe.php?id=<?php echo $recipe_id; ?>" style="color: var(--primary); text-decoration: none;">&larr; Back to Recipe</a></p>
            </div>

            <?php if (!empty($error_message)): ?>
                <div style="background: #ff7675; color: white; padding: 15px; border-radius: 8px; margin-bottom: 25px;">❌ <?php echo $error_message; ?></div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div style="background: #00b894; color: white; padding: 15px; border-radius: 8px; margin-bottom: 25px;">✅ <?php echo $success_message; ?></div>
            <?php endif; ?>

            <form action="edit_recipe.php?id=<?php echo $recipe_id; ?>" method="POST" enctype="multipart/form-data">
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Recipe Title *</label>
                        <input type="text" name="title" value="<?php echo htmlspecialchars($current_recipe['TITLE']); ?>" required class="dynamic-input">
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Food Type *</label>
                        <select name="category" required class="dynamic-input" style="background: var(--light);">
                            <option value="breakfast" <?php if($current_recipe['CATEGORY'] == 'breakfast') echo 'selected'; ?>>Breakfast</option>
                            <option value="main_course" <?php if($current_recipe['CATEGORY'] == 'main_course') echo 'selected'; ?>>Main Course</option>
                            <option value="vegan" <?php if($current_recipe['CATEGORY'] == 'vegan') echo 'selected'; ?>>Vegan</option>
                            <option value="dessert" <?php if($current_recipe['CATEGORY'] == 'dessert') echo 'selected'; ?>>Dessert</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 25px;">
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Cuisine Region *</label>
                        <select name="country" required class="dynamic-input" style="background: var(--light);">
                            <option value="global" <?php if($current_recipe['COUNTRY'] == 'global') echo 'selected'; ?>>Global</option>
                            <option value="iraq" <?php if($current_recipe['COUNTRY'] == 'iraq') echo 'selected'; ?>>Iraqi 🇮🇶</option>
                            <option value="turkey" <?php if($current_recipe['COUNTRY'] == 'turkey') echo 'selected'; ?>>Turkish 🇹🇷</option>
                            <option value="egypt" <?php if($current_recipe['COUNTRY'] == 'egypt') echo 'selected'; ?>>Egyptian 🇪🇬</option>
                        </select>
                    </div>
                    <div>
                        <label style="display: block; font-weight: 600; margin-bottom: 8px;">Prep Time (Mins)</label>
                        <input type="number" name="prep_time" value="<?php echo (int)$current_recipe['PREP_TIME']; ?>" class="dynamic-input">
                    </div>
                </div>

                <div style="margin-bottom: 35px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">Update Recipe Photo</label>
                    <div class="file-upload-wrapper" <?php if(!empty($current_recipe['IMAGE_URL'])) echo 'style="background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)), url(\''.htmlspecialchars($current_recipe['IMAGE_URL']).'\') center/cover;"'; ?>>
                        <input type="file" name="recipe_photo" id="recipe_photo" accept="image/*" class="file-upload-input">
                        <label for="recipe_photo" class="file-upload-label">
                            <span style="font-size: 2.5rem; margin-bottom: 5px; display: block;">📸</span>
                            <span id="file-name-display">Upload new image (Leave blank to keep current)</span>
                        </label>
                    </div>
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">Ingredients *</label>
                    <div id="ingredients-wrapper">
                        <?php foreach($existing_ingredients as $ing): ?>
                            <input type="text" name="ingredients[]" value="<?php echo htmlspecialchars($ing); ?>" required class="dynamic-input">
                        <?php endforeach; ?>
                        <?php if(empty($existing_ingredients)): ?>
                            <input type="text" name="ingredients[]" placeholder="e.g., 1/2 tsp Salt" required class="dynamic-input">
                        <?php endif; ?>
                    </div>
                    <button type="button" class="add-btn-small" onclick="addField('ingredients-wrapper', 'ingredients[]', 'e.g., 2 Cups Flour')">+ Add Another Ingredient</button>
                </div>

                <div style="margin-bottom: 35px;">
                    <label style="display: block; font-weight: 600; margin-bottom: 8px;">Steps/Instructions *</label>
                    <div id="instructions-wrapper">
                        <?php foreach($existing_instructions as $inst): ?>
                            <textarea name="instructions[]" rows="2" required class="dynamic-input" style="resize: vertical;"><?php echo htmlspecialchars($inst); ?></textarea>
                        <?php endforeach; ?>
                        <?php if(empty($existing_instructions)): ?>
                            <textarea name="instructions[]" rows="2" placeholder="e.g., Mix the flour and eggs." required class="dynamic-input" style="resize: vertical;"></textarea>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="add-btn-small" onclick="addTextarea('instructions-wrapper', 'instructions[]', 'e.g., Bake for 20 minutes.')">+ Add Next Step</button>
                </div>

                <div style="text-align: right; display: flex; justify-content: space-between; align-items: center;">
                    <button type="button" onclick="deleteRecipe(<?php echo $recipe_id; ?>, 'profile.php?view=recipes')" class="btn-main" style="background: transparent; border: 2px solid #e74c3c; color: #e74c3c !important;">🗑️ Delete Recipe</button>
                    <button type="submit" class="btn-main" style="padding: 15px 40px; font-size: 1.1rem;">💾 Save Changes</button>
                </div>
            </form>

        </div>
    </main>

    <script>
        function addField(wrapperId, inputName, placeholder) {
            const wrapper = document.getElementById(wrapperId);
            const input = document.createElement('input');
            input.type = 'text'; input.name = inputName; input.placeholder = placeholder; input.required = true; input.className = 'dynamic-input';
            wrapper.appendChild(input);
        }
        function addTextarea(wrapperId, inputName, placeholder) {
            const wrapper = document.getElementById(wrapperId);
            const input = document.createElement('textarea');
            input.name = inputName; input.rows = 2; input.placeholder = placeholder; input.required = true; input.className = 'dynamic-input'; input.style.resize = 'vertical';
            wrapper.appendChild(input);
        }
        
        document.getElementById('recipe_photo').addEventListener('change', function() {
            if(this.files.length > 0) {
                document.getElementById('file-name-display').innerText = "Selected: " + this.files[0].name;
                document.getElementById('file-name-display').style.color = "var(--primary)";
            }
        });
    </script>

<?php include 'footer.php'; ?>
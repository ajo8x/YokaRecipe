<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($full_name) || empty($email) || empty($password) || empty($confirm_password)) {
        $error_message = 'Please fill in all fields.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error_message = 'Password must be at least 6 characters long.';
    } else {
        $check_sql = "SELECT COUNT(*) AS COUNT FROM USERS WHERE EMAIL = ?";
        $result = run_query($check_sql, [$email]);
        $row = $result->fetch_assoc();

        if ($row['COUNT'] > 0) {
            $error_message = 'An account with this email address already exists.';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $profile_photo = ''; 

            $insert_sql = "INSERT INTO USERS (FULL_NAME, EMAIL, PASSWORD_HASH, PROFILE_PHOTO) VALUES (?, ?, ?, ?)";
            $insert_params = [$full_name, $email, $hashed_password, $profile_photo];

            if (run_query($insert_sql, $insert_params)) {
                $success_message = 'Account created successfully! Redirecting to login...';
                header("refresh:2;url=login.php"); 
            } else {
                $error_message = 'Database Error: Could not create account.';
            }
        }
    }
}

include 'header.php'; 
?>

    <main class="container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 120px 20px 80px;">
        <div class="form-box" style="width: 100%; max-width: 500px; text-align: center;">
            <h1 style="color: var(--dark); margin-bottom: 10px; font-size: 2rem;">Join YoKaRecipe</h1>
            <p style="color: var(--text-muted); margin-bottom: 30px;">Create an account to share and discover amazing recipes.</p>

            <?php if (!empty($error_message)): ?>
                <div style="background: #ff7675; color: white; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div style="background: #00b894; color: white; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" style="text-align: left;">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">Full Name</label>
                    <input type="text" name="full_name" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border);">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">Email Address</label>
                    <input type="email" name="email" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border);">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">Password</label>
                    <input type="password" name="password" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border);">
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">Confirm Password</label>
                    <input type="password" name="confirm_password" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border);">
                </div>

                <button type="submit" class="btn-main" style="width: 100%; padding: 15px;">Create Account</button>
            </form>
            
            <div style="margin-top: 25px; border-top: 1px solid var(--border); padding-top: 20px;">
                <p style="color: var(--text-muted); font-size: 0.95rem;">Already have an account? <a href="login.php" style="color: var(--primary); font-weight: bold; text-decoration: none;">Log in here</a>.</p>
            </div>
        </div>
    </main>

<?php include 'footer.php'; ?>
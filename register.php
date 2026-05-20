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

    <main class="auth-page-container">
        <div class="form-box auth-form-wrapper-500">
            <h1 class="auth-form-title">Join YoKaRecipe</h1>
            <p class="auth-form-description">Create an account to share and discover amazing recipes.</p>

            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($success_message)): ?>
                <div class="success-message">
                    <?php echo $success_message; ?>
                </div>
            <?php endif; ?>

            <form action="register.php" method="POST" class="auth-form">
                <div class="auth-field-wrapper">
                    <label class="auth-field-label">Full Name</label>
                    <input type="text" name="full_name" required class="auth-field-input">
                </div>

                <div class="auth-field-wrapper">
                    <label class="auth-field-label">Email Address</label>
                    <input type="email" name="email" required class="auth-field-input">
                </div>

                <div class="auth-field-wrapper">
                    <label class="auth-field-label">Password</label>
                    <input type="password" name="password" required class="auth-field-input">
                </div>

                <div class="auth-field-wrapper">
                    <label class="auth-field-label">Confirm Password</label>
                    <input type="password" name="confirm_password" required class="auth-field-input">
                </div>

                <button type="submit" class="btn-main btn-full-width">Create Account</button>
            </form>
            
            <div class="auth-form-footer">
                <p class="auth-form-link">Already have an account? <a href="login.php" class="auth-link">Log in here</a>.</p>
            </div>
        </div>
    </main>

<?php include 'footer.php'; ?>
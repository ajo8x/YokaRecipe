<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_GET['action']) && $_GET['action'] == 'logout') {
    session_destroy();
    header("Location: index.php");
    exit();
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

require_once 'db.php';

$error_message = '';
$redirect_url = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
        $redirect_url = isset($_POST['redirect']) ? $_POST['redirect'] : 'index.php';
        
        if (empty($redirect_url) || !str_starts_with($redirect_url, '/')) {
            $redirect_url = 'index.php';
        }
        
    if (empty($email) || empty($password)) {
        $error_message = 'Please fill in all fields.';
    } else {
        $sql = "SELECT * FROM USERS WHERE EMAIL = ?";
        $result = run_query($sql, [$email]);

        if ($result && $result->num_rows > 0) {
            $user = $result->fetch_assoc();
            
            if (password_verify($password, $user['PASSWORD_HASH'])) {
                $_SESSION['user_id'] = $user['USER_ID'];
                $_SESSION['user_name'] = $user['FULL_NAME'];
                $_SESSION['user_email'] = $user['EMAIL'];
                $_SESSION['user_photo'] = !empty($user['PROFILE_PHOTO']) ? $user['PROFILE_PHOTO'] : '';
                
                header("Location: " . $redirect_url);
                exit();
            } else {
                $error_message = 'Incorrect password.';
            }
        } else {
            $error_message = 'No account found with that email address.';
        }
    }
}

include 'header.php'; 
?>

    <main class="auth-page-container">
        <div class="form-box auth-form-wrapper">
            <h1 class="auth-form-title">Welcome Back</h1>
            <p class="auth-form-description">Log in to save recipes and join the discussion.</p>

            <?php if (!empty($error_message)): ?>
                <div class="error-message">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" class="auth-form">
                <input type="hidden" name="redirect_url" value="<?php echo htmlspecialchars($redirect_url); ?>">

                <div class="auth-field-wrapper">
                    <label class="auth-field-label">Email Address</label>
                    <input type="email" name="email" required class="auth-field-input">
                </div>

                <div class="auth-field-wrapper">
                    <label class="auth-field-label">Password</label>
                    <input type="password" name="password" required class="auth-field-input">
                </div>

                <button type="submit" class="btn-main btn-full-width">Log In</button>
            </form>

            <div class="auth-form-footer">
                <p class="auth-form-link">Don't have an account? <a href="register.php" class="auth-link">Create one here</a>.</p>
            </div>
        </div>
    </main>

<?php include 'footer.php'; ?>
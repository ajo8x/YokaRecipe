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

    <main class="container" style="min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 120px 20px 80px;">
        <div class="form-box" style="width: 100%; max-width: 450px; text-align: center;">
            <h1 style="color: var(--dark); margin-bottom: 10px; font-size: 2rem;">Welcome Back</h1>
            <p style="color: var(--text-muted); margin-bottom: 30px;">Log in to save recipes and join the discussion.</p>

            <?php if (!empty($error_message)): ?>
                <div style="background: #ff7675; color: white; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                    <?php echo $error_message; ?>
                </div>
            <?php endif; ?>

            <form action="login.php" method="POST" style="text-align: left;">
                <input type="hidden" name="redirect_url" value="<?php echo htmlspecialchars($redirect_url); ?>">

                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">Email Address</label>
                    <input type="email" name="email" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border);">
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; color: var(--dark); font-weight: 600; margin-bottom: 8px;">Password</label>
                    <input type="password" name="password" required style="width: 100%; padding: 12px; border-radius: 8px; border: 1px solid var(--border);">
                </div>

                <button type="submit" class="btn-main" style="width: 100%; padding: 15px;">Log In</button>
            </form>

            <div style="margin-top: 25px; border-top: 1px solid var(--border); padding-top: 20px;">
                <p style="color: var(--text-muted); font-size: 0.95rem;">Don't have an account? <a href="register.php" style="color: var(--primary); font-weight: bold; text-decoration: none;">Create one here</a>.</p>
            </div>
        </div>
    </main>

<?php include 'footer.php'; ?>
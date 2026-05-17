<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');
require_once 'db.php';

$contentType = isset($_SERVER["CONTENT_TYPE"]) ? trim($_SERVER["CONTENT_TYPE"]) : '';
if (strpos($contentType, 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true);
} else {
    $data = $_POST;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'You must be logged in to perform this action.']);
    exit;
}

$user_id = $_SESSION['user_id'];
$action = isset($data['action']) ? $data['action'] : '';

switch ($action) {
    case 'add_comment':
        if (empty(trim($data['comment_text'])) || empty($data['recipe_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Comment text and recipe ID are required.']);
            exit;
        }
        $sql = "INSERT INTO COMMENTS (RECIPE_ID, USER_ID, COMMENT_TEXT) VALUES (?, ?, ?)";
        $params = [(int)$data['recipe_id'], $user_id, htmlspecialchars(trim($data['comment_text']))];
        if (run_query($sql, $params)) {
            echo json_encode(['status' => 'success', 'message' => 'Comment posted successfully!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database Error: Could not post comment.']);
        }
        break;

    case 'delete_comment':
        if (empty($data['comment_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Comment ID is required.']);
            exit;
        }
        $comment_id = (int)$data['comment_id'];
        $check_sql = "SELECT c.COMMENT_ID FROM COMMENTS c LEFT JOIN RECIPES r ON c.RECIPE_ID = r.RECIPE_ID WHERE c.COMMENT_ID = ? AND (c.USER_ID = ? OR r.USER_ID = ?)";
        $check_result = run_query($check_sql, [$comment_id, $user_id, $user_id]);
        if ($check_result && $check_result->num_rows > 0) {
            $delete_sql = "DELETE FROM COMMENTS WHERE COMMENT_ID = ?";
            if (run_query($delete_sql, [$comment_id])) {
                echo json_encode(['status' => 'success', 'message' => 'Comment deleted successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database Error: Could not delete comment.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Permission Denied: You cannot delete this comment.']);
        }
        break;

    case 'submit_rating':
        if (empty($data['recipe_id']) || empty($data['rating_value'])) {
            echo json_encode(['status' => 'error', 'message' => 'Recipe ID and rating value are required.']);
            exit;
        }
        $rating = (int)$data['rating_value'];
        if ($rating < 1 || $rating > 5) {
            echo json_encode(['status' => 'error', 'message' => 'Rating must be between 1 and 5.']);
            exit;
        }
        $check_sql = "SELECT RATING_ID FROM RATINGS WHERE USER_ID = ? AND RECIPE_ID = ?";
        $check_result = run_query($check_sql, [$user_id, (int)$data['recipe_id']]);
        if ($check_result && $check_result->num_rows > 0) {
            $sql = "UPDATE RATINGS SET RATING_VALUE = ? WHERE USER_ID = ? AND RECIPE_ID = ?";
            $params = [$rating, $user_id, (int)$data['recipe_id']];
        } else {
            $sql = "INSERT INTO RATINGS (RECIPE_ID, USER_ID, RATING_VALUE) VALUES (?, ?, ?)";
            $params = [(int)$data['recipe_id'], $user_id, $rating];
        }
        if (run_query($sql, $params)) {
            echo json_encode(['status' => 'success', 'message' => 'Thank you for rating this recipe!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database Error: Could not save rating.']);
        }
        break;

    case 'save_favorite':
        if (empty($data['recipe_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Recipe ID is required.']);
            exit;
        }
        $recipe_id = (int)$data['recipe_id'];
        $check_sql = "SELECT FAVORITE_ID FROM FAVORITES WHERE USER_ID = ? AND RECIPE_ID = ?";
        $check_result = run_query($check_sql, [$user_id, $recipe_id]);
        if ($check_result && $check_result->num_rows > 0) {
            $delete_sql = "DELETE FROM FAVORITES WHERE USER_ID = ? AND RECIPE_ID = ?";
            if (run_query($delete_sql, [$user_id, $recipe_id])) {
                echo json_encode(['status' => 'success', 'action' => 'removed']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database Error: Could not remove favorite.']);
            }
        } else {
            $insert_sql = "INSERT INTO FAVORITES (USER_ID, RECIPE_ID) VALUES (?, ?)";
            if (run_query($insert_sql, [$user_id, $recipe_id])) {
                echo json_encode(['status' => 'success', 'action' => 'added']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database Error: Could not save favorite.']);
            }
        }
        break;

    case 'report_recipe':
        if (empty($data['recipe_id']) || empty(trim($data['report_reason']))) {
            echo json_encode(['status' => 'error', 'message' => 'Recipe ID and reason are required.']);
            exit;
        }
        $sql = "INSERT INTO REPORTS (RECIPE_ID, USER_ID, REPORT_REASON) VALUES (?, ?, ?)";
        $params = [(int)$data['recipe_id'], $user_id, htmlspecialchars(trim($data['report_reason']))];
        if (run_query($sql, $params)) {
            echo json_encode(['status' => 'success', 'message' => 'Recipe reported. Our moderators will review it.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database Error: Could not submit report.']);
        }
        break;

    case 'update_profile':
        if (empty(trim($data['full_name'])) || empty(trim($data['email']))) {
            echo json_encode(['status' => 'error', 'message' => 'Name and email are required.']);
            exit;
        }
        $full_name = htmlspecialchars(trim($data['full_name']));
        $email = htmlspecialchars(trim($data['email']));
        $current_photo_sql = "SELECT PROFILE_PHOTO FROM USERS WHERE USER_ID = ?";
        $current_photo_res = run_query($current_photo_sql, [$user_id]);
        $current_photo_row = $current_photo_res->fetch_assoc();
        $final_photo_path = $current_photo_row['PROFILE_PHOTO'];

        if (isset($_FILES['profile_photo_file']) && $_FILES['profile_photo_file']['error'] === UPLOAD_ERR_OK) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }
            $file_tmp = $_FILES['profile_photo_file']['tmp_name'];
            $file_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "", basename($_FILES['profile_photo_file']['name']));
            $target_file = $upload_dir . $file_name;
            $file_extension = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            if (in_array($file_extension, ['jpg', 'jpeg', 'png', 'gif'])) {
                if (move_uploaded_file($file_tmp, $target_file)) {
                    $final_photo_path = $target_file;
                } else {
                    echo json_encode(['status' => 'error', 'message' => 'Server Error: Could not move uploaded file.']);
                    exit;
                }
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Invalid file type. Only JPG, PNG, and GIF allowed.']);
                exit;
            }
        }

        if (!empty($data['password'])) {
            $hashed_password = password_hash($data['password'], PASSWORD_DEFAULT);
            $sql = "UPDATE USERS SET FULL_NAME = ?, EMAIL = ?, PROFILE_PHOTO = ?, PASSWORD_HASH = ? WHERE USER_ID = ?";
            $params = [$full_name, $email, $final_photo_path, $hashed_password, $user_id];
        } else {
            $sql = "UPDATE USERS SET FULL_NAME = ?, EMAIL = ?, PROFILE_PHOTO = ? WHERE USER_ID = ?";
            $params = [$full_name, $email, $final_photo_path, $user_id];
        }

        if (run_query($sql, $params)) {
            $_SESSION['user_name'] = $full_name;
            if(!empty($final_photo_path)) {
                $_SESSION['user_photo'] = $final_photo_path;
            }
            echo json_encode(['status' => 'success', 'message' => 'Profile successfully updated!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database Error: Could not update profile.']);
        }
        break;

    case 'delete_recipe':
        if (empty($data['recipe_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Recipe ID is required.']);
            exit;
        }
        $recipe_id = (int)$data['recipe_id'];
        $check_sql = "SELECT RECIPE_ID FROM RECIPES WHERE RECIPE_ID = ? AND USER_ID = ?";
        $check_result = run_query($check_sql, [$recipe_id, $user_id]);
        if ($check_result && $check_result->num_rows > 0) {
            $delete_sql = "DELETE FROM RECIPES WHERE RECIPE_ID = ? AND USER_ID = ?";
            if (run_query($delete_sql, [$recipe_id, $user_id])) {
                echo json_encode(['status' => 'success', 'message' => 'Recipe deleted successfully.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database Error: Could not delete recipe.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Permission Denied: You do not own this recipe.']);
        }
        break;
  
    case 'dismiss_report':
        if (empty($data['report_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Report ID is required.']);
            exit;
        }
        $report_id = (int)$data['report_id'];
        
        $check_sql = "SELECT rep.REPORT_ID FROM REPORTS rep JOIN RECIPES r ON rep.RECIPE_ID = r.RECIPE_ID WHERE rep.REPORT_ID = ? AND r.USER_ID = ?";
        $check_res = run_query($check_sql, [$report_id, $user_id]);
        
        if ($check_res && $check_res->num_rows > 0) {
            $delete_sql = "DELETE FROM REPORTS WHERE REPORT_ID = ?";
            if (run_query($delete_sql, [$report_id])) {
                echo json_encode(['status' => 'success', 'message' => 'Report dismissed.']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Database Error: Could not dismiss.']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Permission Denied: You do not own this recipe.']);
        }
        break;

    default:
        echo json_encode(['status' => 'error', 'message' => 'Unknown action requested.']);
        break;
}
?>
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'db.php';

$reports_sql = "SELECT rep.REPORT_ID, rep.REPORT_REASON, rep.CREATED_AT, 
                       r.RECIPE_ID, r.TITLE, 
                       u.FULL_NAME AS REPORTER_NAME 
                FROM REPORTS rep 
                JOIN RECIPES r ON rep.RECIPE_ID = r.RECIPE_ID 
                JOIN USERS u ON rep.USER_ID = u.USER_ID 
                ORDER BY rep.CREATED_AT DESC";

$reports_result = run_query($reports_sql);
$reports = [];
if ($reports_result && $reports_result->num_rows > 0) {
    while ($row = $reports_result->fetch_assoc()) {
        $reports[] = $row;
    }
}

include 'header.php'; 
?>

<main class="container" style="padding: 120px 20px 80px; min-height: 80vh;">
    <div class="form-box" style="max-width: 1000px; margin: 0 auto;">
        
        <div style="text-align: center; margin-bottom: 40px;">
            <h1 style="color: var(--dark); font-size: 2.5rem;">🚨 Admin Reports</h1>
            <p style="color: var(--text-muted);">Review community flags and moderate recipes.</p>
        </div>

        <?php if(count($reports) > 0): ?>
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; text-align: left;">
                    <thead>
                        <tr style="background: var(--light); color: var(--dark); border-bottom: 2px solid var(--border);">
                            <th style="padding: 15px;">Reported Recipe</th>
                            <th style="padding: 15px;">Reason</th>
                            <th style="padding: 15px;">Reported By</th>
                            <th style="padding: 15px;">Date</th>
                            <th style="padding: 15px; text-align: right;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($reports as $report): ?>
                            <tr style="border-bottom: 1px solid var(--border);">
                                <td style="padding: 15px;">
                                    <a href="recipe.php?id=<?php echo $report['RECIPE_ID']; ?>" style="color: var(--primary); font-weight: bold; text-decoration: none;" target="_blank">
                                        <?php echo htmlspecialchars($report['TITLE']); ?> 🔗
                                    </a>
                                </td>
                                <td style="padding: 15px; color: #e74c3c; font-weight: 500;">
                                    "<?php echo htmlspecialchars($report['REPORT_REASON']); ?>"
                                </td>
                                <td style="padding: 15px; color: var(--text-muted);">
                                    <?php echo htmlspecialchars($report['REPORTER_NAME']); ?>
                                </td>
                                <td style="padding: 15px; color: var(--text-muted); font-size: 0.9rem;">
                                    <?php echo date("M j, Y", strtotime($report['CREATED_AT'])); ?>
                                </td>
                                <td style="padding: 15px; text-align: right;">
                                    <button onclick="dismissReport(<?php echo $report['REPORT_ID']; ?>)" style="background: var(--light); color: var(--dark); border: 1px solid var(--border); padding: 8px 12px; border-radius: 6px; cursor: pointer; margin-right: 5px;">Ignore</button>
                                    
                                    <button onclick="deleteRecipe(<?php echo $report['RECIPE_ID']; ?>)" style="background: #e74c3c; color: white; border: none; padding: 8px 12px; border-radius: 6px; cursor: pointer;">Delete Recipe</button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 50px; background: #e8f8f5; border-radius: 12px; border: 1px dashed #00b894;">
                <h3 style="color: #00b894; margin-bottom: 10px;">🎉 All Clear!</h3>
                <p style="color: var(--text-muted);">There are no pending reports to review. Great job community!</p>
            </div>
        <?php endif; ?>

    </div>
</main>

<script>
    function dismissReport(reportId) {
        if (confirm("Are you sure you want to dismiss this report?")) {
            sendAction({ action: 'dismiss_report', report_id: reportId })
                .then(res => {
                    if (res.status === 'success') {
                        location.reload(); 
                    } else {
                        alert(res.message);
                    }
                });
        }
    }
</script>

<?php include 'footer.php'; ?>
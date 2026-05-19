<?php
session_start();
if (!isset($_SESSION["User"])) {
    header("Location: ../auth/admin_login.php");
    exit();
}
require "../dbConn/conn.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Performance Analysis</title>
    <style>
        html, body { height: 100%; margin: 0; padding: 0; font-family: 'Segoe UI', Arial, sans-serif; }
        body {
            background-color: #000000;
            background-image: radial-gradient(circle at top right, rgba(0, 150, 70, 0.3) 0%, rgba(0, 0, 0, 1) 60%);
            background-size: cover; background-position: center; background-attachment: fixed; color: white;
        }
        .container {
            max-width: 1000px; margin: 40px auto; background: rgba(0, 0, 0, 0.65);
            border-radius: 16px; box-shadow: 0 4px 24px rgba(0, 255, 100, 0.1); padding: 32px;
            border: 1px solid rgba(0, 150, 70, 0.5);
        }
        h1, h2 { text-align: center; margin-bottom: 24px; color: #00b050; }
        .form-box {
            background: rgba(255, 255, 255, 0.05); padding: 20px; border-radius: 8px; margin-bottom: 40px;
            border: 1px solid rgba(0, 150, 70, 0.3);
        }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #ccc; }
        select, input[type="text"], textarea {
            width: 100%; padding: 10px; border: 1px solid #00b050; border-radius: 4px;
            background: rgba(0,0,0,0.5); color: white; box-sizing: border-box;
        }
        .stars-container { display: flex; gap: 10px; }
        .stars-container label { cursor: pointer; font-size: 1.5rem; color: #555; }
        .stars-container input[type="radio"] { display: none; }
        .stars-container input[type="radio"]:checked ~ label { color: #555; }
        .stars-container label:hover, .stars-container label:hover ~ label { color: #ffca28; }
        .stars-container input[type="radio"]:checked + label { color: #ffca28; }
        .stars-container input[type="radio"]:checked + label ~ label { color: #555; }
        /* CSS Trick for star rating: reverse order */
        .rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 5px; }
        .rating input { display: none; }
        .rating label { font-size: 2rem; color: #444; cursor: pointer; transition: color 0.2s; }
        .rating label:before { content: '★'; }
        .rating input:checked ~ label { color: #ffca28; }
        .rating label:hover, .rating label:hover ~ label { color: #ffca28; }

        button { padding: 10px 20px; background: #00b050; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-size: 1.1rem; margin-top: 10px; }
        button:hover { background: #008f40; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; margin-bottom: 20px; }
        th, td { padding: 12px; text-align: left; border-bottom: 1px solid rgba(255, 255, 255, 0.2); }
        th { background: rgba(0, 0, 0, 0.4); color: #00b050; }
        .star-color { color: #ffca28; }
        .nav-links { text-align: center; margin-top: 20px; }
        .nav-links a { color: #00b050; text-decoration: none; margin: 0 10px; }
        .nav-links a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <h1>Performance Analysis</h1>
    
    <div class="form-box">
        <h2>Award Project Stars</h2>
        <form action="performance_action.php" method="POST">
            <input type="hidden" name="action" value="add_stars">
            
            <div class="form-group">
                <label>Select Employee:</label>
                <select name="emp_email" required>
                    <option value="">-- Choose Employee --</option>
                    <?php
                    $emp_query = mysqli_query($conn, "SELECT Name, Email, Trainee_Discipline FROM trainee_data WHERE Status = 'Verified'");
                    while($row = mysqli_fetch_assoc($emp_query)) {
                        echo "<option value='" . htmlspecialchars($row['Email']) . "'>" . htmlspecialchars($row['Name']) . " (" . htmlspecialchars($row['Trainee_Discipline']) . ")</option>";
                    }
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label>Project Name / Achievement:</label>
                <input type="text" name="project_name" placeholder="e.g., Q3 Web Application Upgrade" required>
            </div>
            
            <div class="form-group">
                <label>Performance Rating (Stars):</label>
                <div class="rating">
                    <input type="radio" id="star5" name="stars" value="5" required/><label for="star5" title="5 stars"></label>
                    <input type="radio" id="star4" name="stars" value="4" /><label for="star4" title="4 stars"></label>
                    <input type="radio" id="star3" name="stars" value="3" /><label for="star3" title="3 stars"></label>
                    <input type="radio" id="star2" name="stars" value="2" /><label for="star2" title="2 stars"></label>
                    <input type="radio" id="star1" name="stars" value="1" /><label for="star1" title="1 star"></label>
                </div>
            </div>
            
            <div class="form-group">
                <label>Admin Comments (Optional):</label>
                <textarea name="comments" rows="3" placeholder="Great teamwork and leadership..."></textarea>
            </div>
            
            <button type="submit">Award Stars</button>
        </form>
    </div>

    <h2>Performance Leaderboard</h2>
    <table>
        <thead>
            <tr>
                <th>Employee Name</th>
                <th>Department</th>
                <th>Total Earned Stars</th>
                <th>Promotion Eligibility</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $leaderboard_query = mysqli_query($conn, "
                SELECT t.Name, t.Email, t.Trainee_Discipline, IFNULL(SUM(p.stars), 0) as total_stars
                FROM trainee_data t
                LEFT JOIN performance p ON t.Email = p.email_id
                WHERE t.Status = 'Verified'
                GROUP BY t.Email
                ORDER BY total_stars DESC
            ");
            
            if (mysqli_num_rows($leaderboard_query) > 0) {
                while($row = mysqli_fetch_assoc($leaderboard_query)) {
                    $total = $row['total_stars'];
                    $status = "Developing";
                    $status_color = "#ccc";
                    if ($total >= 15) { $status = "Ready for Promotion"; $status_color = "#41f1b6"; }
                    elseif ($total >= 10) { $status = "Highly Performing"; $status_color = "#2196f3"; }
                    elseif ($total >= 5) { $status = "On Track"; $status_color = "#ffeb3b"; }

                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Trainee_Discipline']) . "</td>";
                    echo "<td style='font-size: 1.2rem; font-weight: bold;'><span class='star-color'>★</span> " . $total . "</td>";
                    echo "<td style='color: " . $status_color . "; font-weight: bold;'>" . $status . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>No data available.</td></tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="nav-links">
        <a href="../admin/dashboard.php">Back to Dashboard</a>
    </div>
</div>
</body>
</html>

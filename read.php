<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "balagbag";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize search values
$searchLRN = "";
$searchBirth = "";
$sql = "SELECT * FROM student_grades";

// If admin, they can see all records or search
if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
    if (isset($_GET['lrn'], $_GET['birthdate']) && $_GET['lrn'] != "" && $_GET['birthdate'] != "") {
        $searchLRN = $conn->real_escape_string($_GET['lrn']);
        $searchBirth = $conn->real_escape_string($_GET['birthdate']);
        $sql = "SELECT * FROM student_grades WHERE LRN = '$searchLRN' AND BIRTH_DATE = '$searchBirth'";
    }
} else {
    // For normal users: only search by LRN & birthday
    if (isset($_GET['lrn'], $_GET['birthdate']) && $_GET['lrn'] != "" && $_GET['birthdate'] != "") {
        $searchLRN = $conn->real_escape_string($_GET['lrn']);
        $searchBirth = $conn->real_escape_string($_GET['birthdate']);
        $sql = "SELECT * FROM student_grades WHERE LRN = '$searchLRN' AND BIRTH_DATE = '$searchBirth'";
    } else {
        // Hide all records if no search
        $sql = "SELECT * FROM student_grades WHERE 0";
    }
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Babag SHS - Student Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to right, #eef2f7, #f8fbff);
            font-family: 'Segoe UI', sans-serif;
        }
        .header {
            background: linear-gradient(135deg, #0d6efd, #003c8f);
            color: white;
            padding: 25px 0;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .header img { border-radius: 50%; }
        .header-title { font-size: 22px; font-weight: 600; }
        .header-sub { font-size: 13px; opacity: 0.85; }
        .main-card { background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.08); padding: 25px; margin-top: 30px; }
        .search-box input { border-radius: 30px; padding-left: 20px; }
        .search-box button { border-radius: 30px; padding: 8px 25px; }
        table th { font-size: 12px; position: sticky; top: 0; background: #0d6efd !important; color: white; white-space: nowrap; }
        table td { font-size: 12px; }
        tbody tr:hover { background: #f1f6ff; transition: 0.2s; }
        .info-bar { background: #e9f2ff; padding: 10px 15px; border-radius: 10px; font-size: 13px; margin-bottom: 15px; }
        .btn-back { border-radius: 25px; padding: 8px 20px; }
        .shi{
        
    text-decoration: none;
    color: white;
    background: blue;
width: 100px;    
border-radius: 15px;
display: flex;
    justify-content: center;
    align-items: center;
    font-style: bold;
    height: 30px;
    border: 1px solid white;
}
        
    </style>
</head>
<body>

<div class="header">
    <div class="container d-flex align-items-center">
        <img src="gg.png" width="65" class="me-3">
        <div>
            <div class="header-title">Babag Senior High School</div>
            <div class="header-sub">Student Academic Records System</div>
            <br>
            <a href="index.php" class="shi" >Home</a>
        </div>
    </div>
</div>

<div class="container">

    <div class="main-card">

        <h4 class="text-center fw-bold mb-3">📚 Student Records</h4>

        <!-- SEARCH -->
        <form method="get" class="search-box mb-3">
            <div class="d-flex gap-2">
                <input type="text" name="lrn" class="form-control shadow-sm"
                    placeholder="Enter LRN" value="<?= htmlspecialchars($searchLRN) ?>" required>
                <input type="text" name="birthdate" class="form-control shadow-sm"
                    value="<?= htmlspecialchars($searchBirth) ?>" required placeholder="Enter Birthday">
                <button class="btn btn-primary shadow-sm">Search</button>
            </div>
        </form>

        <?php if(isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true): ?>
            <!-- INFO BAR -->
            <div class="info-bar">
                📊 Total Records: <strong><?= $result->num_rows; ?></strong>
            </div>

            <!-- TABLE -->
            <div class="table-responsive" style="max-height: 500px;">
                <table class="table table-bordered text-center align-middle">
                    <thead>
                        <tr>
                            <th>LRN</th><th>Last Name</th><th>First Name</th><th>M.I</th><th>Birthdate</th>
                            <th>OC</th><th>Avg</th><th>Remarks</th>
                            <th>KOM</th><th>Avg</th><th>Remarks</th>
                            <th>21st</th><th>Avg</th><th>Remarks</th>
                            <th>GM</th><th>Avg</th><th>Remarks</th>
                            <th>ELS</th><th>Avg</th><th>Remarks</th>
                            <th>PE</th><th>Avg</th><th>Remarks</th>
                            <th>Intro</th><th>Avg</th><th>Remarks</th>
                            <th>PR</th><th>Avg</th><th>Remarks</th>
                            <th>COM</th><th>Avg</th><th>Remarks</th>
                            <th>Section</th><th>Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if($result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $row['LRN']; ?></td>
                                    <td><?= $row['LN']; ?></td>
                                    <td><?= $row['FN']; ?></td>
                                    <td><?= $row['MD']; ?></td>
                                    <td><?= $row['BIRTH_DATE']; ?></td>
                                    <td><?= $row['OC']; ?></td><td><?= $row['OC_AVE']; ?></td><td><?= $row['OC_RE']; ?></td>
                                    <td><?= $row['KOM']; ?></td><td><?= $row['KOM_AVE']; ?></td><td><?= $row['KOM_RE']; ?></td>
                                    <td><?= $row['21ST']; ?></td><td><?= $row['21ST_AVE']; ?></td><td><?= $row['21ST_RE']; ?></td>
                                    <td><?= $row['GM']; ?></td><td><?= $row['GM_AVE']; ?></td><td><?= $row['GM_RE']; ?></td>
                                    <td><?= $row['ELS']; ?></td><td><?= $row['ELS_AVE']; ?></td><td><?= $row['ELS_RE']; ?></td>
                                    <td><?= $row['PE1']; ?></td><td><?= $row['PE_AVE']; ?></td><td><?= $row['PE_RE']; ?></td>
                                    <td><?= $row['INTRO']; ?></td><td><?= $row['INTRO_AVE']; ?></td><td><?= $row['INTRO_RE']; ?></td>
                                    <td><?= $row['PR']; ?></td><td><?= $row['PR_AVE']; ?></td><td><?= $row['PR_RE']; ?></td>
                                    <td><?= $row['COM']; ?></td><td><?= $row['COM_AVE']; ?></td><td><?= $row['COM_RE']; ?></td>
                                    <td><?= $row['SECTION']; ?></td><td><?= $row['GRADE']; ?></td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="35" class="text-muted">No records found</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center">🔒 Only search results are visible to users.</p>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="admin.php" class="btn btn-outline-primary btn-back">⬅ Back</a>
        </div>

    </div>
</div>

</body>
</html>
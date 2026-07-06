<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "balagbag";

// Database connection
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Initialize search values
$searchLRN = $_GET['lrn'] ?? '';
$searchBirth = $_GET['birthdate'] ?? '';

// Only query the database if both LRN and Birthdate are provided
$result = null;
if ($searchLRN !== '' && $searchBirth !== '') {
    $searchLRN_safe = $conn->real_escape_string($searchLRN);
    $searchBirth_safe = $conn->real_escape_string($searchBirth);

    $sql = "SELECT * FROM student_grades WHERE LRN = '$searchLRN_safe' AND BIRTH_DATE = '$searchBirth_safe'";
    $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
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
        
        .main-card { 
            background: rgba(255,255,255,0.95); 
            backdrop-filter: blur(10px); 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.08); 
            padding: 25px; 
            margin-top: 30px; 
        }
        .search-box input { border-radius: 30px; padding-left: 20px; }
        .search-box button { border-radius: 30px; padding: 8px 25px; }
        .btn-back { border-radius: 25px; padding: 8px 20px; }

        /* Grade Slip Custom Styling to replicate image layout */
        .grade-slip-container {
            max-width: 750px;
            margin: 40px auto;
            background: #ffffff;
            border: 2px solid #000000;
            padding: 30px;
            box-shadow: 0 0 20px rgba(0,0,0,0.05);
            color: #000000;
        }
        .slip-header {
            text-align: center;
            font-family: 'Times New Roman', Times, serif;
            margin-bottom: 20px;
        }
        .slip-header h2 {
            font-weight: bold;
            font-size: 24px;
            margin-bottom: 2px;
            text-transform: uppercase;
        }
        .slip-header h3 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 2px;
        }
        .slip-header h4 {
            font-size: 16px;
            font-weight: bold;
        }
        
        /* Metadata Grid Table */
        .table-meta {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            font-family: Arial, sans-serif;
        }
        .table-meta td {
            border: 1px solid #000000;
            padding: 6px 10px;
            font-size: 13px;
            vertical-align: middle;
        }
        .label-cell {
            font-weight: bold;
            width: 15%;
            font-size: 11px !important;
        }
        .value-cell {
            font-weight: bold;
            text-transform: uppercase;
        }

        /* Subjects and Grades Table */
        .table-grades {
            width: 100%;
            border-collapse: collapse;
            font-family: Arial, sans-serif;
        }
        .table-grades th {
            border: 1px solid #000000;
            padding: 10px;
            font-weight: bold;
            font-size: 14px;
            text-transform: uppercase;
        }
        .table-grades th.col-subjects { background-color: #f2dddc; width: 55%; }
        .table-grades th.col-grades   { background-color: #dbe5f1; width: 20%; }
        .table-grades th.col-remarks  { background-color: #f2dddc; width: 25%; }
        
        .table-grades td {
            border: 1px solid #000000;
            padding: 8px 12px;
            font-size: 13px;
            font-weight: bold;
        }
        .subject-name {
            text-align: left;
            text-transform: uppercase;
        }
        .grade-value {
            text-align: center;
            color: #1e467a;
        }
        .remark-value {
            text-align: center;
            text-transform: uppercase;
        }
        .remark-passed {
            color: #1a4d2e;
        }
        .remark-failed {
            color: #8a0000;
        }
    </style>
</head>
<body>

<div class="header">
    <div class="container d-flex align-items-center">
        <img src="gg.png" width="65" class="me-3" alt="Logo">
        <div>
            <div class="header-title">Babag Senior High School</div>
            <div class="header-sub">Student Academic Records System</div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="main-card">

        <h4 class="text-center fw-bold mb-3">🔎 Search Students</h4>
        <p class="text-center text-muted mb-4">Enter LRN and Birthdate to view the record</p>

        <form method="get" class="search-box mb-4">
            <div class="d-flex gap-2">
                <input type="text" name="lrn" class="form-control shadow-sm"
                       placeholder="Search by LRN..." value="<?= htmlspecialchars($searchLRN) ?>" required>
                <input type="text" name="birthdate" class="form-control shadow-sm"
                       value="<?= htmlspecialchars($searchBirth) ?>" required placeholder="Enter Birthday">
                <button class="btn btn-primary shadow-sm">Search</button>
            </div>
        </form>

        <?php if ($result !== null): ?>
            <?php if ($result->num_rows > 0): ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    
                    <div class="grade-slip-container">
                        
                        <div class="slip-header">
                            <h2>Grade Slip</h2>
                            <h3>First Semester - Quarter 1</h3>
                            <h4>SY 2025-2026</h4>
                        </div>

                        <table class="table-meta">
                            <tr>
                                <td class="label-cell">NAME:</td>
                                <td class="value-cell" colspan="3">
                                    <?= htmlspecialchars($row['LN'] . ', ' . $row['FN'] . ' ' . $row['MD']); ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-cell">TRACK/ STRAND:</td>
                                <td class="value-cell" style="width: 45%; font-size: 11px; line-height: 1.2;">
                                    TECHNICAL-VOCATIONAL-LIVELIHOOD / INFORMATION AND COMMUNICATION TECHNOLOGY
                                </td>
                                <td class="label-cell" style="width: 10%;">LRN:</td>
                                <td class="value-cell" style="width: 30%;"><?= htmlspecialchars($row['LRN']); ?></td>
                            </tr>
                            <tr>
                                <td class="label-cell">SPECIALIZATION:</td>
                                <td class="value-cell">COMPUTER PROGRAMMING</td>
                                <td class="label-cell">YR & SEC:</td>
                                <td class="value-cell"><?= htmlspecialchars($row['GRADE'] . ' - ' . $row['SECTION']); ?></td>
                            </tr>
                        </table>

                        <table class="table-grades">
                            <thead>
                                <tr>
                                    <th class="col-subjects">Subjects</th>
                                    <th class="col-grades">Grades</th>
                                    <th class="col-remarks">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="subject-name">Oral Communication</td>
                                    <td class="grade-value"><?= htmlspecialchars($row['OC']); ?></td>
                                    <td class="remark-value <?= (strtoupper($row['OC_RE'])=='PASSED')?'remark-passed':'remark-failed'; ?>"><?= htmlspecialchars($row['OC_RE']); ?></td>
                                </tr>
                                <tr>
                                    <td class="subject-name">Komunikasyon at Pananaliksik sa Wika at Kulturang Pilipino</td>
                                    <td class="grade-value"><?= htmlspecialchars($row['KOM']); ?></td>
                                    <td class="remark-value <?= (strtoupper($row['KOM_RE'])=='PASSED')?'remark-passed':'remark-failed'; ?>"><?= htmlspecialchars($row['KOM_RE']); ?></td>
                                </tr>
                                <tr>
                                    <td class="subject-name">21st Century Literature from the Philippines and the World</td>
                                    <td class="grade-value"><?= htmlspecialchars($row['21ST']); ?></td>
                                    <td class="remark-value <?= (strtoupper($row['21ST_RE'])=='PASSED')?'remark-passed':'remark-failed'; ?>"><?= htmlspecialchars($row['21ST_RE']); ?></td>
                                </tr>
                                <tr>
                                    <td class="subject-name">General Mathematics</td>
                                    <td class="grade-value"><?= htmlspecialchars($row['GM']); ?></td>
                                    <td class="remark-value <?= (strtoupper($row['GM_RE'])=='PASSED')?'remark-passed':'remark-failed'; ?>"><?= htmlspecialchars($row['GM_RE']); ?></td>
                                </tr>
                                <tr>
                                    <td class="subject-name">Earth and Life Sciences</td>
                                    <td class="grade-value"><?= htmlspecialchars($row['ELS']); ?></td>
                                    <td class="remark-value <?= (strtoupper($row['ELS_RE'])=='PASSED')?'remark-passed':'remark-failed'; ?>"><?= htmlspecialchars($row['ELS_RE']); ?></td>
                                </tr>
                                <tr>
                                    <td class="subject-name">Physical Education and Health 1</td>
                                    <td class="grade-value"><?= htmlspecialchars($row['PE1']); ?></td>
                                    <td class="remark-value <?= (strtoupper($row['PE_RE'])=='PASSED')?'remark-passed':'remark-failed'; ?>"><?= htmlspecialchars($row['PE_RE']); ?></td>
                                </tr>
                                <tr>
                                    <td class="subject-name">Introduction to the Philosophy of the Human Person</td>
                                    <td class="grade-value"><?= htmlspecialchars($row['INTRO']); ?></td>
                                    <td class="remark-value <?= (strtoupper($row['INTRO_RE'])=='PASSED')?'remark-passed':'remark-failed'; ?>"><?= htmlspecialchars($row['INTRO_RE']); ?></td>
                                </tr>
                                <tr>
                                    <td class="subject-name">Practical Research 1</td>
                                    <td class="grade-value"><?= htmlspecialchars($row['PR']); ?></td>
                                    <td class="remark-value <?= (strtoupper($row['PR_RE'])=='PASSED')?'remark-passed':'remark-failed'; ?>"><?= htmlspecialchars($row['PR_RE']); ?></td>
                                </tr>
                                <tr>
                                    <td class="subject-name">Computer Programming</td>
                                    <td class="grade-value"><?= htmlspecialchars($row['COM']); ?></td>
                                    <td class="remark-value <?= (strtoupper($row['COM_RE'])=='PASSED')?'remark-passed':'remark-failed'; ?>"><?= htmlspecialchars($row['COM_RE']); ?></td>
                                </tr>
                            </tbody>
                        </table>

                    </div>

                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center text-muted mt-4">❌ No record found for this LRN and Birthdate.</p>
            <?php endif; ?>
        <?php endif; ?>

        <div class="text-center mt-4">
            <a href="admin.php" class="btn btn-outline-primary btn-back">⬅ Back</a>
        </div>

    </div>
</div>

</body>
</html>
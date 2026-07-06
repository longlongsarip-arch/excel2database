<?php
require_once __DIR__ . '/SimpleXLSX.php';
use Shuchkin\SimpleXLSX;

$host = "localhost";
$user = "root";
$pass = "";
$db   = "balagbag";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";

if (isset($_POST['submit'])) {

    if ($xlsx = SimpleXLSX::parse($_FILES['excel']['tmp_name'])) {

        foreach ($xlsx->rows() as $key => $row) {

            if ($key == 0) continue;

            $LRN = $conn->real_escape_string($row[0]);
            $LN = $conn->real_escape_string($row[1]);
            $FN = $conn->real_escape_string($row[2]);
            $MD = $conn->real_escape_string($row[3]);
            $BIRTH_DATE = $conn->real_escape_string($row[4]);

            $OC = $row[5]; $OC1 = $row[6]; $OC_AVE = $row[7]; $OC_RE = $row[8];
            $KOM = $row[9]; $KOM1 = $row[10]; $KOM_AVE = $row[11]; $KOM_RE = $row[12];
            $ST = $row[13]; $ST1 = $row[14]; $ST_AVE = $row[15]; $ST_RE = $row[16];
            $GM = $row[17]; $GM1 = $row[18]; $GM_AVE = $row[19]; $GM_RE = $row[20];
            $ELS = $row[21]; $ELS1 = $row[22]; $ELS_AVE = $row[23]; $ELS_RE = $row[24];
            $PE1 = $row[25]; $PE11 = $row[26]; $PE_AVE = $row[27]; $PE_RE = $row[28];
            $INTRO = $row[29]; $INTRO1 = $row[30]; $INTRO_AVE = $row[31]; $INTRO_RE = $row[32];
            $PR = $row[33]; $PR1 = $row[34]; $PR_AVE = $row[35]; $PR_RE = $row[36];
            $COM = $row[37]; $COM1 = $row[38]; $COM_AVE = $row[39]; $COM_RE = $row[40];
            $SECTION = $row[41]; $GRADE = $row[42];

            $sql = "INSERT INTO student_grades (
                LRN, LN, FN, MD, BIRTH_DATE,
                OC, OC1, OC_AVE, OC_RE,
                KOM, KOM1, KOM_AVE, KOM_RE,
                21ST, 21ST1, 21ST_AVE, 21ST_RE,
                GM, GM1, GM_AVE, GM_RE,
                ELS, ELS1, ELS_AVE, ELS_RE,
                PE1, PE11, PE_AVE, PE_RE,
                INTRO, INTRO1, INTRO_AVE, INTRO_RE,
                PR, PR1, PR_AVE, PR_RE,
                COM, COM1, COM_AVE, COM_RE,
                SECTION, GRADE
            ) VALUES (
                '$LRN','$LN','$FN','$MD','$BIRTH_DATE',
                '$OC','$OC1','$OC_AVE','$OC_RE',
                '$KOM','$KOM1','$KOM_AVE','$KOM_RE',
                '$ST','$ST1','$ST_AVE','$ST_RE',
                '$GM','$GM1','$GM_AVE','$GM_RE',
                '$ELS','$ELS1','$ELS_AVE','$ELS_RE',
                '$PE1','$PE11','$PE_AVE','$PE_RE',
                '$INTRO','$INTRO1','$INTRO_AVE','$INTRO_RE',
                '$PR','$PR1','$PR_AVE','$PR_RE',
                '$COM','$COM1','$COM_AVE','$COM_RE',
                '$SECTION','$GRADE'
            )";

            $conn->query($sql);
        }

        $message = "✅ Excel Imported Successfully!";
    } else {
        $message = "❌ Error: " . SimpleXLSX::parseError();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Babag SHS - Upload Students</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #eef2f7, #f8fbff);
            font-family: 'Segoe UI', sans-serif;
        }

        /* HEADER */
        .header {
            background: linear-gradient(135deg, #0d6efd, #003c8f);
            color: white;
            padding: 25px 0;
        }

        .header img {
            border-radius: 50%;
        }

        .title {
            font-weight: 600;
            font-size: 22px;
        }

        .subtitle {
            font-size: 13px;
            opacity: 0.85;
        }

        /* CARD */
        .main-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        }

        /* UPLOAD BOX */
        .upload-box {
            border: 2px groove #0d6efd;
            padding: 30px;
            text-align: center;
            border-radius: 15px;
            background: #f8fbff;
            transition: 0.3s;
        }

        .upload-box:hover {
            background: #eef4ff;
        }

        input[type="file"] {
            border-radius: 10px;
        }

        /* BUTTON */
        .btn-upload {
            border-radius: 25px;
            padding: 10px;
            font-weight: 500;
        }

        .btn-view {
            border-radius: 25px;
            padding: 8px 20px;
        }
.ha{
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
    margin-top: 5px;
    border: 1px solid white;
}

    </style>
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="container d-flex align-items-center">
        <img src="gg.png" width="65" class="me-3">
        <div>
            <div class="title">Babag Senior High School</div>
            <div class="subtitle">Student Records Management System</div>
            
                     <a href="admin.php" class="ha">Admin</a>

        </div>
    </div>
</div>

<div class="container mt-5">

    <div class="main-card p-5">

        <h4 class="text-center fw-bold mb-2">📤 Upload Student Excel</h4>
        <p class="text-center text-muted mb-4">Import student records using Excel file</p>

        <?php if($message != ""): ?>
            <div class="alert alert-info text-center">
                <?= $message ?>
            </div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">

            <div class="upload-box mb-4">
                <p class="mb-2 fw-semibold">📁 Choose Excel File (.xlsx)</p>
                <input type="file" name="excel" class="form-control" required>
            </div>

            <div class="d-grid mb-3">
                <button type="submit" name="submit" class="btn btn-primary btn-upload">
                    Upload & Save Records
                </button>
            </div>

        </form>

        <div class="text-center">
           
        </div>

    </div>

</div>

</body>
</html>
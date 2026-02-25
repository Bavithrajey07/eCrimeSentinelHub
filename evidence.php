<?php
session_start();

// Database connection
$host = "localhost";
$user = "root";  // Update if needed
$pass = "";
$db   = "crime_db";

$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$message = "";

/* --------------------------------------
   1. FORM PROCESSING
--------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle form only if evidence fields are submitted
    if (isset($_POST['crime_type'], $_POST['evidence_type'], $_POST['lab_technician'], $_POST['technician_id'], $_POST['captcha'])) {
        
        $crime_type = $conn->real_escape_string($_POST['crime_type']);
        $evidence_type = $conn->real_escape_string($_POST['evidence_type']);
        $lab_technician = $conn->real_escape_string($_POST['lab_technician']);
        $technician_id = $conn->real_escape_string($_POST['technician_id']);
        $captcha = intval($_POST['captcha']);

        // ✅ Backend validation: Lab Technician Name should only contain alphabets and spaces
        if (!preg_match("/^[A-Za-z ]+$/", $lab_technician)) {
            $message = "<div style='color:red;font-weight:bold;'>❌ Lab Technician Name must contain only alphabets and spaces.</div>";
        }
        // Validate captcha
        elseif (!isset($_SESSION['captcha_answer']) || $captcha !== $_SESSION['captcha_answer']) {
            $message = "<div style='color:red;font-weight:bold;'>❌ Captcha is incorrect! Please try again.</div>";
        } else {
            // Insert into database
            $sql = "INSERT INTO evidence (crime_type, evidence_type, lab_technician, technician_id)
                    VALUES ('$crime_type', '$evidence_type', '$lab_technician', '$technician_id')";

            if ($conn->query($sql) === TRUE) {
                $message = "<div style='color:green;font-weight:bold;'>✅ Evidence added successfully!</div>";
                header("Location:dashboard.php");
                exit();
            } else {
                $message = "<div style='color:red;'>Error: " . $conn->error . "</div>";
            }
        }
    }
}

/* --------------------------------------
   2. GENERATE CAPTCHA
--------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    // Generate new numbers only on first page load
    $firstNum = rand(1, 20);
    $secondNum = rand(1, 10);
    $_SESSION['captcha_answer'] = $firstNum - $secondNum;
    $_SESSION['captcha_first'] = $firstNum;
    $_SESSION['captcha_second'] = $secondNum;
} else {
    // Reuse the same captcha numbers after form submission
    $firstNum = $_SESSION['captcha_first'];
    $secondNum = $_SESSION['captcha_second'];
}

/* --------------------------------------
   3. FETCH RECORDS FOR DISPLAY
--------------------------------------- */
$records = $conn->query("SELECT * FROM evidence ORDER BY created_at DESC");
if (!$records) {
    die("<div style='color:red;text-align:center;font-weight:bold;'>SQL Error: " . $conn->error . "</div>");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Evidence Management</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f3f6fd;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #222;
        }
        .main-card {
            max-width: 950px;
            margin: 40px auto;
            background: #fff;
            border-radius: 22px;
            box-shadow: 0 8px 32px rgba(102,126,234,0.13);
            padding: 0 0 32px 0;
        }
        .header-bar {
            background: linear-gradient(90deg, #764ba2 0%, #667eea 100%);
            border-radius: 22px 22px 0 0;
            padding: 32px 32px 18px 32px;
            color: #fff;
            box-shadow: 0 2px 8px rgba(102,126,234,0.09);
        }
        .header-bar h1 {
            margin: 0;
            font-size: 2.1rem;
            font-weight: 700;
        }
        .evidence-form {
            margin: 32px auto 24px auto;
            background: #f8f9fc;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(102,126,234,0.07);
            padding: 28px 32px 18px 32px;
            max-width: 700px;
        }
        .form-row {
            display: flex;
            gap: 24px;
            flex-wrap: wrap;
        }
        .form-group {
            flex: 1 1 220px;
            margin-bottom: 18px;
        }
        .form-group label {
            font-weight: 600;
            color: #444;
            margin-bottom: 7px;
            display: block;
        }
        .form-group select,
        .form-group input {
            width: 100%;
            padding: 9px 10px;
            border: 1px solid #ccd6f6;
            border-radius: 7px;
            font-size: 1rem;
            background: #fff;
            transition: border 0.2s;
        }
        .form-group select:focus,
        .form-group input:focus {
            border-color: #764ba2;
            outline: none;
        }
        .captcha-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 10px;
        }
        .captcha-label {
            font-weight: 600;
            color: #555;
        }
        .btn {
            background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 10px 28px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: box-shadow 0.2s, transform 0.2s;
            margin-top: 8px;
        }
        .btn:hover {
            box-shadow: 0 4px 16px rgba(102,126,234,0.18);
            transform: translateY(-2px);
        }
        .evidence-table-wrap {
            max-width: 900px;
            margin: 0 auto;
            background: #f8f9fc;
            border-radius: 14px;
            box-shadow: 0 2px 8px rgba(102,126,234,0.07);
            padding: 18px 18px 8px 18px;
        }
        .evidence-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(102,126,234,0.07);
        }
        .evidence-table th, .evidence-table td {
            padding: 12px 10px;
            text-align: left;
        }
        .evidence-table th {
            background: #667eea;
            color: #fff;
            font-weight: 700;
        }
        .evidence-table tr:nth-child(even) {
            background: #f3f6fd;
        }
    </style>
</head>
<body>
<div class="main-card">
    <div class="header-bar">
        <h1><i class="fas fa-vial"></i> Evidence Management</h1>
    </div>

    <!-- Display message -->
    <div style="text-align:center;margin-top:15px;">
        <?php echo $message; ?>
    </div>

    <!-- Evidence Form -->
    <form class="evidence-form" method="post" action="">
        <div class="form-row">
            <div class="form-group">
                <label for="crime_type">Crime Type</label>
                <select id="crime_type" name="crime_type" required>
                    <option value="">Select Crime Type</option>
                    <option value="Burglary">Burglary</option>
                    <option value="Cyber Fraud">Cyber Fraud</option>
                    <option value="Assault">Assault</option>
                    <option value="Robbery">Robbery</option>
                    <option value="Vandalism">Vandalism</option>
                    <option value="Kidnapping">Kidnapping</option>
                    <option value="Arson">Arson</option>
                    <option value="Vehicle Theft">Vehicle Theft</option>
                    <option value="Fraud">Fraud</option>
                </select>
            </div>
            <div class="form-group">
                <label for="evidence_type">Type of Evidence</label>
                <select id="evidence_type" name="evidence_type" required>
                    <option value="">Select Evidence</option>
                    <option value="Hair Sample">Hair Sample</option>
                    <option value="Weapon">Weapon</option>
                    <option value="Blood Sample">Blood Sample</option>
                    <option value="Fingerprint">Fingerprint</option>
                    <option value="Clothing">Clothing</option>
                    <option value="Other">Other</option>
                </select>
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label for="lab_technician">Lab Technician Name</label>
                <input type="text" id="lab_technician" name="lab_technician"
                       pattern="[A-Za-z ]+" 
                       title="Only alphabets and spaces are allowed"
                       oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')"
                       required>
            </div>
            <div style="width: 24px;"></div>
            <div class="form-group">
                <label for="technician_id">Technician ID</label>
                <input type="text" id="technician_id" name="technician_id" required>
            </div>
        </div>
        <div class="captcha-row">
            <span class="captcha-label">
                Solve: <?php echo $firstNum . " - " . $secondNum; ?> =
            </span>
            <input type="text" name="captcha" required style="width:60px;">
        </div>
        <button type="submit" class="btn"><i class="fas fa-plus"></i> Add Evidence</button>
    </form>

    <!-- Evidence Table -->
    <div class="evidence-table-wrap">
        <table class="evidence-table">
            <thead>
                <tr>
                    <th>Crime Type</th>
                    <th>Evidence Type</th>
                    <th>Lab Technician</th>
                    <th>Technician ID</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($records->num_rows > 0) {
                    while ($row = $records->fetch_assoc()) {
                        echo "<tr>
                                <td>{$row['crime_type']}</td>
                                <td>{$row['evidence_type']}</td>
                                <td>{$row['lab_technician']}</td>
                                <td>{$row['technician_id']}</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='4' style='text-align:center;'>No evidence records found</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>

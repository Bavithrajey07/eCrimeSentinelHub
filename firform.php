<?php
// Database connection
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "crime_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
$fir_no             = $conn->real_escape_string(isset($_POST['fir_no'])?$_POST['fir_no']:'');
    $fir_date           = $conn->real_escape_string(isset($_POST['fir_date'])?$_POST['fir_date']:'');
    $fir_time           = $conn->real_escape_string(isset($_POST['fir_time'])?$_POST['fir_time']:'');
    $complainant_name   = $conn->real_escape_string(isset($_POST['complainant_name'])?$_POST['complainant_name']:'');
    $complainant_contact= $conn->real_escape_string(isset($_POST['complainant_contact'])?$_POST['complainant_contact']:'');
    $crime_type         = $conn->real_escape_string(isset($_POST['crime_type'])?$_POST['crime_type']:'');
    $location           = $conn->real_escape_string(isset($_POST['location'])?$_POST['location']:'');
    $description        = $conn->real_escape_string(isset($_POST['description'])?$_POST['description']:'');
    $officer_name       = $conn->real_escape_string(isset($_POST['officer_name'])?$_POST['officer_name']:'');
// Backend validation
    if (!preg_match("/^[0-9]{6}$/", $fir_no)) {
        $message = "❌ FIR Number must be exactly 6 digits.";
    } elseif (!preg_match("/^[0-9]{10}$/", $complainant_contact)) {
        $message = "❌ Contact Number must be exactly 10 digits.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $complainant_name)) {
        $message = "❌ Complainant Name should contain only letters and spaces.";
    } elseif (!preg_match("/^[a-zA-Z\s]+$/", $officer_name)) {
        $message = "❌ Officer Name should contain only letters and spaces.";
    } else {
        // Check for duplicate FIR number
        $check = $conn->prepare("SELECT fir_no FROM firr WHERE fir_no = ?");
        $check->bind_param("s", $fir_no);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "❌ FIR Number already exists. Please enter a unique FIR Number.";
        } else {
            // Insert into database
            $stmt = $conn->prepare("INSERT INTO firr 
                (fir_no, fir_date, fir_time, complainant_name, complainant_contact, crime_type, location, description, officer_name)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssssss", $fir_no, $fir_date, $fir_time, $complainant_name, $complainant_contact, $crime_type, $location, $description, $officer_name);

            if ($stmt->execute()) {
                $message = "✔ FIR Registered Successfully!";
            } else {
                $message = "❌ Database Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>FIR Registration</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    /* Background animation */
    @keyframes gradientAnimation {
      0% {background-position: 0% 50%;}
      50% {background-position: 100% 50%;}
      100% {background-position: 0% 50%;}
    }
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background: linear-gradient(-45deg, #0d47a1, #1976d2, #2196f3, #6a11cb);
      background-size: 400% 400%;
      animation: gradientAnimation 12s ease infinite;
    }
    .fir-form-container {
      background: rgba(255,255,255,0.97);
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0,0,0,0.3);
      max-width: 750px;
      width: 100%;
    }
    h2 {
      text-align: center;
      margin-bottom: 12px;
      color: #0d47a1;
      font-size: 1.4rem;
    }
    .msg {
      text-align: center;
      font-size: 0.9rem;
      font-weight: bold;
      min-height: 18px;
      margin-bottom: 10px;
    }
    .msg.success { color: green; }
    .msg.error { color: red; }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px 18px;
    }

    label {
      font-size: 0.85rem;
      font-weight: 600;
      margin-bottom: 4px;
      display: block;
    }
    input, select, textarea {
      width: 100%;
      padding: 6px;
      font-size: 0.85rem;
      border: 1px solid #ccc;
      border-radius: 6px;
    }
    textarea {
      resize: none;
      height: 50px;
      grid-column: span 2;
    }
    button {
      grid-column: span 2;
      background: linear-gradient(90deg, #6a11cb 0%, #2575fc 100%);
      color: white;
      border: none;
      padding: 10px;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
      font-size: 0.9rem;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    button:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    /* Mobile view */
    @media (max-width: 600px) {
      form {
        grid-template-columns: 1fr;
      }
      textarea {
        grid-column: span 1;
      }
      button {
        grid-column: span 1;
      }
    }
  </style>
</head>
<body>
  <div class="fir-form-container">
    <h2>FIR Form</h2>
    <div class="msg <?= strpos($message,'✔')!==false ? 'success':'error'; ?>">
      <?= htmlspecialchars($message) ?>
    </div>
    <form method="POST" onsubmit="return validateFIRForm()">
      <div>
        <label for="fir_no">FIR Number</label>
        <input type="text" id="fir_no" name="fir_no" maxlength="6" placeholder="6-digit FIR No" required>
      </div>
      <div>
        <label for="fir_date">Date</label>
        <input type="date" id="fir_date" name="fir_date" required>
      </div>

      <div>
        <label for="fir_time">Time</label>
        <input type="time" id="fir_time" name="fir_time" required>
      </div>
      <div>
        <label for="complainant_name">Complainant Name</label>
        <input type="text" id="complainant_name" name="complainant_name" placeholder="Full name" required>
      </div>

      <div>
        <label for="complainant_contact">Contact Number</label>
        <input type="tel" id="complainant_contact" name="complainant_contact" maxlength="10" placeholder="10-digit number" required>
      </div>
      <div>
        <label for="crime_type">Crime Type</label>
        <select id="crime_type" name="crime_type" required>
          <option value="">Select</option>
          <option>Theft</option>
          <option>Assault</option>
          <option>Murder</option>
          <option>Kidnapping</option>
          <option>Cyber Crime</option>
          <option>Other</option>
        </select>
      </div>

      <div>
        <label for="location">Location</label>
        <input type="text" id="location" name="location" placeholder="Crime location" required>
      </div>
      <div>
        <label for="officer_name">Officer Assigned</label>
        <input type="text" id="officer_name" name="officer_name" placeholder="Officer name" required>
      </div>

      <div style="grid-column: span 2;">
        <label for="description">Description</label>
        <textarea id="description" name="description" placeholder="Incident details" required></textarea>
      </div>

      <button type="submit">Register FIR</button>
    </form>
  </div>

  <script>
    // Frontend validation
    function validateFIRForm() {
      const firNo = document.getElementById("fir_no").value.trim();
      const phone = document.getElementById("complainant_contact").value.trim();

      if (!/^[0-9]{6}$/.test(firNo)) {
        alert("FIR Number must be exactly 6 digits.");
        return false;
      }
      if (!/^[0-9]{10}$/.test(phone)) {
        alert("Contact Number must be exactly 10 digits.");
        return false;
      }
      return true;
    }

    // Input restrictions
    document.getElementById("fir_no").addEventListener("input", function() {
      this.value = this.value.replace(/[^0-9]/g, '');
    });
    document.getElementById("complainant_contact").addEventListener("input", function() {
      this.value = this.value.replace(/[^0-9]/g, '');
    });
    document.getElementById("complainant_name").addEventListener("input", function() {
      this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });
    document.getElementById("officer_name").addEventListener("input", function() {
      this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
    });
  </script>
</body>
</html>



<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "crime_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

// Handle Add/Edit/Delete
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $table = $_POST['table'];

    // Add new
    if (isset($_POST['action']) && $_POST['action'] === "add") {
        $name = $conn->real_escape_string($_POST['name']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $age = intval($_POST['age']);
        $history = $conn->real_escape_string($_POST['history']);
        $details = $conn->real_escape_string($_POST['details']);
        $legal = $conn->real_escape_string($_POST['legal']);
        $psycho = $conn->real_escape_string($_POST['psycho']);

        $sql = "INSERT INTO $table (name, gender, age, history, details, legal, psycho) 
                VALUES ('$name','$gender',$age,'$history','$details','$legal','$psycho')";
        $conn->query($sql);
        header("Location:dashboard.php");
                exit();
    }

    // Edit
    if (isset($_POST['action']) && $_POST['action'] === "edit") {
        $id = intval($_POST['id']);
        $name = $conn->real_escape_string($_POST['name']);
        $gender = $conn->real_escape_string($_POST['gender']);
        $age = intval($_POST['age']);
        $history = $conn->real_escape_string($_POST['history']);
        $details = $conn->real_escape_string($_POST['details']);
        $legal = $conn->real_escape_string($_POST['legal']);
        $psycho = $conn->real_escape_string($_POST['psycho']);

        $sql = "UPDATE $table SET name='$name', gender='$gender', age=$age, 
                history='$history', details='$details', legal='$legal', psycho='$psycho' 
                WHERE id=$id";
        $conn->query($sql);
    }

    // Delete
    if (isset($_POST['action']) && $_POST['action'] === "delete") {
        $id = intval($_POST['id']);
        $sql = "DELETE FROM $table WHERE id=$id";
        $conn->query($sql);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>E-Crime Sentinel Hub</title>
<style>
    body { font-family: Arial, sans-serif; background: linear-gradient(135deg, #667eea, #764ba2); margin: 0; padding: 20px; color: #333; }
    .container { max-width: 1100px; margin: auto; background: #fff; border-radius: 12px; padding: 20px; }
    h1 { text-align: center; color: #222; }
    .tabs { display: flex; justify-content: center; margin-bottom: 20px; }
    .tab { padding: 10px 20px; cursor: pointer; border-radius: 8px; background: #ddd; margin: 0 5px; font-weight: bold; }
    .tab.active { background: #764ba2; color: #fff; }
    .tab-content { display: none; }
    .tab-content.active { display: block; }

    .add-btn { background: #667eea; color: #fff; border: none; padding: 10px 15px; border-radius: 6px; cursor: pointer; margin-bottom: 10px; }
    .form-box { display: none; background: #f9f9f9; padding: 15px; border-radius: 8px; margin-bottom: 15px; }
    .form-box input, .form-box textarea, .form-box select { width: 100%; padding: 8px; margin: 5px 0; border-radius: 6px; border: 1px solid #ccc; }

    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    th { background: #764ba2; color: #fff; }
    .action-btn { padding: 5px 10px; border: none; border-radius: 5px; cursor: pointer; margin: 2px; }
    .edit { background: #50b909; color: #fff; }
    .delete { background: #e74c3c; color: #fff; }
</style>
</head>
<body>
<div class="container">
    <h1>E-Crime Sentinel Hub</h1>

    <div class="tabs">
        <div class="tab active" onclick="openTab('suspects')">Suspects</div>
        <div class="tab" onclick="openTab('victims')">Victims</div>
    </div>

    <!-- Suspects Tab -->
    <div id="suspects" class="tab-content active">
        <button class="add-btn" onclick="toggleForm('suspectForm')">+ Add Suspect</button>
        <div id="suspectForm" class="form-box">
            <form method="POST">
                <input type="hidden" name="table" value="suspects">
                <input type="hidden" name="action" value="add">
                <input type="text" name="name" placeholder="Name" required>
                <select name="gender" required>
                    <option value="">Select Gender</option><option>Male</option><option>Female</option>
                </select>
                <input type="number" name="age" placeholder="Age" required>
                <input type="text" name="history" placeholder="History">
                <textarea name="details" placeholder="Details"></textarea>
                <input type="text" name="legal" placeholder="Legal Assistance">
                <input type="text" name="psycho" placeholder="Psychological Factors">
                <button type="submit" class="add-btn">Save Suspect</button>
            </form>
        </div>

        <table>
            <tr><th>Name</th><th>Gender</th><th>Age</th><th>History</th><th>Details</th><th>Legal</th><th>Psycho</th><th>Actions</th></tr>
            <?php
            $res = $conn->query("SELECT * FROM suspects");
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['history']}</td>
                        <td>{$row['details']}</td>
                        <td>{$row['legal']}</td>
                        <td>{$row['psycho']}</td>
                        <td>
                            <button class='action-btn edit' onclick=\"toggleForm('editSuspect{$row['id']}')\">Edit</button>
                            <form method='POST' style='display:inline;'>
                                <input type='hidden' name='table' value='suspects'>
                                <input type='hidden' name='action' value='delete'>
                                <input type='hidden' name='id' value='{$row['id']}'>
                                <button type='submit' class='action-btn delete'>Delete</button>
                            </form>
                        </td>
                      </tr>
                      <tr id='editSuspect{$row['id']}' class='form-box'>
                        <td colspan='8'>
                          <form method='POST'>
                            <input type='hidden' name='table' value='suspects'>
                            <input type='hidden' name='action' value='edit'>
                            <input type='hidden' name='id' value='{$row['id']}'>
                            <input type='text' name='name' value='{$row['name']}' required>
                            <select name='gender'><option ".($row['gender']=="Male"?"selected":"").">Male</option><option ".($row['gender']=="Female"?"selected":"").">Female</option></select>
                            <input type='number' name='age' value='{$row['age']}'>
                            <input type='text' name='history' value='{$row['history']}'>
                            <textarea name='details'>{$row['details']}</textarea>
                            <input type='text' name='legal' value='{$row['legal']}'>
                            <input type='text' name='psycho' value='{$row['psycho']}'>
                            <button type='submit' class='add-btn'>Update</button>
                          </form>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>

    <!-- Victims Tab -->
    <div id="victims" class="tab-content">
        <button class="add-btn" onclick="toggleForm('victimForm')">+ Add Victim</button>
        <div id="victimForm" class="form-box">
            <form method="POST">
                <input type="hidden" name="table" value="victims">
                <input type="hidden" name="action" value="add">
                <input type="text" name="name" placeholder="Name" required>
                <select name="gender" required>
                    <option value="">Select Gender</option><option>Male</option><option>Female</option>
                </select>
                <input type="number" name="age" placeholder="Age" required>
                <input type="text" name="history" placeholder="Incidents">
                <textarea name="details" placeholder="Details"></textarea>
                <input type="text" name="legal" placeholder="Legal Assistance">
                <input type="text" name="psycho" placeholder="Psychological Factors">
                <button type="submit" class="add-btn">Save Victim</button>
            </form>
        </div>

        <table>
            <tr><th>Name</th><th>Gender</th><th>Age</th><th>Incidents</th><th>Details</th><th>Legal</th><th>Psycho</th><th>Actions</th></tr>
            <?php
            $res = $conn->query("SELECT * FROM victims");
            while ($row = $res->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['name']}</td>
                        <td>{$row['gender']}</td>
                        <td>{$row['age']}</td>
                        <td>{$row['history']}</td>
                        <td>{$row['details']}</td>
                        <td>{$row['legal']}</td>
                        <td>{$row['psycho']}</td>
                        <td>
                            <button class='action-btn edit' onclick=\"toggleForm('editVictim{$row['id']}')\">Edit</button>
                            <form method='POST' style='display:inline;'>
                                <input type='hidden' name='table' value='victims'>
                                <input type='hidden' name='action' value='delete'>
                                <input type='hidden' name='id' value='{$row['id']}'>
                                <button type='submit' class='action-btn delete'>Delete</button>
                            </form>
                        </td>
                      </tr>
                      <tr id='editVictim{$row['id']}' class='form-box'>
                        <td colspan='8'>
                          <form method='POST'>
                            <input type='hidden' name='table' value='victims'>
                            <input type='hidden' name='action' value='edit'>
                            <input type='hidden' name='id' value='{$row['id']}'>
                            <input type='text' name='name' value='{$row['name']}' required>
                            <select name='gender'><option ".($row['gender']=="Male"?"selected":"").">Male</option><option ".($row['gender']=="Female"?"selected":"").">Female</option></select>
                            <input type='number' name='age' value='{$row['age']}'>
                            <input type='text' name='history' value='{$row['history']}'>
                            <textarea name='details'>{$row['details']}</textarea>
                            <input type='text' name='legal' value='{$row['legal']}'>
                            <input type='text' name='psycho' value='{$row['psycho']}'>
                            <button type='submit' class='add-btn'>Update</button>
                          </form>
                        </td>
                      </tr>";
            }
            ?>
        </table>
    </div>
</div>

<script>
function openTab(tabId) {
    document.querySelectorAll(".tab").forEach(t => t.classList.remove("active"));
    document.querySelectorAll(".tab-content").forEach(c => c.classList.remove("active"));
    document.getElementById(tabId).classList.add("active");
    event.target.classList.add("active");
}
function toggleForm(formId) {
    let form = document.getElementById(formId);
    if (form) form.style.display = form.style.display === "table-row" || form.style.display === "block" ? "none" : "table-row";
}
</script>
</body>
</html>
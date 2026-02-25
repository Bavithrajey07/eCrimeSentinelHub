<?php
// Database connection
$host = "localhost";
$user = "root";   // change if needed
$pass = "";
$db   = "crime_db";
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$message = "";

// --- ADD / UPDATE CASE ---
if (isset($_POST['save'])) {
    $caseId      = $conn->real_escape_string($_POST['caseId']);  // manual entry
    $caseType    = $conn->real_escape_string($_POST['caseType']);
    $status      = $conn->real_escape_string($_POST['status']);
    $location    = $conn->real_escape_string($_POST['location']);
    $description = $conn->real_escape_string($_POST['description']);
    $timeline    = $conn->real_escape_string($_POST['timeline']);

    if (!empty($_POST['editId'])) {
        // Update
        $id = $conn->real_escape_string($_POST['editId']);
        $sql = "UPDATE records
                SET caseId='$caseId',
                    caseType='$caseType',
                    status='$status',
                    location='$location',
                    description='$description',
                    timeline='$timeline'
                WHERE caseId='$id'";
        if ($conn->query($sql)) {
            $message = "Case updated successfully.";
        } else {
            $message = "Error updating case: " . $conn->error;
        }
    } else {
        // Insert (with manual caseId)
        $sql = "INSERT INTO records (caseId, caseType, status, location, description, timeline) 
                VALUES ('$caseId', '$caseType', '$status', '$location', '$description', '$timeline')";
        if ($conn->query($sql)) {
            $message = "Case added successfully.";
            header("Location:dashboard.php");
                exit();
        } else {
            $message = "Error adding case: " . $conn->error;
        }
    }
}

// --- DELETE CASE ---
if (isset($_GET['delete'])) {
    $id = $conn->real_escape_string($_GET['delete']);
    $sql = "DELETE FROM records WHERE caseId='$id'";
    if ($conn->query($sql)) {
        $message = "Case deleted successfully.";
    } else {
        $message = "Error deleting case: " . $conn->error;
    }
}

// --- STATS ---
$stats = [
    "total"    => 0,
    "open"     => 0,
    "priority" => 0,
    "review"   => 0,
    "closed"   => 0
];
$totalRes = $conn->query("SELECT COUNT(*) as cnt FROM records");
if ($totalRes && $row = $totalRes->fetch_assoc()) {
    $stats["total"] = $row["cnt"];
}
$res = $conn->query("SELECT status, COUNT(*) as cnt FROM records GROUP BY status");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $s = strtolower($row['status']);
        if ($s == "open") $stats["open"] = $row['cnt'];
        if ($s == "priority") $stats["priority"] = $row['cnt'];
        if ($s == "under review") $stats["review"] = $row['cnt'];
        if ($s == "closed") $stats["closed"] = $row['cnt'];
    }
}

// --- PAGINATION ---
$casesPerPage = 3;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $casesPerPage;

// fetch paginated cases
$cases = [];
$result = $conn->query("SELECT * FROM records ORDER BY caseId ASC LIMIT $casesPerPage OFFSET $offset");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $cases[] = $row;
    }
}
$totalPages = ceil(max(1, $stats["total"]) / $casesPerPage);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Crime Records - E-Crime Sentinel Hub</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        <?php include "crimemod.css"; ?>

        .status-badge {
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            color: white;
            display: inline-block;
        }
        .status-open { background-color: #28a745; }
        .status-priority { background-color: #dc3545; }
        .status-review { background-color: #007bff; }
        .status-closed { background-color: #6c757d; }

        .btn-view {
            background: #007bff;
            color: #fff;
            border: none;
            padding: 4px 8px;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<?php if ($message): ?>
<div class="alert <?php echo (strpos($message, 'successfully') !== false) ? 'alert-success' : 'alert-danger'; ?>">
    <?php echo htmlspecialchars($message); ?>
</div>
<?php endif; ?>

<div class="container">
    <div class="header">
        <div class="header-content">
            <div class="header-left">
                <h1>E-Crime Sentinel Hub</h1>
                <div class="nav-tabs">
                    <a href="#" class="nav-tab active">Crime Records</a>
                </div>
            </div>
            <a href="#" id="addCaseBtn" class="add-case-btn">
                <i class="fas fa-plus"></i>  Add Case
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-number"><?php echo $stats["total"]; ?></div><div class="stat-label">Total Cases</div></div>
        <div class="stat-card"><div class="stat-number"><?php echo $stats["open"]; ?></div><div class="stat-label">Open Cases</div></div>
        <div class="stat-card"><div class="stat-number"><?php echo $stats["priority"]; ?></div><div class="stat-label">Priority Cases</div></div>
        <div class="stat-card"><div class="stat-number"><?php echo $stats["review"]; ?></div><div class="stat-label">Under Review</div></div>
        <div class="stat-card"><div class="stat-number"><?php echo $stats["closed"]; ?></div><div class="stat-label">Closed Cases</div></div>
    </div>

    <div class="card">
        <table class="crime-table">
            <thead>
                <tr>
                    <th>CASE ID</th>
                    <th>CASE TYPE</th>
                    <th>STATUS</th>
                    <th>LOCATION</th>
                    <th>DESCRIPTION</th>
                    <th>TIMELINE</th>
                    <th>ACTIONS</th>
                </tr>
            </thead>
            <tbody>
    <?php if (count($cases) > 0): ?>
        <?php foreach ($cases as $c): ?>
            <?php
            $statusClass = '';
            switch (strtolower($c['status'])) {
                case 'open': $statusClass = 'status-open'; break;
                case 'priority': $statusClass = 'status-priority'; break;
                case 'under review': $statusClass = 'status-review'; break;
                case 'closed': $statusClass = 'status-closed'; break;
            }
            ?>
            <tr>
                <td><strong><?php echo htmlspecialchars($c['caseId']); ?></strong></td>
                <td><?php echo htmlspecialchars($c['caseType']); ?></td>
                <td><span class="status-badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars($c['status']); ?></span></td>
                <td><?php echo htmlspecialchars($c['location']); ?></td>
                <td><button class="btn-view" onclick="viewText(`<?php echo htmlspecialchars($c['description']); ?>`,'Description')">View</button></td>
                <td><button class="btn-view" onclick="viewText(`<?php echo htmlspecialchars($c['timeline']); ?>`,'Timeline')">View</button></td>
                <td>
                    <a href="#" class="action-btn btn-edit" onclick="openEdit(<?php echo htmlspecialchars(json_encode($c)); ?>)">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <a href="?delete=<?php echo urlencode($c['caseId']); ?>" class="action-btn btn-delete" onclick="return confirm('Delete this case?')">
                        <i class="fas fa-trash"></i> Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr><td colspan="7">No cases found.</td></tr>
    <?php endif; ?>
</tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i=1; $i <= $totalPages; $i++): ?>
                <a href="?page=<?php echo $i; ?>" class="page-btn <?php echo ($i==$page) ? 'active' : ''; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
        </div>
    </div>
</div>

<!-- Modal for Add/Edit -->
<div id="addCaseModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3 id="addEditTitle">Add New Case</h3>
        <form method="POST">
            <input type="hidden" name="editId" id="editId">
            <div class="form-grid">
                <div class="form-group">
                    <label>Case ID</label>
                    <input type="text" name="caseId" id="caseId" required>
                </div>
                <div class="form-group">
                    <label>Case Type</label>
                    <input type="text" name="caseType" id="caseType" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="status" required>
                        <option>Open</option>
                        <option>Priority</option>
                        <option>Under Review</option>
                        <option>Closed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" id="location" required>
                </div>
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" id="description" required></textarea>
            </div>
            <div class="form-group">
                <label>Timeline</label>
                <textarea name="timeline" id="timeline" required></textarea>
            </div>
            <button type="submit" name="save" class="btn btn-primary">Save Case</button>
        </form>
    </div>
</div>

<!-- View Modal -->
<div id="viewModal" class="modal">
  <div class="modal-content">
    <span class="close" onclick="closeViewModal()">&times;</span>
    <h3 id="viewTitle"></h3>
    <div id="viewBody" style="white-space: pre-wrap;"></div>
  </div>
</div>

<script>
function closeModal() {
    document.getElementById('addCaseModal').style.display = 'none';
}
function closeViewModal() {
    document.getElementById('viewModal').style.display = 'none';
}
document.getElementById('addCaseBtn').onclick = function(e) {
    e.preventDefault();
    document.getElementById('editId').value = '';
    document.getElementById('caseId').value = ''; // manual entry
    document.getElementById('caseType').value = '';
    document.getElementById('status').value = 'Open';
    document.getElementById('location').value = '';
    document.getElementById('description').value = '';
    document.getElementById('timeline').value = '';
    document.getElementById('addEditTitle').textContent = 'Add New Case';
    document.getElementById('addCaseModal').style.display = 'block';
};
function openEdit(obj){
    document.getElementById('editId').value = obj.caseId;
    document.getElementById('caseId').value = obj.caseId;
    document.getElementById('caseType').value = obj.caseType;
    document.getElementById('status').value = obj.status;
    document.getElementById('location').value = obj.location;
    document.getElementById('description').value = obj.description;
    document.getElementById('timeline').value = obj.timeline;
    document.getElementById('addEditTitle').textContent = 'Edit Case #' + obj.caseId;
    document.getElementById('addCaseModal').style.display = 'block';
}
function viewText(content, title){
    document.getElementById('viewTitle').textContent = title;
    document.getElementById('viewBody').innerHTML = content;
    document.getElementById('viewModal').style.display = 'block';
}
</script>

</body>
</html>



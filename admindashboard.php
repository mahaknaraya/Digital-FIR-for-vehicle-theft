<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: admin_login.html");
    exit();
}

$conn = new mysqli("localhost", "root", "", "digital_fir");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// -- Deletion Logic --
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM vehicle_fir_reports WHERE id = $id");
    header("Location: " . basename(__FILE__));
    exit();
}

// -- Update Logic --
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_id'])) {
    $update_id = intval($_POST['update_id']);

    if ($_POST['update_type'] === 'person' && isset($_POST['concern_person'])) {
        $concern_person = $conn->real_escape_string($_POST['concern_person']);
        $conn->query("UPDATE vehicle_fir_reports SET concern_person='$concern_person' WHERE id=$update_id");
    } elseif ($_POST['update_type'] === 'status' && isset($_POST['new_status'])) {
        $new_status = $conn->real_escape_string($_POST['new_status']);
        $conn->query("UPDATE vehicle_fir_reports SET status='$new_status' WHERE id=$update_id");
    }

    header("Location: " . basename(__FILE__));
    exit();
}

// -- Filters --
$where_clauses = [];
$params = [];
$types = '';

if (isset($_GET['filter']) && $_GET['filter'] === 'status' && !empty($_GET['status'])) {
    $where_clauses[] = 'status = ?';
    $params[] = $_GET['status'];
    $types .= 's';
}

if (isset($_GET['filter']) && $_GET['filter'] === 'search' && !empty($_GET['search'])) {
    $where_clauses[] = '(fullname LIKE ? OR vehicle_number LIKE ?)';
    $params[] = '%' . $_GET['search'] . '%';
    $params[] = '%' . $_GET['search'] . '%';
    $types .= 'ss';
}

if (isset($_GET['filter']) && $_GET['filter'] === 'date' && !empty($_GET['date'])) {
    $where_clauses[] = 'dateof_theft = ?';
    $params[] = $_GET['date'];
    $types .= 's';
}

$where_sql = $where_clauses ? 'WHERE ' . implode(' AND ', $where_clauses) : '';
$stmt = $conn->prepare("SELECT * FROM vehicle_fir_reports $where_sql ORDER BY dateof_theft DESC");
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <style>
    body { font-family: Arial; padding: 20px; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #444; padding: 8px; text-align: left; vertical-align: top; }
    th { background: #f2f2f2; }
    input, select, button, a { padding: 5px; margin: 5px; }
    a { text-decoration: none; color: #0066CC; }
    form.inline { display: inline; }
    td form input[type="text"] {
      width: 100%;
      box-sizing: border-box;
    }
    #printButton {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: #2c3e50;
      color: white;
      border: none;
      padding: 10px 15px;
      font-size: 14px;
      border-radius: 5px;
      cursor: pointer;
      box-shadow: 2px 2px 5px rgba(0,0,0,0.2);
    }
    #printButton:hover {
      background-color: #1a252f;
    }
    @media print {
      #printButton,
      form.inline,
      a[href*="delete"],
      button[type="submit"] {
        display: none !important;
      }
    }
  </style>
</head>
<body>

<h2>Admin Dashboard – FIR Complaints</h2>
<a href="logout.php">Logout</a>

<!-- Filters -->
<div>
  <form method="GET" class="inline">
    <input type="hidden" name="filter" value="status">
    <label>Status:</label>
    <select name="status">
      <option value="">Select</option>
      <?php foreach(['pending', 'in process', 'completed'] as $st): ?>
        <option value="<?= $st ?>" <?= ($_GET['filter'] ?? '') === 'status' && ($_GET['status'] ?? '') === $st ? 'selected' : '' ?>>
          <?= ucfirst($st) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <button type="submit">Filter by Status</button>
  </form>

  <form method="GET" class="inline">
    <input type="hidden" name="filter" value="search">
    <label>Search:</label>
    <input type="text" name="search" placeholder="Name or Vehicle No" value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
    <button type="submit">Filter</button>
  </form>

  <form method="GET" class="inline">
    <input type="hidden" name="filter" value="date">
    <label>Date:</label>
    <input type="date" name="date" value="<?= htmlspecialchars($_GET['date'] ?? '') ?>">
    <button type="submit">Filter</button>
  </form>

  <form method="GET" class="inline">
    <button type="submit">Show All</button>
  </form>
</div>

<?php if ($result->num_rows > 0): ?>
  <table>
    <thead>
      <tr>
        <th>Name</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Vehicle #</th>
        <th>Location</th>
        <th>Date</th>
        <th>Description</th>
        <th>Concern Person</th>
        <th>Status</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['fullname']) ?></td>
          <td><?= htmlspecialchars($row['contact_number']) ?></td>
          <td><?= htmlspecialchars($row['emailaddress']) ?></td>
          <td><?= htmlspecialchars($row['vehicle_number']) ?></td>
          <td><?= htmlspecialchars($row['theft_location']) ?></td>
          <td><?= htmlspecialchars($row['dateof_theft']) ?></td>
          <td><?= htmlspecialchars($row['incident_description']) ?></td>
          <td>
            <div style="min-width: 150px;">
              <?php if (empty($row['concern_person'])): ?>
                <form method="POST" style="display: flex; flex-direction: column; gap: 5px;">
                  <input type="hidden" name="update_id" value="<?= $row['id'] ?>">
                  <input type="hidden" name="update_type" value="person">
                  <input type="text" name="concern_person" placeholder="Enter name" required>
                  <button type="submit">Update</button>
                </form>
              <?php else: ?>
                <div id="person-display-<?= $row['id'] ?>" style="display: flex; flex-direction: column; gap: 5px;">
                  <span><strong><?= htmlspecialchars($row['concern_person']) ?></strong></span>
                  <button type="button" onclick="toggleEdit(<?= $row['id'] ?>)">Edit</button>
                </div>
                <form method="POST" id="person-form-<?= $row['id'] ?>" style="display:none; flex-direction: column; gap: 5px;">
                  <input type="hidden" name="update_id" value="<?= $row['id'] ?>">
                  <input type="hidden" name="update_type" value="person">
                  <input type="text" name="concern_person" value="<?= htmlspecialchars($row['concern_person']) ?>" required>
                  <button type="submit">Update</button>
                </form>
              <?php endif; ?>
            </div>
          </td>
          <td>
            <form method="POST" class="inline">
              <input type="hidden" name="update_id" value="<?= $row['id'] ?>">
              <input type="hidden" name="update_type" value="status">
              <select name="new_status">
                <?php foreach(['pending', 'in process', 'completed'] as $st): ?>
                  <option value="<?= $st ?>" <?= $row['status'] === $st ? 'selected' : '' ?>>
                    <?= ucfirst($st) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <button type="submit">Update</button>
            </form>
          </td>
          <td>
            <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this record?')">Delete</a>
          </td>
        </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
<?php else: ?>
  <p>No FIR complaints found.</p>
<?php endif; ?>

<button onclick="window.print()" id="printButton">🖨️ Print</button>

<script>
function toggleEdit(id) {
  document.getElementById('person-display-' + id).style.display = 'none';
  document.getElementById('person-form-' + id).style.display = 'flex';
}
</script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>

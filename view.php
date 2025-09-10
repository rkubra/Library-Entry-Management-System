 <?php
include 'config.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$limit = 5; // rows per page
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

if ($search !== '') {
    $like = "%{$search}%";
    $count = $conn->prepare("SELECT COUNT(*) AS total FROM entries WHERE name LIKE ? OR email LIKE ?");
    $count->bind_param("ss", $like, $like);
    $count->execute();
    $total = $count->get_result()->fetch_assoc()['total'];
    $count->close();

    $stmt = $conn->prepare("SELECT * FROM entries WHERE name LIKE ? OR email LIKE ? ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ssii", $like, $like, $limit, $offset);
} else {
    $count = $conn->prepare("SELECT COUNT(*) AS total FROM entries");
    $count->execute();
    $total = $count->get_result()->fetch_assoc()['total'];
    $count->close();

    $stmt = $conn->prepare("SELECT * FROM entries ORDER BY id DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("ii", $limit, $offset);
}
$stmt->execute();
$result = $stmt->get_result();
$total_pages = $total > 0 ? ceil($total / $limit) : 1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>View Entries</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    /*  hover highlight for Bootstrap table rows */
    #entriesTable tbody tr {
        transition: background-color 0.2s;
    }
    #entriesTable tbody tr:hover {
        background-color: #dff0d8 !important; /* light green highlight */
    }
  </style>
</head>
<body>
<div class="container mt-5">
  <h2 class="mb-4">All Entries</h2>

  <!-- Search box -->
  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
      <input type="text" name="search" class="form-control" placeholder="Search by Name or Email"
             value="<?php echo htmlspecialchars($search); ?>">
    </div>
    <div class="col-md-3">
      <button type="submit" class="btn btn-primary">Search</button>
      <a href="view.php" class="btn btn-secondary">Reset</a>
    </div>
  </form>

  <!-- Table -->
  <div class="table-responsive">
    <table class="table table-bordered table-striped" id="entriesTable">
      <thead class="table-dark">
        <tr>
          <th onclick="sortTable(0)">ID</th>
          <th onclick="sortTable(1)">Name</th>
          <th onclick="sortTable(2)">Email</th>
          <th onclick="sortTable(3)">Phone</th>
          <th onclick="sortTable(4)">Created At</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($result && $result->num_rows > 0): ?>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?php echo $row['id']; ?></td>
              <td><?php echo htmlspecialchars($row['name']); ?></td>
              <td><?php echo htmlspecialchars($row['email']); ?></td>
              <td><?php echo htmlspecialchars($row['phone']); ?></td>
              <td><?php echo $row['created_at']; ?></td>
              <td>
                <a href="update.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm">Edit</a>
                <!-- Delete Modal Trigger -->
                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                        data-bs-target="#deleteModal<?php echo $row['id']; ?>">
                  Delete
                </button>

                <!-- Modal -->
                <div class="modal fade" id="deleteModal<?php echo $row['id']; ?>" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="modal-title">Confirm Delete</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                      </div>
                      <div class="modal-body">
                        Are you sure you want to delete entry <b><?php echo $row['name']; ?></b>?
                      </div>
                      <div class="modal-footer">
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Yes, Delete</a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                      </div>
                    </div>
                  </div>
                </div>

              </td>
            </tr>
          <?php endwhile; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center">No entries found</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <!-- Pagination -->
  <nav class="mt-3">
    <ul class="pagination justify-content-center">
      <li class="page-item <?php echo ($page <= 1) ? 'disabled' : ''; ?>">
        <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page-1; ?>">Previous</a>
      </li>
      <?php for ($i=1; $i <= $total_pages; $i++): ?>
        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
          <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?php echo ($page >= $total_pages) ? 'disabled' : ''; ?>">
        <a class="page-link" href="?search=<?php echo urlencode($search); ?>&page=<?php echo $page+1; ?>">Next</a>
      </li>
    </ul>
  </nav>
</div>
<?php
$stmt->close();
$conn->close();
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Table Sorting Function
function sortTable(n) {
  let table = document.getElementById("entriesTable");
  let rows, switching = true, i, x, y, shouldSwitch;
  while (switching) {
    switching = false;
    rows = table.rows;
    for (i = 1; i < (rows.length - 1); i++) {
      shouldSwitch = false;
      x = rows[i].getElementsByTagName("TD")[n];
      y = rows[i + 1].getElementsByTagName("TD")[n];
      if (x.innerHTML.toLowerCase() > y.innerHTML.toLowerCase()) {
        shouldSwitch = true;
        break;
      }
    }
    if (shouldSwitch) {
      rows[i].parentNode.insertBefore(rows[i + 1], rows[i]);
      switching = true;
    }
  }
}
</script>
<div class="text-center mt-3">
  <a href="index.html" class="btn btn-primary">Back to Home</a>
</div>

</body>
</html>

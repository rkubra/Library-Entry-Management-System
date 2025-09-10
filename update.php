<?php
include 'config.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM entries WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
}

if (isset($_POST['update'])) {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    if (empty($name) || empty($email) || empty($phone)) {
        die("All fields are required!");
    }

    $stmt = $conn->prepare("UPDATE entries SET name=?, email=?, phone=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $email, $phone, $id);
    if ($stmt->execute()) {
        header("Location: view.php?success=1");
        exit;
    } else {
        echo "Error updating record: " . $conn->error;
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Update Entry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
  <h2>Edit Entry</h2>
  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Name</label>
      <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($row['name']); ?>" 
             class="form-control" required>
      <div class="form-text text-danger" id="nameError"></div>
    </div>
    <div class="mb-3">
      <label class="form-label">Email</label>
      <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($row['email']); ?>" 
             class="form-control" required>
      <div class="form-text text-danger" id="emailError"></div>
    </div>
    <div class="mb-3">
      <label class="form-label">Phone</label>
      <input type="text" id="phone" name="phone" value="<?php echo htmlspecialchars($row['phone']); ?>" 
             class="form-control" required>
      <div class="form-text text-danger" id="phoneError"></div>
    </div>
    <button type="submit" name="update" class="btn btn-success">Update</button>
    <a href="view.php" class="btn btn-secondary">Cancel</a>
  </form>
</div>

<script>
// === Real-time Validation ===
document.getElementById("name").addEventListener("input", function() {
  let err = document.getElementById("nameError");
  if(this.value.trim().length < 3){
    this.style.borderColor = "red";
    err.textContent = "Name must be at least 3 characters.";
  } else {
    this.style.borderColor = "green";
    err.textContent = "";
  }
});

document.getElementById("email").addEventListener("input", function() {
  let err = document.getElementById("emailError");
  const pattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
  if(!this.value.match(pattern)){
    this.style.borderColor = "red";
    err.textContent = "Enter a valid email address.";
  } else {
    this.style.borderColor = "green";
    err.textContent = "";
  }
});

// Phone input mask (only digits, max 10)
document.getElementById("phone").addEventListener("input", function() {
  this.value = this.value.replace(/[^0-9]/g, '').substring(0,10);
  let err = document.getElementById("phoneError");
  if(this.value.length < 10){
    this.style.borderColor = "red";
    err.textContent = "Phone must be 10 digits.";
  } else {
    this.style.borderColor = "green";
    err.textContent = "";
  }
});
</script>

</body>
</html>

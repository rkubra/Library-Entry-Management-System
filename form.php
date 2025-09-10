<?php
include 'config.php';

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = strtoupper($_POST['name']); // convert name to uppercase
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    if(empty($name) || empty($email) || empty($phone)){
        $message = "All fields are required!";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message = "Invalid email format!";
    } elseif(!is_numeric($phone) || strlen($phone) != 10){
        $message = "Phone must be 10 digits!";
    } else {
        $sql_check = "SELECT * FROM entries WHERE email='$email'";
        $result = $conn->query($sql_check);
        if($result->num_rows > 0){
            $message = "Email already exists!";
        } else {
            $sql = "INSERT INTO entries (name, email, phone) VALUES ('$name','$email','$phone')";
            if ($conn->query($sql) === TRUE) {
                $success = true;
                $message = "Entry added successfully!";
                $name = $email = $phone = "";
            } else {
                $message = "Error: " . $sql . "<br>" . $conn->error;
            }
        }
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Entry - Library Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.inputmask/5.0.7/jquery.inputmask.min.js"></script>
  <style>
    .valid { border-color: #28a745 !important; }   /* green */
    .invalid { border-color: #dc3545 !important; } /* red */
  </style>
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="mb-4 text-center">Add Entry</h2>

  <?php if(!empty($message)) { ?>
      <div class="alert <?php echo $success ? 'alert-success' : 'alert-danger'; ?> text-center">
          <?php echo $message; ?>
      </div>
  <?php } ?>

  <form method="POST" action="form.php" onsubmit="return validateForm()">
      <div class="mb-3 col-md-6 mx-auto">
          <label class="form-label">Name</label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Enter Name" 
                 value="<?php echo isset($name) ? htmlspecialchars($name) : ''; ?>"
                 oninput="this.value = this.value.toUpperCase(); checkField(this);">
      </div>
      <div class="mb-3 col-md-6 mx-auto">
          <label class="form-label">Email</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="Enter Email" 
                 value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>"
                 oninput="checkField(this);">
      </div>
      <div class="mb-3 col-md-6 mx-auto">
          <label class="form-label">Phone</label>
          <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter Phone" 
                 value="<?php echo isset($phone) ? htmlspecialchars($phone) : ''; ?>"
                 oninput="checkField(this);">
      </div>
      <div class="text-center">
          <button type="submit" class="btn btn-success">Submit</button>
          <button type="button" class="btn btn-secondary" onclick="clearForm()">Clear Form</button>
      </div>
  </form>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Success</h5>
      </div>
      <div class="modal-body">
        Entry added successfully!
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
  function validateForm() {
      let name = document.getElementById("name").value;
      let email = document.getElementById("email").value;
      let phone = document.getElementById("phone").value;

      if(name == "" || email == "" || phone == ""){
          alert("All fields required!");
          return false;
      }
      if(!email.includes("@")){
          alert("Invalid email!");
          return false;
      }
      if(phone.replace(/\D/g, '').length !== 10){
          alert("Phone must be 10 digits!");
          return false;
      }
      return true;
  }

  function clearForm() {
      document.getElementById("name").value = "";
      document.getElementById("email").value = "";
      document.getElementById("phone").value = "";

      // reset borders
      document.getElementById("name").classList.remove("valid", "invalid");
      document.getElementById("email").classList.remove("valid", "invalid");
      document.getElementById("phone").classList.remove("valid", "invalid");
  }

  // Input mask for phone
  $(document).ready(function(){
      $("#phone").inputmask("9999999999");
  });

  // Real-time validation function
  function checkField(field) {
      if(field.id === "name") {
          if(field.value.trim() === "") field.className = "form-control invalid";
          else field.className = "form-control valid";
      }
      if(field.id === "email") {
          if(field.value.trim() === "" || !field.value.includes("@")) field.className = "form-control invalid";
          else field.className = "form-control valid";
      }
      if(field.id === "phone") {
          if(field.value.replace(/\D/g, '').length !== 10) field.className = "form-control invalid";
          else field.className = "form-control valid";
      }
  }

  // Show modal if success
  <?php if($success) { ?>
      var successModal = new bootstrap.Modal(document.getElementById('successModal'));
      successModal.show();
  <?php } ?>
</script>
<div class="text-center mt-3">
  <a href="index.html" class="btn btn-primary">Back to Home</a>
</div>
</body>
</html>

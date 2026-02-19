<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
require 'db.php';
$errors = [];
if ($_SERVER["REQUEST_METHOD"] === "POST") {  
$pname = trim($_POST["pname"] ?? "");
$price_raw    = $_POST["price"] ?? "";
$qty_raw      = $_POST["quantity"] ?? "";
    if ($p_name === "") {
        $errors[] = "Product name is required.";
    }
    if ($price_raw === "" || !is_numeric($price_raw) || (float)$price_raw < 0) {
        $errors[] = "Price must be a valid non-negative number.";
    }
    if ($qty_raw === "" || !ctype_digit((string)$qty_raw)) {
        $errors[] = "Quantity must be a valid non-negative integer.";
    }
    if (!$errors) {
        $price    = (float)$price_raw;
        $quantity = (int)$qty_raw;
$stmt = $conn->prepare("INSERT INTO products (pname, price, quantity) VALUES (?, ?, ?)");
        if (!$stmt) {
            $errors[] = "Prepare failed: " . $conn->error;
        } else {
            $stmt->bind_param("sdi", $pname, $price, $quantity);
            if ($stmt->execute()) {
                echo "<script>alert('Product added successfully!'); window.location.href='dashboard.php';</script>";
                exit();
            } else {
                $errors[] = "Insert failed: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <title>Insert Product</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body { background-color: #fff; }
    .form-container { max-width: 520px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 10px; }
  </style>
</head>
<body>
<header>
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <div class="container">
      <img src="https://tse1.mm.bing.net/th?id=OIP.pPTAvCju3qLb6H6rwQGWRgHaHa&pid=Api&P=0&h=180"
           class="img-fluid rounded-circle" alt="Logo" width="50" height="50" />
      <a class="navbar-brand ms-2" href="home.php">Watch</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
          <li class="nav-item ms-2"><a class="btn btn-danger" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<main>
  <div class="form-container">
    <h2 class="text-center mb-3">Insert Product</h2>
<?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $e): ?>
            <li><?php echo htmlspecialchars($e); ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>
    <form method="post" >
      <div class="mb-3">
        <label class="form-label" for="pname">Product Name</label>
        <input type="text" class="form-control" id="pname" name="pname" required />
      </div>
      <div class="mb-3">
        <label class="form-label" for="price">Product Price</label>
        <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required />
      </div>
      <div class="mb-3">
        <label class="form-label" for="quantity">Product Quantity</label>
        <input type="number" min="0" class="form-control" id="quantity" name="quantity" required />
      </div>
      <button type="submit" class="btn btn-primary w-100">Submit</button>
      <a href="dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Back to Dashboard</a>
    </form>
  </div>
</main>

<footer class="bg-dark text-light text-center py-3">
  &copy; 2025 All Rights Reserved
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

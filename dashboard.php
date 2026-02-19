<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

include 'db.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "<script>alert('Product deleted successfully!'); window.location.href='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting product');</script>";
    }

    $stmt->close();
}

$sql = "SELECT id, pname, price, quantity FROM products";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<header>
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="home.php">
        <img src="https://tse1.mm.bing.net/th?id=OIP.pPTAvCju3qLb6H6rwQGWRgHaHa&pid=Api&P=0&h=180"
             class="rounded-circle me-2"
             alt="Logo"
             width="50" height="50">
        Watch Store
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavId">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="collapsibleNavId">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="home.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="contact.php">Contact Us</a></li>
          <li class="nav-item"><a class="btn btn-danger" href="logout.php">Logout</a></li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<div class="container mt-4">
  <h2 class="text-center mb-4">Product Dashboard</h2>
  <div class="d-flex justify-content-between mb-3">
    <a href="insert.php" class="btn btn-success"> Add Product</a>
    <a href="home.php" class="btn btn-primary">Home</a>
  </div>
  
  <table class="table table-bordered table-hover text-center">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Product Name</th>
        <th>Price (₹)</th>
        <th>Quantity</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['pname']); ?></td>
            <td><?php echo number_format($row['price'], 2); ?></td>
            <td><?php echo $row['quantity']; ?></td>
            <td>
              <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm"> Edit</a>
              <a href="dashboard.php?delete=<?php echo $row['id']; ?>" 
                 class="btn btn-danger btn-sm"
                 onclick="return confirm('Are you sure you want to delete this product?')">Delete</a>
            </td>
          </tr>
        <?php } ?>
      <?php else: ?>
        <tr>
          <td colspan="5" class="text-center text-muted">No products found</td>
        </tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<footer class="bg-dark text-center text-light py-3">
  &copy; 2025 All Rights Reserved 
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

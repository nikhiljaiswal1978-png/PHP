<?php
include 'db.php';
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
$sql = "SELECT id, pname, price, quantity FROM products"; 
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home - Watch Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<header>
  <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
    <div class="container">
      <img src="https://tse1.mm.bing.net/th?id=OIP.pPTAvCju3qLb6H6rwQGWRgHaHa&pid=Api&P=0&h=180"
        class="img-fluid rounded-circle" alt="" height="80px" width="80px"/>
      <div class="collapse navbar-collapse" id="collapsibleNavId">
        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
          <li class="nav-item">
            <a class="nav-link active" href="home.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="about.php">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contact.php">Contact Us</a>
          </li>
           <li class="nav-item">
            <a class="nav-link" href="dashboard.php">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="btn btn-danger" href="logout.php">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>
</header>

<div id="carouselId" class="carousel slide my-4" data-bs-ride="carousel"> 
  <ol class="carousel-indicators">
     <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true" aria-label="First slide" >

     </li> 
     <li data-bs-target="#carouselId" data-bs-slide-to="1" aria-label="Second slide" >

     </li> <li data-bs-target="#carouselId" data-bs-slide-to="2" aria-label="Third slide" >

     </li> </ol> <div class="carousel-inner" role="listbox"> <div class="carousel-item active">
       <img src="https://tse3.mm.bing.net/th?id=OIP.8_k7BLUWNPSPS0fP4kZZqAHaHa&pid=Api&P=0&h=180" class="w-100 d-block" alt="First slide" height="500px" /> 
      </div> <div class="carousel-item">
         <img src="https://tse3.mm.bing.net/th?id=OIP.8_k7BLUWNPSPS0fP4kZZqAHaHa&pid=Api&P=0&h=180" class="w-100 d-block" alt="Second slide" height="500px" />
         </div> <div class="carousel-item">
           <img src="https://tse3.mm.bing.net/th?id=OIP.8_k7BLUWNPSPS0fP4kZZqAHaHa&pid=Api&P=0&h=180" class="w-100 d-block" alt="Third slide" height="500px" /> 
          </div>
         </div> 
          </div>

<section class="container my-5">

   <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="text-center flex-grow-1">Our Watches</h2>
    <a href="insert.php" class="btn btn-success ms-3">Insert Product</a>
  </div>
  <div class="row">
    <?php if ($result && $result->num_rows > 0): ?>
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-3 col-sm-6 mb-4">
          <div class="card shadow-sm h-100">
           <div class="card-body text-center">
              <h5 class="card-title"><?php echo htmlspecialchars($row['pname']); ?></h5>
              <p class="card-text">₹<?php echo number_format($row['price'], 2); ?></p>
              <p class="text-muted">Stock: <?php echo $row['quantity']; ?></p>
              <a href="#" class="btn btn-primary">Buy Now</a>
                <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm mt-2">Edit</a>
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p class="text-center">No watches available yet.</p>
    <?php endif; ?>
  </div>
</section>


<footer class="bg-dark text-white text-center py-3">
  <p>&copy; 2025 Watch Store. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

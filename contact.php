<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />

    <!-- Bootstrap CSS v5.2.1 -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
      crossorigin="anonymous"
    />
  </head>

  <body>
    <header>
      <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
        <div class="container">
          <img
            src="https://tse1.mm.bing.net/th?id=OIP.pPTAvCju3qLb6H6rwQGWRgHaHa&pid=Api&P=0&h=180"
            class="img-fluid rounded-circle"
            alt=""
            height="80px"
            width="80px"
          />

          <div class="collapse navbar-collapse" id="collapsibleNavId">
            <ul class="navbar-nav me-auto mt-2 mt-lg-0">
              <li class="nav-item">
                <a class="nav-link" href="home.php" aria-current="page"
                  >Home <span class="visually-hidden">(current)</span></a
                >
              </li>
             
              <li class="nav-item">
                <a class="nav-link" href="about.php">About Us</a>
              </li>

              <li class="nav-item">
                <a class="nav-link active" href="contact.php">Contact Us</a>
              </li>

               </li>
                <li class="nav-item">
                    <a class="btn btn-danger" href="logout.php">Logout</a>
                </li>
            </ul>
           
            </form>
          </div>
        </div>
      </nav>
    </header>
    <main>
      <h2 class="text-center">Company Details</h2>

      <div class="container col-6">
        <div class="table-responsive">
          <table class="table table-primary table-striped">
            <thead>
              <tr class="table-info">
                <th scope="col">Name</th>
                <th scope="col">Nikhil</th>
              </tr>
            </thead>
            <tbody>
              <tr class="table-danger">
                <td scope="row">Phone</td>
                <td>4567890</td>
              </tr>
              <tr class="table-warning">
                <td scope="row">Address</td>
                <td>Mira-Road</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      <h2 class="text-center">Query Form</h2>

      <div class="container col-6">
        <form action="thankyou.html">
          <div class="form-floating mb-3">
            <input
              type="text"
              class="form-control"
              name="formId1"
              id="formId1"
              placeholder=""
            />
            <label for="formId1">Name</label>
          </div>

          <div class="form-floating mb-3">
            <input
              type="email"
              class="form-control"
              name="formId1"
              id="formId1"
              placeholder=""
            />
            <label for="formId1">Email</label>
          </div>
          <div class="form-floating mb-3">
            <input
              type="text"
              class="form-control"
              name="formId1"
              id="formId1"
              placeholder=""
            />
            <label for="formId1">Query</label>
          </div>

          <div class="text-center">
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </form>
      </div>

    </main>
    <footer class="bg-dark text-center text-light py-3">
      &copy; 2025 All Rights Reserved 
    </footer>
    <!-- Bootstrap JavaScript Libraries -->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
      crossorigin="anonymous"
    ></script>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
      integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
      crossorigin="anonymous"
    ></script>
  </body>
</html>

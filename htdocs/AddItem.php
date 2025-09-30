<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Add Item</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #f5f7fa;
    }
    .navbar {
      background-color: #895fa3;
    }
    .navbar .nav-link, .navbar-brand {
      color: #fff !important;
      font-weight: 500;
    }
    .navbar .nav-link:hover, .navbar .nav-link.active {
      color: #ffd9f7 !important;
    }
    .content {
      padding: 40px;
    }
    .content h1 {
      font-weight: 600;
      color: #ac74cf;
    }
    .form-control {
      border-radius: 8px;
    }
    .btn-submit {
      background-color: #b675d9;
      color: #fff;
      font-weight: 500;
      border-radius: 8px;
      transition: background 0.3s ease;
    }
    .btn-submit:hover {
      background-color: #a157c6;
      color: #fff;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">My Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item">
            <a class="nav-link" href="#">Dashboard</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#">Items</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">Logout</a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Content -->
  <div class="container content">
    <h1>Add Item</h1>
    <p class="text-muted"></p>

    <form style="max-width: 500px;">
      <div class="mb-3">
        <label for="itemName" class="form-label">Item Name</label>
        <input type="text" class="form-control" id="itemName" placeholder="Enter item name" required>
      </div>
      <button type="submit" class="btn btn-submit">Add Item</button>
    </form>
  </div>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

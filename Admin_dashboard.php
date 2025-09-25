<?php
?>
<html>
<head>
    <title>Admin Dashboard</title>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <style>
        body {
            margin: 0;
            padding: 0;
        }

        .sidebar {
            position: fixed;
            top: 77px;
            left: 0;
            background-color: blue;
            width: 250px;
            height: 100vh;
            padding-top: 60px;
        }

        .sidebar a {
            display: block;
            padding: 15px 20px;
            margin: 10px;
            color: #fff;
            background-color: #1c1c1c;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .sidebar a:hover {
            background-color: #343a40;
        }

        .content {
            margin-left: 260px;
            padding: 67px;
        }

        .sidebar_header {
            position: absolute;
            top: 0;
            width: 100%;
            background-color: blue;
            padding: 15px;
            color: white;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }  
           .sidebar a:hover {
      background-color: #e9ecef;
    }

    .sidebar i {
      margin-right: 10px;
      color: #4caf50;
    }

    .submenu a {
      padding-left: 45px;
      font-size: 16px;
      font-weight: 400;
    }

    .submenu {
      display: none;
    }

    .sidebar .nav-item.active .submenu {
      display: block;
    }

    .sidebar .toggle-icon {
      margin-left: auto;
    }
    </style>
</head>
<body>
<!-- ✅ Move this block to the top -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">
      <img src="./Images/logo.jpg" alt="Sifa Clothing Logo" width="50" height="50" class="d-inline-block align-text-top">
        Sifa Clothing
    </a>

    <!-- Toggler for mobile view -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
     <!-- Right side: Notification + Profile -->
      <ul class="navbar-nav align-items-center">
        <!-- Notification icon -->
        <li class="nav-item me-3">
          <a class="nav-link" href="#">
            <i class="fas fa-bell"></i>
          </a>
        </li>

        <!-- User Profile dropdown -->
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
            <img src="./Images/adminicon.jpg" class="rounded-circle me-2" alt="User" width="30" height="30">
            <span>Admin</span>
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Profile</a></li>
            <li><a class="dropdown-item" href="#">Settings</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="index.php">Logout</a></li>
          </ul>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ✅ END move -->

<div class="sidebar">
    <div class="sidebar_header">Admin Panel</div>
   <a href="#" class="d-flex align-items-center">
    <i class="fas fa-table-columns"></i>  Dashboard
  </a>

  <div class="nav-item" id="catalogMenu">
    <a href="javascript:void(0);" class="d-flex align-items-center" onclick="toggleSubmenu('catalogMenu')">
      <i class="fas fa-sliders"></i>  Catalog
      <i class="fas fa-chevron-down toggle-icon"></i>
    </a>
    <div class="submenu">
      <a href="#">Products</a>
      <a href="#">Categories</a>
      <a href="#">Attributes</a>
      <a href="#">Coupons</a>
    </div>
  </div>


<a href="Customers.php" class="d-flex align-items-center">
  <i class="fas fa-users"></i> Customers
</a>

<a href="#" class="d-flex align-items-center">
  <i class="fas fa-box"></i> Orders
</a>

<a href="#" class="d-flex align-items-center">
  <i class="fas fa-gear"></i> Settings
</a>

<a href="#" class="d-flex align-items-center">
  <i class="fas fa-envelope"></i> Messages
</a>





  <div class="nav-item" id="onlinestoreMenu">
    <a href="javascript:void(0);" class="d-flex align-items-center" onclick="toggleSubmenu('onlinestoreMenu')">
      <i class="fas fa-store"></i>   Online Store
      <i class="fas fa-chevron-down toggle-icon"></i>
    </a>
    <div class="submenu">
      <a href="index.php">View Store</a>
     
     
    </div>
  </div>

</div>

<a href="#" class="d-flex align-items-center" onclick="loadContent('customers.php')">
  <i class="fas fa-users"></i> Customers
</a>




<script>
   function toggleSubmenu(id) {
    const item = document.getElementById(id);
    item.classList.toggle('active');
  }
  function toggleSubmenu(id) {
    const item = document.getElementById(id);
    item.classList.toggle('active');
  }

  function loadContent(url) {
    fetch(url)
      .then(response => response.text())
      .then(html => {
        document.getElementById("main-content").innerHTML = html;
      })
      .catch(err => {
        document.getElementById("main-content").innerHTML = "<p>Error loading content</p>";
        console.error(err);
      });
  }
</script>
</body>
</html>

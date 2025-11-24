<?php
require 'inc/header.php';
require 'inc/sidebar.php';
// Users
$sqluser = $conn->prepare("SELECT * FROM users");
$sqluser->execute();
$username = $sqluser->rowCount();



// Database queries to fetch counts and sums
$sqlpro = $conn->prepare("SELECT * FROM product");
$sqlpro->execute();
$product = $sqlpro->rowCount();


$sqlpurchase = $conn->prepare("SELECT SUM(totalprice) AS total_purchase FROM purchase");
$sqlpurchase->execute();
$purchaseResult = $sqlpurchase->fetch(PDO::FETCH_ASSOC);
$totalPurchase = number_format($purchaseResult['total_purchase'], 0);

$sqlsales = $conn->prepare("SELECT SUM(totalprice) AS total_sales FROM sales");
$sqlsales->execute();
$salesResult = $sqlsales->fetch(PDO::FETCH_ASSOC);
$totalSales = number_format($salesResult['total_sales'], 0);

$sqlexpense = $conn->prepare("SELECT SUM(amount) AS total_amount FROM expenses");
$sqlexpense->execute();
$expenseResult = $sqlexpense->fetch(PDO::FETCH_ASSOC);
$totalExpense = number_format($expenseResult['total_amount'], 0);

?>

<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <!-- Dashboard Header -->
    <div class="page-header">
      <h3 class="page-title">
        Welcome, to Super Admin Dashboard - Today's Date: <?php echo date('F j, Y'); ?>
      </h3>
      <!-- <p class="text-muted">
        Here's an overview of the system's performance and analytics.
      </p> -->
    </div>

    <!-- Overview Section -->
    <div class="row grid-margin">
      <div class="col-md-3 col-sm-6">
        <div class="card">
          <div class="card-body">
            <p class="text-muted">Total Registered Products</p>
            <h3><?php echo $product; ?></h3>
            <p class="text-success">10% Increase</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="card">
          <div class="card-body">
            <p class="text-muted">Total Purchases</p>
            <h3><?php echo $totalPurchase; ?></h3>
            <p class="text-success">24.3% Increase</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="card">
          <div class="card-body">
            <p class="text-muted">Total Sales</p>
            <h3><?php echo $totalSales; ?></h3>
            <p class="text-success">12% Increase</p>
          </div>
        </div>
      </div>
      <div class="col-md-3 col-sm-6">
        <div class="card">
          <div class="card-body">
            <p class="text-muted">Total Expenses</p>
            <h3><?php echo $totalExpense; ?></h3>
            <p class="text-warning">24.3% Increase</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Analytics Section (Sample Charts) -->
    <div class="row">
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <canvas id="salesChart"></canvas>
          </div>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card">
          <div class="card-body">
            <canvas id="expensesChart"></canvas>
          </div>
        </div>
      </div>
    </div>

    <!-- Social Media Section -->
    <div class="row mt-4">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="d-md-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center mb-3 mb-md-0">
                <button class="btn btn-social-icon btn-facebook btn-rounded">
                  <i class="fab fa-facebook-f"></i>
                </button>
                <div class="ml-4">
                  <h5 class="mb-0">Facebook</h5>
                  <p class="mb-0">813 friends</p>
                </div>
              </div>
              <div class="d-flex align-items-center mb-3 mb-md-0">
                <button class="btn btn-social-icon btn-twitter btn-rounded">
                  <i class="fab fa-twitter"></i>
                </button>
                <div class="ml-4">
                  <h5 class="mb-0">Twitter</h5>
                  <p class="mb-0">9000 followers</p>
                </div>
              </div>
              <div class="d-flex align-items-center mb-3 mb-md-0">
                <button class="btn btn-social-icon btn-google btn-rounded">
                  <i class="fab fa-google-plus-g"></i>
                </button>
                <div class="ml-4">
                  <h5 class="mb-0">Google plus</h5>
                  <p class="mb-0">780 friends</p>
                </div>
              </div>
              <div class="d-flex align-items-center">
                <button class="btn btn-social-icon btn-linkedin btn-rounded">
                  <i class="fab fa-linkedin-in"></i>
                </button>
                <div class="ml-4">
                  <h5 class="mb-0">Linkedin</h5>
                  <p class="mb-0">1090 connections</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Footer -->
  <div class="footer">
    <div class="d-sm-flex justify-content-center justify-content-sm-between">
      <span class="text-muted text-center text-sm-left d-block d-sm-inline-block">© 2024 Your Company. All rights reserved.</span>
      <span class="float-none float-sm-right d-block mt-1 mt-sm-0 text-center">Handcrafted & made with <i class="mdi mdi-heart text-danger"></i></span>
    </div>
  </div>

  <?php
  require 'inc/footer.php';
  ?>

  <!-- Chart.js Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script>
    var ctxSales = document.getElementById('salesChart').getContext('2d');
    var salesChart = new Chart(ctxSales, {
      type: 'line',
      data: {
        labels: ['January', 'February', 'March', 'April', 'May'],
        datasets: [{
          label: 'Sales',
          data: [120, 150, 180, 220, 300],
          backgroundColor: 'rgba(0, 123, 255, 0.2)',
          borderColor: 'rgba(0, 123, 255, 1)',
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
      }
    });

    var ctxExpenses = document.getElementById('expensesChart').getContext('2d');
    var expensesChart = new Chart(ctxExpenses, {
      type: 'bar',
      data: {
        labels: ['January', 'February', 'March', 'April', 'May'],
        datasets: [{
          label: 'Expenses',
          data: [100, 130, 160, 200, 250],
          backgroundColor: 'rgba(255, 99, 132, 0.2)',
          borderColor: 'rgba(255, 99, 132, 1)',
          borderWidth: 2
        }]
      },
      options: {
        responsive: true,
      }
    });
  </script>

  <!-- Custom CSS -->
  <style>
    .card {
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
      border-radius: 10px;
    }

    .card-body h3 {
      font-size: 2rem;
      color: #343a40;
    }

    .badge-outline-success {
      background-color: #28a745;
      color: #fff;
    }

    .statistics-item i {
      font-size: 2rem;
      margin-right: 10px;
    }
  </style>
</div>
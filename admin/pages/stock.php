<?php
require 'inc/header.php';
require 'inc/sidebar.php';
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        Stock Panel
      </h3>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Stock</a></li>
          <li class="breadcrumb-item active" aria-current="page">View Stock</li>
        </ol>
      </nav>
    </div>
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">List of Stock Product</h4>
        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table id="order-listing" class="table">
                <thead>
                  <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Quantity</th>
                  </tr>
                </thead>
                <?php
                $sql = "SELECT *FROM stock";
                $sql = $conn->prepare($sql);
                $sql->execute();
                ?>
                <tbody>
                  <?php
                  if ($sql->rowCount() > 0) {
                    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                  ?>
                      <tr>
                        <td><?php echo $row['product_id'] ?></td>
                        <td><?php echo $row['product'] ?></td>
                        <td><?php echo $row['category'] ?></td>
                        <td><?php echo $row['quantity'] ?></td>
                      </tr>
                    <?php
                    }
                  } else {
                    ?>
                    <tr>
                      <td>Not Record Found</td>
                    </tr>
                  <?php
                  }
                  ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php
  require 'inc/footer.php';
  ?>
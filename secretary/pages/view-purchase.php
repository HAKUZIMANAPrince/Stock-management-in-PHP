<?php
require 'inc/header.php';
require 'inc/sidebar.php';
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        Purchase Panel
      </h3>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Purchase</a></li>
          <li class="breadcrumb-item active" aria-current="page">View Purchases</li>
        </ol>
      </nav>
    </div>
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">List of Purchase</h4>
        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table id="order-listing" class="table">
                <thead>
                  <tr>
                    <th>Product</th>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total Price</th>
                    <th>Payment</th>
                    <!-- <th>Action</th> -->
                  </tr>
                </thead>
                <?php
                $sql = "SELECT *FROM purchase";
                $sql = $conn->prepare($sql);
                $sql->execute();
                ?>
                <tbody>
                  <?php
                  if ($sql->rowCount() > 0) {
                    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                  ?>
                      <tr>
                        <td><?php echo $row['product'] ?></td>
                        <td><?php echo $row['date'] ?></td>
                        <td><?php echo $row['supplier'] ?></td>
                        <td><?php echo $row['quantity'] . " " . $row['category'] ?></td>
                        <td><?php echo $row['unitprice'] ?></td>
                        <td><?php echo $row['totalprice'] ?></td>
                        <td><?php echo $row['payment'] ?></td>

                        <td>
                          <form method="POST" action="add-purchase.php">
                            <!-- <button type="submit" name="edit" value="<?php //echo $row['purchase_id'] 
                                                                          ?>" class="btn btn-dark">
                                <i class="fas fa-pencil-alt btn-icon-append"></i>                          
                              </button> -->
                            <!-- <button type="submit" name="trash" onclick="return comfirm('Are you sure. You want to delete. This operation in undo')" value="<?php //echo $row['purchase_id'] 
                                                                                                                                                                ?>" class="btn btn-dark">
                              <i class="fas fa-trash-alt btn-icon-append"></i>
                            </button> -->
                          </form>
                        </td>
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
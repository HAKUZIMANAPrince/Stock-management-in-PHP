<?php
require 'inc/header.php';
require 'inc/sidebar.php';
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        Product Panel
      </h3>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Product</a></li>
          <li class="breadcrumb-item active" aria-current="page">View Product</li>
        </ol>
      </nav>
    </div>
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">List of Products</h4>
        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table id="order-listing" class="table">
                <thead>
                  <tr>
                    <th>Product Code</th>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <?php
                $sql = "SELECT *FROM product";
                $sql = $conn->prepare($sql);
                $sql->execute();
                ?>
                <tbody>
                  <?php
                  if ($sql->rowCount() > 0) {
                    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                  ?>
                      <tr>
                        <td><?php echo $row['prod_code'] ?></td>
                        <td><?php echo $row['prod_name'] ?></td>
                        <td><?php echo $row['prod_category'] ?></td>
                        <td>
                          <label class="badge badge-info"><?php echo $row['prod_status'] ?></label>
                        </td>
                        <td>
                          <form method="POST" action="add-product.php">
                            <button type="submit" name="edit" onclick="return comfirm('Are you sure. You want to edit. This operation is undo')" value="<?php echo $row['prod_id'] ?>" class="btn btn-dark">
                              <i class="fas fa-pencil-alt btn-icon-append"></i>
                            </button>
                            <button type="submit" name="trash" onclick="return comfirm('Are you sure. You want to delete. This operation is undo')" value="<?php echo $row['prod_id'] ?>" class="btn btn-dark">
                              <i class="fas fa-trash-alt btn-icon-append"></i>
                            </button>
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
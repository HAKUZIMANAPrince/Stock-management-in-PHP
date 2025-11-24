<?php
require 'inc/header.php';
require 'inc/sidebar.php';
?>
<?php
$prodname = "";
$prodcategory = "";
$prodstatus = "";
if (isset($_POST['trash'])) {

  $trash = $_POST['trash'];

  $s = $conn->prepare("SELECT *FROM purchase WHERE product_id=:trash");
  $s->bindParam(':trash', $trash);
  $s->execute();
  if ($s->rowCount() == 0) {
    $sql = $conn->prepare("DELETE FROM product WHERE prod_id=:trash");
    $sql->bindParam(':trash', $trash);
    $sql->execute();
    $sq = $conn->prepare("DELETE FROM stock WHERE product_id=:trash");
    $sq->bindParam(':trash', $trash);
    $sq->execute();

    if ($sql) {
      echo "<script>alert('Well done! Data has been deleted');self.location='view-product.php';</script>";
    } else {
      echo "<script>alert('Opps! Data has not been deleted');self.location='view-product.php';</script>";
    }
  } else {
    echo "<script>alert('Opps! Can not delete product that has record in purchase');self.location='view-product.php';</script>";
  }
}


if (isset($_POST['save'])) {

  $code = rand(1, 100);
  $codex = rand(1, 999999);
  $prod_code = 'RW' . $code . 'PROD' . $codex . 'AB';
  $prod_name = $_POST['name'];
  $prod_category = $_POST['category'];
  $prod_status = $_POST['status'];

  if (addProduct($prod_code, $prod_name, $prod_category, $prod_status, $conn)) {
    echo "<script>alert('Well done! Data has been inserted');self.location='view-product.php';</script>";
  } else {
    echo "<script>alert('Opps! Data has not been inserted');self.location='view-product.php';</script>";
  }
}

if (isset($_POST['edit'])) {

  $prod_id = $_POST['edit'];
  $update = true;

  $sql = "SELECT *FROM product WHERE prod_id = :prod_id";
  $sql = $conn->prepare($sql);
  $sql->bindParam(':prod_id', $prod_id);
  $sql->execute();
  while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
    $prodname = $row['prod_name'];
    $prodcategory = $row['prod_category'];
    $prodstatus = $row['prod_status'];
  }
}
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
          <li class="breadcrumb-item active" aria-current="page">Add Product</li>
        </ol>
      </nav>
    </div>
    <div class="row">
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">

            <h4 class="card-title">Add Product</h4>
            <form class="forms-sample" method="POST">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Product Name</label>
                    <div class="col-sm-9">
                      <input type="text" class="form-control" name="name" value="<?php echo $prodname ?>" placeholder="Enter Product Name" required />
                      <input type="hidden" name="id" value="<?php echo $prod_id ?>" />
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Category</label>
                    <div class="col-sm-9">
                      <select class="form-control" name="category" required>
                        <option selected disabled value="">---Select Product Category---</option>
                        <option <?php if ($prodcategory == 'Carton (Piece)') echo "selected" ?>>Carton (Piece)</option>
                        <option <?php if ($prodcategory == 'Sacs (Kg)') echo "selected" ?>>Sacs (Kg)</option>
                        <option <?php if ($prodcategory == 'Jerrican (L)') echo "selected" ?>>Jerrican (L)</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Status</label>
                    <div class="col-sm-9">
                      <select class="form-control" name="status" required>
                        <option selected disabled value="">---Select Product Status---</option>
                        <option <?php if ($prodstatus == 'Available') echo "selected" ?>> Available </option>
                        <option <?php if ($prodstatus == 'Not Available') echo "selected" ?>> Not Available </option>
                      </select>
                    </div>
                  </div>
                </div>
                <!-- <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Last Name</label>
                          <div class="col-sm-9">
                            <input type="text" class="form-control" />
                          </div>
                        </div>
                      </div> -->
              </div>
              <!-- <div class="form-group">
                <label for="">Description</label>
                <textarea class="form-control" name="description" rows="3" required><?php //echo $des 
                                                                                    ?></textarea>
              </div> -->
              <?php
              if ($update == false) :
              ?>
                <button type="submit" name="save" class="btn btn-primary mr-2">Save</button>
              <?php else : ?>
                <button type="submit" name="update" class="btn btn-success mr-2">Edit</button>
              <?php endif; ?>
            </form>
          </div>
        </div>
      </div>

      <?php

      if (isset($_POST['update'])) {

        $prod_id = $_POST['id'];
        $prod_name = $_POST['name'];
        $prod_category = $_POST['category'];
        $prod_status = $_POST['status'];
        $quantity = 0;

        $s = $conn->prepare("SELECT *FROM purchase WHERE product_id=:prod_id");
        $s->bindParam(':prod_id', $prod_id);
        $s->execute();
        if ($s->rowCount() == 0) {
          $sql = $conn->prepare("UPDATE product SET prod_name=:prod_name, prod_category=:prod_category, prod_status=:prod_status WHERE prod_id=:prod_id");
          $sql->bindParam(':prod_id', $prod_id);
          $sql->bindParam(':prod_name', $prod_name);
          $sql->bindParam(':prod_category', $prod_category);
          $sql->bindParam(':prod_status', $prod_status);
          $sql->execute();
          $update = $conn->prepare("UPDATE stock SET product=:prod_name, category=:prod_category WHERE product_id=:prod_id");
          $update->bindParam(':prod_id', $prod_id);
          $update->bindParam(':prod_name', $prod_name);
          $update->bindParam(':prod_category', $prod_category);
          //$update->bindParam(':quantity', $quantity);
          $update->execute();

          if ($sql && $update) {
            echo "<script>alert('Well done! Data has been updated');self.location='view-product.php';</script>";
          } else {
            echo "<script>alert('Opps! Data has not been updated');self.location='view-product.php';</script>";
          }
        } else {
          echo "<script>alert('Opps! Can not update product that has record in purchase');self.location='view-product.php';</script>";
        }
      }

      ?>
    </div>
  </div>
  <!-- content-wrapper ends -->
  <!-- partial:../../partials/_footer.html -->

  <?php
  require 'inc/footer.php';
  ?>
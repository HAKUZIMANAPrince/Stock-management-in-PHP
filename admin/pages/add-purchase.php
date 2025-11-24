<?php
require 'inc/header.php';
require 'inc/sidebar.php';
?>

<?php
$prodname = "";
$prodcategory = "";
$prodsupplier = "";
$prodquantity = "";
$produnitprice = "";
$prodtotalprice = "";
$prodpayment = "";

if (isset($_POST['trash'])) {
  try {
    $conn->beginTransaction();

    $trash = $_POST['trash'];

    $s = $conn->prepare("SELECT * FROM purchase WHERE purchase_id=:trash");
    $s->bindParam(':trash', $trash);
    $s->execute();
    $b = $s->fetch(PDO::FETCH_ASSOC);

    if ($b) {
      $product_id = $b['product_id'];
      $quantity = $b['quantity'];

      $check = $conn->prepare("SELECT * FROM stock WHERE product_id=:product_id");
      $check->bindParam(':product_id', $product_id);
      $check->execute();
      $fetch = $check->fetch(PDO::FETCH_ASSOC);

      $current = $fetch['quantity'];
      if ($current >= $quantity) {
        $newquantity = $current - $quantity;

        $update = $conn->prepare("UPDATE stock SET quantity=:newquantity WHERE product_id=:product_id");
        $update->bindParam(':newquantity', $newquantity);
        $update->bindParam(':product_id', $product_id);
        $update->execute();

        $credit = $conn->prepare("DELETE FROM credit WHERE purchase_id=:trash");
        $credit->bindParam(':trash', $trash);
        $credit->execute();

        $sql = $conn->prepare("DELETE FROM purchase WHERE purchase_id=:trash");
        $sql->bindParam(':trash', $trash);
        $sql->execute();

        $conn->commit();
        echo "<script>alert('Well done! Data has been deleted');self.location='view-purchase.php';</script>";
      } else {
        $conn->rollBack();
        echo "<script>alert('Not enough stock to undo purchase');self.location='view-purchase.php';</script>";
      }
    } else {
      echo "<script>alert('Purchase not found');self.location='view-purchase.php';</script>";
    }
  } catch (Exception $e) {
    $conn->rollBack();
    echo "<script>alert('Opps! Data has not been deleted');self.location='view-purchase.php';</script>";
  }
}



if (isset($_POST['save'])) {

  $product = $_POST['product'];
  $supplier = $_POST['supplier'];
  $quantity = $_POST['quantity'];
  $unitprice = $_POST['unit_price'];
  $totalprice = $_POST['total_price'];
  $payment = $_POST['payment'];
  $date = date('Y-m-d');

  if (addPurchase($product, $supplier, $quantity, $unitprice, $totalprice, $payment, $date, $conn)) {
    echo "<script>alert('Well done! Data has been inserted');self.location='view-purchase.php';</script>";
  } else {
    echo "<script>alert('Opps! Data has not been inserted');self.location='view-purchase.php';</script>";
  }
}
if (isset($_POST['edit'])) {

  $purchase_id = $_POST['edit'];
  $update = true;

  $sql = "SELECT *FROM purchase WHERE purchase_id=:purchase_id";
  $sql = $conn->prepare($sql);
  $sql->bindParam(':purchase_id', $purchase_id);
  $sql->execute();
  while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {

    $purchase_id = $row['purchase_id'];
    $prodname = $row['product'];
    $prodcategory = $row['category'];
    $prodsupplier = $row['supplier'];
    $prodquantity = $row['quantity'];
    $produnitprice = $row['unitprice'];
    $prodtotalprice = $row['totalprice'];
    $prodpayment = $row['payment'];
  }
}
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
          <li class="breadcrumb-item active" aria-current="page">Add Purchase</li>
        </ol>
      </nav>
    </div>
    <div class="row">
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Add Purchase</h4>
            <form class="forms-sample" method="POST">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Product Name</label>
                    <div class="col-sm-9">
                      <input type="hidden" name="purchase_id" value="<?php echo $purchase_id; ?>" />
                      <select class="js-example-basic-single w-100" name="product" required>
                        <option selected disabled value="">--- Select Product ---</option>
                        <?php
                        $sql = $conn->prepare("SELECT * FROM product WHERE prod_status='Available'");
                        $sql->execute();
                        while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                          $selected = ($prodname == $row['prod_name']) ? "selected" : "";
                          echo "<option $selected>{$row['prod_name']}</option>";
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Supplier</label>
                    <div class="col-sm-9">
                      <input type="text" class="form-control" name="supplier" placeholder="Enter Supplier Name"
                        value="<?php echo $prodsupplier ?>" required />

                    </div>
                  </div>
                </div>

              </div>
              <div class="row">

                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Quantity</label>
                    <div class="col-sm-9">
                      <input type="number" autocomplete="off" class="form-control" id="quantity"
                        oninput="calculateTotal()" name="quantity" placeholder="Enter Quantity"
                        value="<?php echo $prodquantity ?>" required />
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Unit Price</label>
                    <div class="col-sm-9">
                      <input type="text" class="form-control" id="unitPrice" oninput="calculateTotal()"
                        name="unit_price" placeholder="Enter Unit Price " value="<?php echo $produnitprice ?>"
                        required />
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Total Price</label>
                    <div class="col-sm-9">
                      <input type="text" class="form-control" id="totalPrice" name="total_price" readonly
                        value="<?php echo $prodtotalprice ?>" required />
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <!-- <div class="col-md-6">
                        <div class="form-group row">
                          <label class="col-sm-3 col-form-label">Purchase Date</label>
                          <div class="col-sm-9">
                            <input type="date" class="form-control" name="date" />
                          </div>
                        </div>
                      </div> -->
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Payment Method</label>
                    <div class="col-sm-9">
                      <select class="form-control" name="payment" required>
                        <option selected disabled value="">--- Select Payment Method ---</option>
                        <option <?php if ($prodpayment == "Credit")
                          echo "selected"; ?>>Credit</option>
                        <option <?php if ($prodpayment == "Cash")
                          echo "selected"; ?>>Cash</option>
                        <option <?php if ($prodpayment == "Mobile Money")
                          echo "selected"; ?>>Mobile Money</option>
                        <option <?php if ($prodpayment == "Bank Cheque")
                          echo "selected"; ?>>Bank Cheque</option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>
              <?php if ($update == false): ?>
                <button type="submit" name="save" class="btn btn-primary mr-2">Save</button>
              <?php else: ?>
                <button type="submit" name="update" class="btn btn-success mr-2">Edit</button>
              <?php endif; ?>
            </form>
            <?php

            if (isset($_POST['update'])) {

              $purchase_id = $_POST['purchase_id'];
              $product = $_POST['product'];
              $category = $_POST['category'];
              $supplier = $_POST['supplier'];
              $quantity = $_POST['quantity'];
              $unitprice = $_POST['unit_price'];
              $totalprice = $_POST['total_price'];
              $payment = $_POST['payment'];

              $sql = $conn->prepare("UPDATE purchase SET product=:product, category=:category, supplier=:supplier, quantity=:quantity, unitprice=:unitprice, totalprice=:totalprice, payment=:payment WHERE purchase_id=:purchase_id");
              $sql->bindParam(':product', $product);
              $sql->bindParam(':category', $category);
              $sql->bindParam(':supplier', $supplier);
              $sql->bindParam(':quantity', $quantity);
              $sql->bindParam(':unitprice', $unitprice);
              $sql->bindParam(':totalprice', $totalprice);
              $sql->bindParam(':payment', $payment);
              $sql->bindParam(':purchase_id', $purchase_id);
              $sql->execute();



              if ($sql) {
                echo "<script>alert('Well done! Data has been updated');self.location='view-purchase.php';</script>";
              } else {
                echo "<script>alert('Opps! Data has not been updated');self.location='view-purchase.php';</script>";
              }
            }
            ?>
          </div>
        </div>
      </div>
      <script>
        function calculateTotal() {
          var Quantity = document.getElementById("quantity").value;
          var unitPrice = document.getElementById("unitPrice").value;

          var totalPrice = Quantity * unitPrice;
          document.getElementById("totalPrice").value = totalPrice.toFixed(2);

        }
      </script>


    </div>
  </div>
  <!-- content-wrapper ends -->
  <!-- partial:../../partials/_footer.html -->

  <?php
  require 'inc/footer.php';
  ?>
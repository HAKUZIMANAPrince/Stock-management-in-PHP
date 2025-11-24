<?php
require 'inc/header.php';
require 'inc/sidebar.php';
?>
<?php
$amount = "";
$paid_to = "";
$reason = "";
$payment = "";
// if (isset($_POST['trash'])) {

//   $trash = $_POST['trash'];

//   $s = $conn->prepare("SELECT *FROM purchase WHERE product_id=:trash");
//   $s->bindParam(':trash', $trash);
//   $s->execute();
//   if ($s->rowCount() == 0) {
//     $sql = $conn->prepare("DELETE FROM product WHERE prod_id=:trash");
//     $sql->bindParam(':trash', $trash);
//     $sql->execute();
//     $sq = $conn->prepare("DELETE FROM stock WHERE product_id=:trash");
//     $sq->bindParam(':trash', $trash);
//     $sq->execute();

//     if ($sql) {
//       echo "<script>alert('Well done! Data has been deleted');self.location='view-product.php';</script>";
//     } else {
//       echo "<script>alert('Opps! Data has not been deleted');self.location='view-product.php';</script>";
//     }
//   } else {
//     echo "<script>alert('Opps! Can not delete product that has record in purchase');self.location='view-product.php';</script>";
//   }
// }


if (isset($_POST['save'])) {

  $amount = $_POST['amount'];
  $paid_to = $_POST['paid_to'];
  $reason = $_POST['reason'];
  $payment = $_POST['payment'];
  $date = date('Y-m-d');

  if (addExpense($amount, $paid_to, $reason, $payment, $date, $conn)) {
    echo "<script>alert('Well done! Data has been inserted');self.location='view-expenses.php';</script>";
  } else {
    echo "<script>alert('Opps! Data has not been inserted');self.location='view-expenses.php';</script>";
  }
}

// if (isset($_POST['edit'])) {

//   $prod_id = $_POST['edit'];
//   $update = true;

//   $sql = "SELECT *FROM product WHERE prod_id = :prod_id";
//   $sql = $conn->prepare($sql);
//   $sql->bindParam(':prod_id', $prod_id);
//   $sql->execute();
//   while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
//     $prodname = $row['prod_name'];
//     $prodcategory = $row['prod_category'];
//     $prodstatus = $row['prod_status'];
//     $des = $row['description'];
//   }
// }
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        Expense Panel
      </h3>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Expense</a></li>
          <li class="breadcrumb-item active" aria-current="page">Add Expense</li>
        </ol>
      </nav>
    </div>
    <div class="row">
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">

            <h4 class="card-title">Add Expense</h4>
            <form class="forms-sample" method="POST">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Amount</label>
                    <div class="col-sm-9">
                      <input type="number" class="form-control" name="amount" value="<?php echo $amount ?>" placeholder="Enter Amount" required />
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Paid To</label>
                    <div class="col-sm-9">
                      <input type="text" class="form-control" name="paid_to" value="<?php echo $paid_to ?>" placeholder="Enter Person Name" required />
                    </div>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Reason </label>
                    <div class="col-sm-9">
                      <select class="form-control" name="reason" required>
                        <option selected disabled value="">---Select Reason---</option>
                        <option value="House Rent"> House Rent </option>
                        <option value="Salary/Wage"> House Rent </option>
                        <option value="Tax Money"> Tax Money </option>
                        <option value="Other Reason"> Other Reason </option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Payment</label>
                    <div class="col-sm-9">
                      <select class="form-control" name="payment" required>
                        <option selected disabled value="">---Select Payment---</option>
                        <option value="Mobile Money"> Mobile Money </option>
                        <option value="Bank Cheque"> Bank Cheque </option>
                        <option value="Cash"> Cash </option>
                      </select>
                    </div>
                  </div>
                </div>
              </div>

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

      // if (isset($_POST['update'])) {

      //   $prod_id = $_POST['id'];
      //   $prod_name = $_POST['name'];
      //   $prod_category = $_POST['category'];
      //   $prod_status = $_POST['status'];
      //   $description = $_POST['description'];

      //   $sql = $conn->prepare("UPDATE product SET prod_name=:prod_name, prod_category=:prod_category, prod_status=:prod_status, description=:description WHERE prod_id=:prod_id");
      //   $sql->bindParam(':prod_id', $prod_id);
      //   $sql->bindParam(':prod_name', $prod_name);
      //   $sql->bindParam(':prod_category', $prod_category);
      //   $sql->bindParam(':prod_status', $prod_status);
      //   $sql->bindParam(':description', $description);
      //   $sql->execute();

      //   if ($sql) {
      //     echo "<script>alert('Well done! Data has been updated');self.location='view-product.php';</script>";
      //   } else {
      //     echo "<script>alert('Opps! Data has not been updated');self.location='view-product.php';</script>";
      //   }
      // }
      ?>
    </div>
  </div>
  <!-- content-wrapper ends -->
  <!-- partial:../../partials/_footer.html -->

  <?php
  require 'inc/footer.php';
  ?>
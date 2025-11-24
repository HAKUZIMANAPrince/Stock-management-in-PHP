<?php
require 'inc/header.php';
require 'inc/sidebar.php';
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        Credit Panel
      </h3>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Credit</a></li>
          <li class="breadcrumb-item active" aria-current="page">View Credit</li>
        </ol>
      </nav>
    </div>
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">List of Credit</h4>
        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table class="table" id="order-listing">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Supplier</th>
                    <th>Total Amount</th>
                    <th>Paid Amount</th>
                    <th>Remaining Amount</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php
                  $stmt = $conn->prepare("SELECT * FROM credit");
                  $stmt->execute();
                  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    $remaining_amount = $row['amount'] - $row['paid'];
                    echo "<tr>";
                    echo "<td class='font-weight-bold'>{$row['date']}</td>";
                    echo "<td class='font-weight-bold'>{$row['supplier']}</td>";
                    echo "<td class='font-weight-bold'>" . number_format($row['amount']) . "</td>";
                    echo "<td class='font-weight-bold'>" . number_format($row['paid']) . "</td>";
                    echo "<td class='font-weight-bold'>" . number_format($remaining_amount) . "</td>";
                    echo "<td><label class='badge badge-" . ($row['status'] == 'Completed' ? 'success' : ($row['status'] == 'Partial' ? 'warning' : 'danger')) . " badge-pill'>{$row['status']}</label></td>";
                    echo "<td>";
                    if ($row['status'] != 'Completed') {
                      echo "<button type='button' class='btn btn-primary pay-btn' data-id='{$row['purchase_id']}' data-remaining='{$remaining_amount}'>Pay</button>";
                    }
                    echo "</td>";
                    echo "</tr>";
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

  <!-- Modal -->
  <div class="modal fade" id="payModal" tabindex="-1" role="dialog" aria-labelledby="payModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="payModalLabel">Make Payment</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form id="payForm" method="POST">
            <input type="hidden" name="purchase_id" id="purchaseId">
            <div class="form-group">
              <label for="amount">Enter Payment Amount</label>
              <input type="number" class="form-control" name="payment_amount" id="paymentAmount" required>
            </div>
            <button type="submit" class="btn btn-primary">Submit Payment</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php
  require 'inc/footer.php';
  ?>

  <script>
    document.querySelectorAll('.pay-btn').forEach(button => {
      button.addEventListener('click', function() {
        const purchaseId = this.getAttribute('data-id');
        const remainingAmount = this.getAttribute('data-remaining');
        document.getElementById('purchaseId').value = purchaseId;
        document.getElementById('paymentAmount').max = remainingAmount;
        $('#payModal').modal('show');
      });
    });
  </script>

  <?php

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $purchase_id = $_POST['purchase_id'];
    $payment_amount = $_POST['payment_amount'];

    // Retrieve the current credit record
    $stmt = $conn->prepare("SELECT * FROM credit WHERE purchase_id=:purchase_id");
    $stmt->bindParam(':purchase_id', $purchase_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $new_payment_amount = $row['paid'] + $payment_amount;
    $payment_status = 'Pending';

    if ($new_payment_amount >= $row['amount']) {
      $payment_status = 'Completed';
    } elseif ($new_payment_amount > 0) {
      $payment_status = 'Partial';
    }

    // Update the credit record
    $update = $conn->prepare("UPDATE credit SET paid=:payment_amount, status=:payment_status WHERE purchase_id=:purchase_id");
    $update->bindParam(':payment_amount', $new_payment_amount);
    $update->bindParam(':payment_status', $payment_status);
    $update->bindParam(':purchase_id', $purchase_id);
    $update->execute();


    if ($update) {
      echo "<script>alert('Payment Successful');self.location='credit.php';</script>";
    } else {
      echo "<script>alert('Payment Failed');self.location='credit.php';</script>";
    }
  }
  ?>
<?php
require 'inc/header.php';
require 'inc/sidebar.php';


?>

<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        Sales Panel
      </h3>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Sales</a></li>
          <li class="breadcrumb-item active" aria-current="page">View Sales</li>
        </ol>
      </nav>
    </div>
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">List of Sales</h4>
        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table id="order-listing" class="table">
                <thead>
                  <tr>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Unit Price</th>
                    <th>Total Price</th>
                    <th>Date</th>
                    <th>Payment</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <?php
                $sql = "SELECT * FROM sales GROUP BY invoice_id";
                $sql = $conn->prepare($sql);
                $sql->execute();
                ?>
                <tbody>
                  <?php
                  if ($sql->rowCount() > 0) {
                    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                  ?>
                      <tr>
                        <td><?php echo $row['customer'] ?></td>
                        <td><?php echo $row['product'] ?></td>
                        <td><?php echo $row['quantity'] . " " . $row['category'] ?></td>
                        <td><?php echo number_format($row['unitprice']) ?></td>
                        <td><?php echo number_format($row['totalprice']) ?></td>
                        <td><?php echo $row['date'] ?></td>
                        <td><?php echo $row['payment'] ?></td>
                        <td>
                          <form action="invoice.php" method="post">
                            <button type="submit" class="btn btn-dark" data-toggle="modal" data-target="#invoiceModal" name="invoiceid" value="<?php echo $row['invoice_id']; ?>">
                              View
                            </button>
                          </form>

                        </td>
                      </tr>
                    <?php
                    }
                  } else {
                    ?>
                    <tr>
                      <td colspan="8">No Record Found</td>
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
  <!-- <script src="https://code.jquery.com/jquery-3.7.1.js"></script> -->
  <script type="text/javascript">
    // $(document).ready(function() {
    //   $("#showinvoice").on("click", function(e) {
    //     var invoice = $("#showinvoice").val();
    //     $.ajax({
    //       url: 'fetch_invoice_details.php',
    //       method: 'POST',
    //       data: {
    //         invoice_id: invoice,
    //       },
    //       success: function(result) {
    //         $("#productDetails").html(result);
    //       }
    //     });
    //   })

    //   // $("#productDetails").on("click", function(e) {
    //   //   $.ajax({
    //   //     url: 'show-data.php',
    //   //     method: 'post',
    //   //     success: function(result) {
    //   //       $("#result").html(result);
    //   //     }
    //   //   });
    //   // })
    // });
  </script>
  <?php
  require 'inc/footer.php';
  ?>
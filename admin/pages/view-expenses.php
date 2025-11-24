<?php
require 'inc/header.php';
require 'inc/sidebar.php';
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
          <li class="breadcrumb-item active" aria-current="page">View Expense</li>
        </ol>
      </nav>
    </div>
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">List of Expense</h4>
        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table id="order-listing" class="table">
                <thead>
                  <tr>
                    <th>Date</th>
                    <th>Paid By</th>
                    <th>Amount</th>
                    <th>Paid To</th>
                    <th>Reason</th>
                    <th>Payment</th>
                    <!-- <th>Action</th> -->
                  </tr>
                </thead>
                <?php
                $sql = "SELECT *FROM expenses";
                $sql = $conn->prepare($sql);
                $sql->execute();
                ?>
                <tbody>
                  <?php
                  if ($sql->rowCount() > 0) {
                    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                  ?>
                      <tr>
                        <td><?php echo $row['date'] ?></td>
                        <td><?php echo $row['paid_by'] ?></td>
                        <td><?php echo number_format($row['amount']) ?></td>
                        <td><?php echo $row['paid_to'] ?></td>
                        <td><?php echo $row['reason'] ?></td>
                        <td><?php echo $row['payment'] ?></td>

                        <!-- <td>
                          <form method="POST" action="add-expenses.php">
                            <button type="submit" name="edit" value="<?php //echo $row['id'] 
                                                                      ?>" class="btn btn-dark">
                              <i class="fas fa-pencil-alt btn-icon-append"></i>
                            </button>
                            <button type="submit" name="trash" value="<?php //echo $row['id'] 
                                                                      ?>" class="btn btn-dark">
                              <i class="fas fa-trash-alt btn-icon-append"></i>
                            </button>
                          </form>
                        </td> -->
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
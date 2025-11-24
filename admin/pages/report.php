<?php
require 'inc/header.php';
require 'inc/sidebar.php';
?>

<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        Reports
      </h3>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Reports</a></li>
          <li class="breadcrumb-item active" aria-current="page">Report Panel</li>
        </ol>
      </nav>
    </div>
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col-md-10 mx-auto">
                <ul class="nav nav-pills nav-pills-custom" id="pills-tab-custom" role="tablist">
                  <li class="nav-item">
                    <a class="nav-link <?php if (isset($_POST['filterPurchase'])) echo 'active'; ?>" id="pills-purchase-tab-custom" data-toggle="pill" href="#pills-purchase" role="tab" aria-controls="pills-purchase" aria-selected="true">
                      Purchase Report
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link <?php if (isset($_POST['filterSales'])) echo 'active'; ?>" id="pills-sales-tab-custom" data-toggle="pill" href="#pills-sales" role="tab" aria-controls="pills-sales" aria-selected="false">
                      Sales Report
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="pills-stock-tab-custom" data-toggle="pill" href="#pills-stock" role="tab" aria-controls="pills-stock" aria-selected="false">
                      Stock Report
                    </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" id="pills-profit-tab-custom" data-toggle="pill" href="#pills-profit" role="tab" aria-controls="pills-profit" aria-selected="false">
                      Overview Report
                    </a>
                  </li>
                </ul>
                <div class="tab-content tab-content-custom-pill" id="pills-tabContent-custom">
                  <div class="tab-pane fade <?php if (isset($_POST['filterPurchase'])) echo 'show active'; ?>" id="pills-purchase" role="tabpanel" aria-labelledby="pills-purchase-tab-custom">
                    <form class="form-inline my-3" method="POST">
                      <input type="hidden" name="currentTab" value="pills-purchase">
                      <div class="form-group mr-2">
                        <label for="purchaseStartDate" class="mr-2">Start Date:</label>
                        <input type="date" class="form-control" id="purchaseStartDate" name="start_date" required>
                      </div>
                      <div class="form-group mr-2">
                        <label for="purchaseEndDate" class="mr-2">End Date:</label>
                        <input type="date" class="form-control" id="purchaseEndDate" name="end_date" required>
                      </div>
                      <div class="form-group mr-2">
                        <label for="purchaseReportType" class="mr-2">Type:</label>
                        <select class="form-control" id="purchaseReportType" name="type" required>
                          <option selected disabled value="">--Payment Method--</option>
                          <option value="All">All</option>
                          <option value="Cash">Cash</option>
                          <option value="Mobile Money">Mobile Money</option>
                        </select>
                      </div>
                      <button type="submit" name="filterPurchase" class="btn btn-primary">Filter</button>
                    </form>
                    <?php
                    if (isset($_POST['filterPurchase'])) {
                      $start = $_POST['start_date'];
                      $end = $_POST['end_date'];
                      $type = $_POST['type'];

                      if ($type === 'All') {
                        $sql = $conn->prepare("SELECT * FROM purchase WHERE date BETWEEN :start_date AND :end_date AND payment IN ('Cash', 'Mobile Money')");
                      } else {
                        $sql = $conn->prepare("SELECT * FROM purchase WHERE payment = :type AND date BETWEEN :start_date AND :end_date");
                        $sql->bindParam(':type', $type);
                      }

                      $sql->bindParam(':start_date', $start);
                      $sql->bindParam(':end_date', $end);
                      $sql->execute();
                    ?>
                      <button class="btn btn-success my-3" onclick="exportTableToPDF('tableExport1', 'Purchase Report', '<?php echo $start; ?>', '<?php echo $end; ?>')">Export to PDF</button>


                      <table class="table table-striped" id="order-listing" name="tableExport1">
                        <thead>
                          <tr>
                            <th>Date</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                            <th>Payment</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if ($sql->rowCount() > 0) {
                            while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                          ?>
                              <tr>
                                <td><?php echo $row['date'] ?></td>
                                <td><?php echo $row['product'] ?></td>
                                <td><?php echo $row['quantity'] . "" . $row['category'] ?></td>
                                <td><?php echo number_format($row['unitprice'], 0) ?></td>
                                <td><?php echo number_format($row['totalprice'], 0) ?></td>
                                <td><?php echo $row['payment'] ?></td>
                              </tr>
                            <?php
                            }
                          } else {
                            ?>
                            <tr>
                              <td colspan="4">No data</td>
                            </tr>
                        <?php
                          }
                        }
                        ?>
                        </tbody>
                      </table>
                  </div>

                  <div class="tab-pane fade <?php if (isset($_POST['filterSales'])) echo 'show active'; ?>" id="pills-sales" role="tabpanel" aria-labelledby="pills-sales-tab-custom">
                    <form class="form-inline my-3" method="POST">
                      <input type="hidden" name="currentTab" value="pills-sales">
                      <div class="form-group mr-2">
                        <label for="salesStartDate" class="mr-2">Start Date:</label>
                        <input type="date" class="form-control" id="salesStartDate" name="start_date" required>
                      </div>
                      <div class="form-group mr-2">
                        <label for="salesEndDate" class="mr-2">End Date:</label>
                        <input type="date" class="form-control" id="salesEndDate" name="end_date" required>
                      </div>
                      <div class="form-group mr-2">
                        <label for="salesReportType" class="mr-2">Type:</label>
                        <select class="form-control" id="salesReportType" name="type" required>
                          <option selected disabled value="">--Payment Method--</option>
                          <option value="All">All</option>
                          <option value="Cash">Cash</option>
                          <option value="Mobile Money">Mobile Money</option>
                        </select>
                      </div>
                      <button type="submit" name="filterSales" class="btn btn-primary">Filter</button>
                    </form>
                    <?php
                    if (isset($_POST['filterSales'])) {
                      $start = $_POST['start_date'];
                      $end = $_POST['end_date'];
                      $type = $_POST['type'];

                      if ($type === 'All') {
                        $sql = $conn->prepare("SELECT * FROM sales WHERE date BETWEEN :start_date AND :end_date AND payment IN ('Cash', 'Mobile Money')");
                      } else {
                        $sql = $conn->prepare("SELECT * FROM sales WHERE payment = :type AND date BETWEEN :start_date AND :end_date");
                        $sql->bindParam(':type', $type);
                      }

                      $sql->bindParam(':start_date', $start);
                      $sql->bindParam(':end_date', $end);
                      $sql->execute();

                      // Initialize total sales amount
                      $total_sales_money = 0;
                    ?>
                      <button class="btn btn-success my-3" onclick="exportTableToPDF('tableExport2', 'Sales Report', '<?php echo $start; ?>', '<?php echo $end; ?>')">Export to PDF</button>

                      <table class="table table-striped" id="order-listing" name="tableExport2">
                        <thead>
                          <tr>
                            <th>Id</th>
                            <th>Date</th>
                            <th>Invoice</th>
                            <th>Customer</th>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price</th>
                            <th>Total Price</th>
                            <th>Payment</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if ($sql->rowCount() > 0) {
                            while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                              $total_sales_money += $row['totalprice']; // Sum up the total sales
                          ?>
                              <tr>
                                <td><?php echo htmlspecialchars($row['sales_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['date']); ?></td>
                                <td><?php echo htmlspecialchars($row['invoice_id']); ?></td>
                                <td><?php echo htmlspecialchars($row['customer']); ?></td>
                                <td><?php echo htmlspecialchars($row['product']); ?></td>
                                <td><?php echo htmlspecialchars($row['quantity'] . " " . $row['category']); ?></td>
                                <td><?php echo number_format($row['unitprice'], 0); ?></td>
                                <td><?php echo number_format($row['totalprice'], 0); ?></td>
                                <td><?php echo htmlspecialchars($row['payment']); ?></td>
                              </tr>
                            <?php
                            } ?>
                            <tr>
                              <td>TOTAL <?php echo number_format($total_sales_money, 0); ?></td>
                            </tr>
                          <?php
                          } else {
                          ?>
                            <tr>
                              <td colspan="8">No data</td>
                            </tr>
                          <?php
                          }
                          ?>
                        </tbody>
                      </table>
                    <?php
                    }
                    ?>
                  </div>


                  <div class="tab-pane fade <?php if (isset($_POST['filterStock'])) echo 'show active'; ?>" id="pills-stock" role="tabpanel" aria-labelledby="pills-stock-tab-custom">
                    <form class="form-inline my-3" method="post">
                      <input type="hidden" name="currentTab" value="pills-stock">
                      <div class="form-group mr-2">
                        <label for="stockStartDate" class="mr-2">Start Date:</label>
                        <input type="date" class="form-control" id="stockStartDate" name="start_date" required>
                      </div>
                      <div class="form-group mr-2">
                        <label for="stockEndDate" class="mr-2">End Date:</label>
                        <input type="date" class="form-control" id="stockEndDate" name="end_date" required>
                      </div>
                      <button type="submit" name="filterStock" class="btn btn-primary">Filter</button>
                    </form>

                    <?php
                    if (isset($_POST['filterStock'])) {
                      $start = $_POST['start_date'];
                      $end = $_POST['end_date'];

                      // Assuming your database connection is stored in $conn
                      $sql = $conn->prepare("
      SELECT 
        p.product_id, 
        p.quantity AS purchase_quantity,
        p.category AS category, 
        s.quantity AS sold_quantity, 
        p.product AS warehouse_name,
        pr.prod_code AS product_code,
        st.quantity AS current_quantity 
      FROM purchase p
      INNER JOIN sales s ON p.product_id = s.product_id
      INNER JOIN stock st ON p.product_id = st.product_id
      INNER JOIN product pr ON p.product_id = pr.prod_id
      WHERE p.date BETWEEN :start_date AND :end_date
      GROUP BY p.product_id, p.product
    ");
                      $sql->bindParam(':start_date', $start);
                      $sql->bindParam(':end_date', $end);
                      $sql->execute();
                    ?>

                      <button class="btn btn-success my-3" onclick="exportTableToPDF('tableExport3', 'Stock Report', '<?php echo $start; ?>', '<?php echo $end; ?>')">Export to PDF</button>


                      <table class="table table-striped" id="order-listing" name="tableExport3">
                        <thead>
                          <tr>
                            <th>Product ID</th>
                            <th>Product</th>
                            <th>Purchase Quantity</th>
                            <th>Sold Quantity</th>
                            <th>Warehouse</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          if ($sql->rowCount() > 0) {
                            while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                          ?>
                              <tr>
                                <td><?php echo $row['product_code'] ?></td>
                                <td><?php echo $row['warehouse_name'] ?></td>
                                <td><?php echo $row['purchase_quantity'] . "" . $row['category'] ?></td>
                                <td><?php echo $row['sold_quantity'] . "" . $row['category'] ?></td>
                                <td><?php echo $row['current_quantity'] . "" . $row['category'] ?></td>
                              </tr>

                          <?php
                            }
                          } else {
                            echo "<tr><td colspan='4'>No records found</td></tr>";
                          }
                          ?>
                        </tbody>
                      </table>
                    <?php } ?>
                  </div>


                  <div class="tab-pane fade <?php if (isset($_POST['filterProfit'])) echo 'show active'; ?>" id="pills-profit" role="tabpanel" aria-labelledby="pills-profit-tab-custom">
                    <form class="form-inline my-3" method="POST">
                      <input type="hidden" name="currentTab" value="pills-profit">
                      <div class="form-group mr-2">
                        <label for="profitStartDate" class="mr-2">Start Date:</label>
                        <input type="date" class="form-control" id="profitStartDate" name="start_date" required>
                      </div>
                      <div class="form-group mr-2">
                        <label for="profitEndDate" class="mr-2">End Date:</label>
                        <input type="date" class="form-control" id="profitEndDate" name="end_date" required>
                      </div>
                      <!-- <div class="form-group mr-2">
                        <label for="profitReportType" class="mr-2">Type:</label>
                        <select class="form-control" id="profitReportType" name="type">
                          <option value="All">All</option>
                          <option value="Cash">Cash</option>
                          <option value="Mobile Money">Mobile Money</option>
                          <option value="Bank Cheque">Bank Cheque</option>
                        </select>
                      </div> -->
                      <button type="submit" name="filterProfit" class="btn btn-primary">Filter</button>
                    </form>
                    <?php
                    if (isset($_POST['filterProfit'])) {
                      $start = $_POST['start_date'];
                      $end = $_POST['end_date'];
                      // $type = $_POST['type'];


                      $sales = $conn->prepare('SELECT * FROM sales WHERE date BETWEEN ? AND ?');
                      $sales->execute([$start, $end]);
                      $sales_data = $sales->fetchAll(PDO::FETCH_ASSOC);

                      $total_sales = 0;
                      $total_quantity = 0;

                      foreach ($sales_data as $s) {
                        $total_sales += $s['totalprice'];
                        $total_quantity += $s['quantity'];
                      }

                      $purchase = $conn->prepare('SELECT * FROM purchase WHERE product_id IN (SELECT product_id FROM sales WHERE date BETWEEN ? AND ?)');
                      $purchase->execute([$start, $end]);
                      $purchase_data = $purchase->fetchAll(PDO::FETCH_ASSOC);

                      $total_purchase_cost = 0;

                      foreach ($purchase_data as $p) {
                        $unit_price = $p['unitprice'];
                        $quantity = 0;

                        // Find corresponding quantity for this product_id in sales data
                        foreach ($sales_data as $s) {
                          if ($s['product_id'] == $p['product_id']) {
                            $quantity = $s['quantity'];
                          }
                        }

                        $total_purchase_cost += $unit_price * $quantity;
                      }

                      $expenses = $conn->prepare('SELECT SUM(amount) as total_expense FROM expenses WHERE date BETWEEN ? AND ?');
                      $expenses->execute([$start, $end]);
                      $total_expenses = $expenses->fetchColumn();

                      $total_profit = $total_sales - $total_purchase_cost;
                      $net_profit = $total_profit - $total_expenses;


                    ?>
                      <button class="btn btn-success my-3" onclick="exportTableToPDF('tableExport4', 'Profit Report', '<?php echo $start; ?>', '<?php echo $end; ?>')">Export to PDF</button>

                      <table class="table table-striped" id="order-listing" name="tableExport4">
                        <thead>
                          <tr>
                            <th>Total Purchase</th>
                            <th>Total Sales</th>
                            <th>Total Expense</th>
                            <th>Total Profit</th>
                            <th>Net Profit</th>
                          </tr>
                        </thead>
                        <tbody>
                          <tr>
                            <td><?php echo number_format($total_purchase_cost, 2);
                                ?></td>
                            <td><?php echo number_format($total_sales, 2); ?></td>
                            <td><?php echo number_format($total_expenses, 2); ?></td>
                            <td><?php echo number_format($total_profit, 2); ?></td>
                            <td><?php echo number_format($net_profit, 2); ?></td>
                          </tr>
                        </tbody>
                      </table>
                    <?php
                    }
                    ?>
                  </div>





                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <?php
  require 'inc/footer.php';
  ?>
</div>
<script>
  document.addEventListener("DOMContentLoaded", function() {
    // Get the current tab from URL parameters or form
    const currentTab = "<?php echo isset($_POST['currentTab']) ? $_POST['currentTab'] : 'pills-purchase'; ?>";
    if (currentTab) {
      document.querySelectorAll('.nav-link').forEach(function(link) {
        link.classList.remove('active');
      });
      document.querySelector(`#${currentTab}-tab-custom`).classList.add('active');

      document.querySelectorAll('.tab-pane').forEach(function(tab) {
        tab.classList.remove('show', 'active');
      });
      document.querySelector(`#${currentTab}`).classList.add('show', 'active');
    }

    document.querySelectorAll('form').forEach(function(form) {
      form.addEventListener('submit', function() {
        const activeTab = document.querySelector('.nav-link.active').getAttribute('id').replace('-tab-custom', '');
        form.querySelector('input[name="currentTab"]').value = activeTab;
      });
    });
  });



  async function exportTableToPDF(tableName, reportTitle, startDate, endDate) {
    const {
      jsPDF
    } = window.jspdf;
    const table = document.querySelector(`table[name="${tableName}"]`);

    if (table) {
      // Set the font size to 10 for the table content
      const originalFontSize = window.getComputedStyle(table).fontSize; // Store the original font size
      table.style.fontSize = '10px'; // Set font size to 10px

      html2canvas(table).then(canvas => {
        const imgData = canvas.toDataURL('image/png');
        const pdf = new jsPDF();

        const pageHeight = pdf.internal.pageSize.height;
        let yPosition = 30; // Initial Y position for the content
        const contentHeight = canvas.height * 190 / canvas.width; // Calculate content height based on canvas aspect ratio

        // Add custom header with report title and dates
        pdf.text(reportTitle, 10, 10);
        pdf.text(`From: ${startDate} To: ${endDate}`, 10, 20);

        // Define new dimensions for the image
        const imgWidth = 200; // Adjust width as needed
        const imgHeight = (canvas.height * imgWidth) / canvas.width; // Maintain aspect ratio

        // If the content fits on one page, add it directly
        if (contentHeight <= pageHeight - yPosition) {
          pdf.addImage(imgData, 'PNG', 10, yPosition, imgWidth, imgHeight);
        } else {
          let remainingHeight = contentHeight;

          // Add first page
          pdf.addImage(imgData, 'PNG', 10, yPosition, imgWidth, Math.min(imgHeight, pageHeight - yPosition));
          remainingHeight -= pageHeight - yPosition;

          // Continue adding pages as long as there's remaining content
          while (remainingHeight > 0) {
            pdf.addPage();
            yPosition = 10; // Reset Y position for new page
            pdf.addImage(imgData, 'PNG', 10, yPosition, imgWidth, Math.min(remainingHeight, pageHeight - yPosition));
            remainingHeight -= pageHeight;
          }
        }

        // Save the PDF
        pdf.save(`${reportTitle}.pdf`);

        // Restore the original font size
        table.style.fontSize = originalFontSize;
      });
    } else {
      console.error('Table not found: ' + tableName);
    }
  }



  // async function exportTableToPDF(tableName, filename, startDate, endDate) {
  //   const {
  //     jsPDF
  //   } = window.jspdf;
  //   const table = document.querySelector(`table[name="${tableName}"]`);

  //   if (table) {
  //     // Capture the table as an image
  //     html2canvas(table).then(canvas => {
  //       const imgData = canvas.toDataURL('image/png');
  //       const pdf = new jsPDF();

  //       // Add header to PDF
  //       pdf.setFontSize(18);
  //       pdf.text(filename, 14, 20);
  //       pdf.setFontSize(12);
  //       pdf.text(`Start Date: ${startDate}`, 14, 30);
  //       pdf.text(`End Date: ${endDate}`, 14, 40);

  //       // Add image to PDF
  //       pdf.addImage(imgData, 'PNG', 10, 50, 190, 0);

  //       // Save the PDF
  //       pdf.save(filename + '.pdf');
  //     });
  //   } else {
  //     console.error('Table not found: ' + tableName);
  //   }
  // }

  // Example of calling the export function when filtering Sales
  // <?php //if (isset($_POST['filterPurchase'])): 
      ?>
  //   document.addEventListener("DOMContentLoaded", function() {
  //     const exportButton = document.createElement('button');
  //     exportButton.className = 'btn btn-success';
  //     exportButton.textContent = 'Export Purchase Rept to PDF';
  //     exportButton.onclick = function() {
  //       const startDate = "<?php //echo $_POST['start_date']; 
                              ?>";
  //       const endDate = "<?php //echo $_POST['end_date']; 
                            ?>";
  //       exportTableToPDF('tableExport1', 'Purchase Report', startDate, endDate);
  //     };
  //     document.querySelector('#pills-purchase').appendChild(exportButton);
  //   });
  // <?php //endif; 
      ?>

  // Similarly, you can do this for the other tabs
</script>
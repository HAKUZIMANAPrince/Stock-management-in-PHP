<?php
if (!isset($_POST['invoiceid'])) {
  echo "<script>alert('You can not access this page');self.location='dashboard.php';</script>";
}

require 'inc/config.php';
$invoice_id = $_POST['invoiceid'];
$header = $conn->prepare("SELECT * FROM sales WHERE invoice_id=:invoice_id");
$header->bindParam(':invoice_id', $invoice_id);
$header->execute();
$fet = $header->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="images/logo.svg" />

  <title>AB || Stock Management</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
      min-height: 100vh;
      background-color: #f5f5f5;
    }

    .container {
      width: 210mm;
      padding: 20px;
      padding-left: 30px;
      background: white;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }

    .header,
    .footer {
      margin-bottom: 20px;
    }

    .header h1 {
      margin: 0;
      color: #4CAF50;
    }

    .header p,
    .footer p {
      margin: 0px 0;
    }

    .details,
    .items,
    .totals {
      width: 100%;
      margin-bottom: 20px;
    }

    .items th {
      background-color: #4CAF50;
      color: white;
    }

    th,
    td {
      border: 1px solid #ddd;
      padding: 8px;
      text-align: left;
    }

    .totals td {
      text-align: right;
    }

    .buttons {
      text-align: center;
      margin-bottom: 20px;
    }

    .buttons button,
    a {
      padding: 10px 20px;
      margin: 5px;
      border: none;
      background-color: #4CAF50;
      color: white;
      cursor: pointer;
      border-radius: 5px;
      text-decoration: none;
    }

    .buttons button:hover {
      background-color: #45a049;
    }

    @media print {
      .buttons {
        display: none;
      }

      body {
        margin: 0;
      }

      .container {
        box-shadow: none;
        width: auto;
        padding-left: 0;
      }

      /* Specific styles for POS printing */
      .pos-print .container {
        width: 80mm;
        margin: 0;
        padding: 0;
      }

      .pos-print th,
      .pos-print td {
        font-size: 12px;
        padding: 4px;
      }
    }
  </style>
</head>

<body>

  <div class="buttons">
    <button><a href="view-sales.php">Close</a></button>
    <button onclick="printA4()">Print A4</button>
    <button onclick="printPOS()">Print POS</button>
  </div>

  <div class="container" id="printArea">
    <div class="header">
      <h1>AB DEVS COMPANY LTD</h1>
      <p>Address: Kigali City, Rwanda</p>
      <p>Tel: 0790913513</p>
      <p>Email: abdevs@gmail.com</p>
      <p>TIN: 112096040</p>
    </div>

    <div class="details">
      <p><strong>INVOICE NO: </strong> <?php echo $fet['invoice_id'] ?></p>
      <p><strong>Date: </strong> <?php echo $fet['date'] ?></p>
      <p><strong>CLIENT: </strong><?php echo $fet['customer'] ?></p>
    </div>

    <table class="items">
      <thead>
        <tr>
          <th>Product Code</th>
          <th>Product Name</th>
          <th>Qty</th>
          <th>Unit Price</th>
          <th>Total Price</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $invoice_id = $_POST['invoiceid'];
        $sql = $conn->prepare("SELECT * FROM sales WHERE invoice_id=:invoice_id");
        $sql->bindParam(':invoice_id', $invoice_id);
        $sql->execute();
        $total = 0;
        while ($fetch = $sql->fetch(PDO::FETCH_ASSOC)) {
          $prod_id = $fetch['product_id'];
          $s = $conn->prepare("SELECT * FROM product WHERE prod_id=:product_id");
          $s->bindParam(':product_id', $prod_id);
          $s->execute();
          $r = $s->fetch(PDO::FETCH_ASSOC);
        ?>
          <tr>
            <td><?php echo $r['prod_code'] ?></td>
            <td><?php echo $fetch['product'] ?></td>
            <td><?php echo $fetch['quantity'] ?></td>
            <td><?php echo $fetch['unitprice'] ?></td>
            <td><?php echo $fetch['totalprice'] ?></td>
          </tr>
        <?php
          $total += $fetch['totalprice'];
        }
        ?>
      </tbody>
    </table>

    <table class="totals">
      <tbody>
        <tr>
          <th>Total Rwf</th>
          <td><?php echo $total; ?></td>
        </tr>

      </tbody>
    </table>

    <div class="footer">
      <p><strong>Powered by AB Devs COMPANY LTD</strong></p>
    </div>
  </div>

  <script>
    function printA4() {
      var printContents = document.getElementById('printArea').innerHTML;
      var originalContents = document.body.innerHTML;

      document.getElementById('printArea').style.width = '210mm';
      document.getElementById('printArea').style.height = '297mm';
      document.body.innerHTML = printContents;

      window.print();

      document.body.innerHTML = originalContents;
      location.reload();
    }

    function printPOS() {
      var printContents = document.getElementById('printArea').innerHTML;
      var originalContents = document.body.innerHTML;

      // Add a specific class for POS printing
      document.body.classList.add('pos-print');

      document.getElementById('printArea').style.width = '80mm';
      document.getElementById('printArea').style.height = 'auto';
      document.body.innerHTML = printContents;

      window.print();

      document.body.innerHTML = originalContents;
      document.body.classList.remove('pos-print'); // Remove class after print
      location.reload();
    }
  </script>

</body>

</html>
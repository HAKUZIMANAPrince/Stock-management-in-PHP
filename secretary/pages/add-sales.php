<?php
require 'inc/header.php';
require 'inc/sidebar.php';

if (isset($_POST['save'])) {
  // Generate a unique invoice ID
  $code = rand(1, 999999999);
  $invoice_id = 'INVC' . $code;
  $customer = $_POST['customer'];
  $phone_or_tin = $_POST['phone_or_tin'];
  $payment_method = $_POST['payment_method'];
  $products = $_POST['products'];
  $date = date('Y-m-d');

  try {
    $conn->beginTransaction();

    foreach ($products as $index => $productData) {
      $product = $productData['product'];
      $category = $productData['category'];
      $quantity = $productData['quantity'];
      $unit_price = $productData['unit_price'];
      $total_price = $productData['total_price'];

      addSales($invoice_id, $customer, $phone_or_tin, $product, $category, $quantity, $unit_price, $total_price, $payment_method, $date, $conn);
    }

    $conn->commit();
    echo "<script>alert('Well done! Data has been inserted');self.location='view-sales.php';</script>";
  } catch (Exception $e) {
    $conn->rollBack();
    echo "<script>alert('Oops! Data has not been inserted');self.location='view-sales.php';</script>";
  }
}
?>

<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        Sales Panel
      </h3>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Sales</a></li>
          <li class="breadcrumb-item active" aria-current="page">Add Sales</li>
        </ol>
      </nav>
    </div>
    <div class="row">
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Add Sales</h4>
            <form class="forms-sample" method="POST" action="">
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Customer Name</label>
                <div class="col-sm-9">
                  <input type="text" class="form-control" name="customer" placeholder="Enter Customer Name" required />
                </div>
              </div>
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Phone Number/TIN</label>
                <div class="col-sm-9">
                  <input type="number" class="form-control" name="phone_or_tin" placeholder="Enter TIN or Phone Number" required />
                </div>
              </div>
              <div id="product-container">
                <div class="product-row row">
                  <div class="col-md-3">
                    <div class="form-group">
                      <label>Product Name</label>
                      <select class="js-example-basic-single w-100 form-control" name="products[0][product]" required>
                        <option selected disabled value="">--- Select Product ---</option>
                        <?php
                        $sql = $conn->prepare("SELECT * FROM product WHERE prod_status='Available'");
                        $sql->execute();
                        while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                          echo "<option value='{$row['prod_name']}'>{$row['prod_name']}</option>";
                        }
                        ?>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Category</label>
                      <select class="form-control" name="products[0][category]" required>
                        <option value="" selected disabled>---Select Product Category---</option>
                        <option>Carton (Piece)</option>
                        <option>Sacs (Kg)</option>
                        <option>Jerrican (L)</option>
                      </select>
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Quantity</label>
                      <input type="text" class="form-control" name="products[0][quantity]" placeholder="Enter Quantity" oninput="updateTotalPrice(this)" required />
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Unit Price</label>
                      <input type="text" class="form-control" name="products[0][unit_price]" placeholder="Enter Unit Price" oninput="updateTotalPrice(this)" required />
                    </div>
                  </div>
                  <div class="col-md-2">
                    <div class="form-group">
                      <label>Total Price</label>
                      <input type="text" class="form-control" name="products[0][total_price]" readonly required />
                    </div>
                  </div>
                </div>
              </div>
              <button type="button" class="btn btn-info" onclick="addProductRow()">Add Another Product</button>
              <div class="form-group row">
                <label class="col-sm-3 col-form-label">Payment Method</label>
                <div class="col-sm-9">
                  <select class="form-control" name="payment_method" required>
                    <option selected disabled value="">---Select Payment Method---</option>
                    <option>Cash</option>
                    <option>Mobile Money</option>
                    <option>Bank Cheque</option>
                  </select>
                </div>
              </div>
              <button type="submit" name="save" class="btn btn-primary mr-2">Save</button>
            </form>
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
  let productIndex = 1;

  function addProductRow() {
    const container = document.getElementById('product-container');
    const productSelect = document.querySelector('select[name="products[0][product]"]');
    const productOptions = productSelect.innerHTML;

    const row = document.createElement('div');
    row.className = 'product-row row';
    row.innerHTML = `
      <div class="col-md-3">
        <div class="form-group">
          <label>Product Name</label>
          <select class="js-example-basic-single w-100 form-control" name="products[${productIndex}][product]">
            ${productOptions}
          </select>
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label>Category</label>
          <select class="form-control" name="products[${productIndex}][category]">
            <option>---Select Product Category---</option>
            <option>Carton (Piece)</option>
            <option>Sacs (Kg)</option>
            <option>Jerrican (L)</option>
          </select>
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label>Quantity</label>
          <input type="text" class="form-control" name="products[${productIndex}][quantity]" placeholder="Enter Quantity" oninput="updateTotalPrice(this)"/>
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label>Unit Price</label>
          <input type="text" class="form-control" name="products[${productIndex}][unit_price]" placeholder="Enter Unit Price" oninput="updateTotalPrice(this)"/>
        </div>
      </div>
      <div class="col-md-2">
        <div class="form-group">
          <label>Total Price</label>
          <input type="text" class="form-control" name="products[${productIndex}][total_price]" readonly />
        </div>
      </div>
      <div class="col-md-1">
        <div class="form-group">
          <label>&nbsp;</label>
          <button type="button" class="btn btn-danger btn-sm" onclick="removeProductRow(this)">Remove</button>
        </div>
      </div>
    `;
    container.appendChild(row);
    productIndex++;
  }

  function removeProductRow(button) {
    const row = button.closest('.product-row');
    row.remove();
  }

  function updateTotalPrice(input) {
    const row = input.closest('.product-row');
    const quantity = row.querySelector('input[name$="[quantity]"]').value;
    const unitPrice = row.querySelector('input[name$="[unit_price]"]').value;
    const totalPriceInput = row.querySelector('input[name$="[total_price]"]');

    const quantityNumber = parseFloat(quantity) || 0;
    const unitPriceNumber = parseFloat(unitPrice) || 0;

    const totalPrice = quantityNumber * unitPriceNumber;
    totalPriceInput.value = totalPrice.toFixed(2); // Display total price with 2 decimal places
  }
</script>
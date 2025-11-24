<?php
require 'config.php';
$update = false;
$system_name = "AB Devs || Stock Management";
function authentication($email, $password, $conn)
{

  $sql = "SELECT *FROM users WHERE email=:email AND password=:password AND status='Active'";
  $stmt = $conn->prepare($sql);
  $stmt->bindParam(':email', $email);
  $stmt->bindParam(':password', $password);
  $stmt->execute();

  if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (is_array($row)) {

      $_SESSION['email'] = $row['email'];
      $_SESSION['password'] = $row['password'];
      $_SESSION['username'] = $row['username'];
      $_SESSION['usertype'] = $row['usertype'];
      return true;
    } else {
      return false;
    }
  } else {
    return false;
  }
}

// check if is logged in
function Isloggedin()
{
  return isset($_SESSION['email']);
}


// end auth

function addProduct($prod_code, $prod_name, $prod_category, $prod_status, $conn)
{

  $fetch = $conn->prepare("SELECT *FROM product WHERE prod_name =:prod_name");
  $fetch->bindParam('prod_name', $prod_name);
  $fetch->execute();

  if (!$fetch->rowCount() > 0) {
    $sql = "INSERT INTO product (prod_code,prod_name,prod_category,prod_status) VALUES (:prod_code,:prod_name,:prod_category,:prod_status)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':prod_code', $prod_code);
    $stmt->bindParam(':prod_name', $prod_name);
    $stmt->bindParam(':prod_category', $prod_category);
    $stmt->bindParam(':prod_status', $prod_status);
    $stmt->execute();

    $fetch = $conn->prepare("SELECT *FROM product WHERE prod_code =:prod_code AND prod_name =:prod_name");
    $fetch->bindParam(':prod_code', $prod_code);
    $fetch->bindParam('prod_name', $prod_name);
    $fetch->execute();
    $row = $fetch->fetch(PDO::FETCH_ASSOC);
    $prod_id = $row['prod_id'];
    $prod_quantity = 0;
    $date = date('Y-m-d');
    $stockIn = $conn->prepare("INSERT INTO stock (product_id,product,category,quantity,date) VALUES (:prod_id,:prod_name,:prod_category,:prod_quantity,:date)");
    $stockIn->bindParam(':prod_id', $prod_id);
    $stockIn->bindParam(':prod_name', $prod_name);
    $stockIn->bindParam(':prod_category', $prod_category);
    $stockIn->bindParam(':prod_quantity', $prod_quantity);
    $stockIn->bindParam(':date', $date);

    $stockIn->execute();

    if ($stmt) {
      return true;
    } else {
      return false;
    }
  } else {
    echo "<script>alert('The product already exists');</script>";
    return false;
  }
}

function addPurchase($product, $supplier, $quantity, $unitprice, $totalprice, $payment, $date, $conn)
{
  try {
    $conn->beginTransaction();

    // Fetch product details
    $s = $conn->prepare("SELECT * FROM product WHERE prod_name=:product");
    $s->bindParam(':product', $product);
    $s->execute();
    $row = $s->fetch(PDO::FETCH_ASSOC);
    $product_id = $row['prod_id'];
    $category = $row['prod_category'];

    // Insert purchase record
    $sql = "INSERT INTO purchase (product_id,product,category,supplier,quantity,unitprice,totalprice,date,payment) VALUES (:product_id,:product,:category,:supplier,:quantity,:unitprice,:totalprice,:date,:payment)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':product_id', $product_id);
    $stmt->bindParam(':product', $product);
    $stmt->bindParam(':date', $date);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':supplier', $supplier);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':unitprice', $unitprice);
    $stmt->bindParam(':totalprice', $totalprice);
    $stmt->bindParam(':payment', $payment);
    $stmt->execute();

    // Fetch the last inserted purchase_id
    $purchase_id = $conn->lastInsertId();
    $reason = "Purchase of Goods";
    $paid = 0;
    $status = "Pending";

    // Update stock quantity
    $f = $conn->prepare("SELECT * FROM stock WHERE product_id=:product_id");
    $f->bindParam(':product_id', $product_id);
    $f->execute();
    $r = $f->fetch(PDO::FETCH_ASSOC);
    $q = $r['quantity'];
    $total_quantity = $q + $quantity;
    $date = date('Y-m-d');
    $stockIn = $conn->prepare("UPDATE stock SET quantity=:total_quantity, date=:date WHERE product_id=:product_id");
    $stockIn->bindParam(':total_quantity', $total_quantity);
    $stockIn->bindParam(':product_id', $product_id);
    $stockIn->bindParam(':date', $date);
    $stockIn->execute();

    // If payment is "Credit", insert into credit table
    if ($payment === 'Credit') {
      $creditSql = "INSERT INTO credit (purchase_id, supplier, amount, paid, reason, status, date) VALUES (:purchase_id, :supplier, :totalprice, :paid, :reason, :status, :date)";
      $creditStmt = $conn->prepare($creditSql);
      $creditStmt->bindParam(':purchase_id', $purchase_id);
      $creditStmt->bindParam(':supplier', $supplier);
      $creditStmt->bindParam(':totalprice', $totalprice);
      $creditStmt->bindParam(':paid', $paid);
      $creditStmt->bindParam(':reason', $reason);
      $creditStmt->bindParam(':status', $status);
      $creditStmt->bindParam(':date', $date);
      $creditStmt->execute();
    }

    $conn->commit();
    return true;
  } catch (Exception $e) {
    $conn->rollBack();
    return false;
  }
}


function addSales($invoice_id, $customer, $phone_or_tin, $product, $category, $quantity, $unit_price, $total_price, $payment_method, $date, $conn)
{
  // Check stock availability
  $salesStock = $conn->prepare("SELECT * FROM stock WHERE product=:product");
  $salesStock->bindParam(':product', $product);
  $salesStock->execute();
  $fetch = $salesStock->fetch(PDO::FETCH_ASSOC);

  if (!$fetch) {
    return false; // Product does not exist
  }

  $current = $fetch['quantity'];
  $product_id = $fetch['product_id'];

  if ($quantity <= $current && $current != 0) {
    $new_quantity = $current - $quantity;

    // Update stock
    $stockUpdate = $conn->prepare("UPDATE stock SET quantity=:new_quantity WHERE product_id=:product_id");
    $stockUpdate->bindParam(':new_quantity', $new_quantity);
    $stockUpdate->bindParam(':product_id', $product_id);
    $stockUpdate->execute();

    // Insert sales record
    $sql = "INSERT INTO sales (invoice_id, product_id, customer, phone_or_tin, product, category, quantity, unitprice, totalprice, payment, date) 
                VALUES (:invoice_id, :product_id, :customer, :phone_or_tin, :product, :category, :quantity, :unit_price, :total_price, :payment_method, :date)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':invoice_id', $invoice_id);
    $stmt->bindParam(':product_id', $product_id);
    $stmt->bindParam(':customer', $customer);
    $stmt->bindParam(':phone_or_tin', $phone_or_tin);
    $stmt->bindParam(':product', $product);
    $stmt->bindParam(':category', $category);
    $stmt->bindParam(':quantity', $quantity);
    $stmt->bindParam(':unit_price', $unit_price);
    $stmt->bindParam(':total_price', $total_price);
    $stmt->bindParam(':payment_method', $payment_method);
    $stmt->bindParam(':date', $date);
    return $stmt->execute(); // Return true if insert was successful
  } else {
    return false; // Insufficient stock
  }
}



function addUser($user_code, $username, $email, $usertype, $status, $password, $conn)
{

  $fetch = $conn->prepare("SELECT *FROM users WHERE email =:email");
  $fetch->bindParam('email', $email);
  $fetch->execute();

  if (!$fetch->rowCount() > 0) {
    $sql = "INSERT INTO users (user_code,username,email,usertype,status,password) VALUES (:user_code,:username,:email,:usertype,:status,:password)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':user_code', $user_code);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':usertype', $usertype);
    $stmt->bindParam(':status', $status);
    $stmt->bindParam(':password', $password);
    $stmt->execute();



    if ($stmt) {
      return true;
    } else {
      return false;
    }
  } else {
    echo "<script>alert('The Email already exists');</script>";
    return false;
  }
}

function addExpense($amount, $paid_to, $reason, $payment, $date, $conn)
{
  $paid_by = $_SESSION['username'];

  $sql = "INSERT INTO expenses (paid_by,amount,paid_to,reason,payment,date) VALUES (:paid_by,:amount,:paid_to,:reason,:payment,:date)";
  $stmt = $conn->prepare($sql);
  $stmt->bindParam(':paid_by', $paid_by);
  $stmt->bindParam(':amount', $amount);
  $stmt->bindParam(':paid_to', $paid_to);
  $stmt->bindParam(':reason', $reason);
  $stmt->bindParam(':payment', $payment);
  $stmt->bindParam(':date', $date);
  $stmt->execute();

  if ($stmt) {
    return true;
  } else {
    return false;
  }
}

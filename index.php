<?php
require 'admin/pages/inc/function.php';
// if (Isloggedin()) {
//   header("location: pages/dashboard.php");
//   exit;
// }
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?php echo ($system_name); ?></title>
  <!-- plugins:css -->
  <link rel="stylesheet" href="vendors/iconfonts/font-awesome/css/all.min.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.base.css">
  <link rel="stylesheet" href="vendors/css/vendor.bundle.addons.css">
  <!-- endinject -->
  <!-- plugin css for this page -->
  <!-- End plugin css for this page -->
  <!-- inject:css -->
  <link rel="stylesheet" href="css/style.css">
  <!-- endinject -->
  <link rel="shortcut icon" href="images/favicon.png" />
</head>

<body>
  <div class="container-scroller">
    <div class="container-fluid page-body-wrapper full-page-wrapper">
      <div class="content-wrapper d-flex align-items-center auth">
        <div class="row w-100">
          <div class="col-lg-4 mx-auto">
            <div class="auth-form-light text-left p-5">
              <div class="brand-logo">
                <h2 style="color: chocolate; text-align: center; font-weight: bold;">M&E SHOP</h2>
              </div>
              <!-- <h4>Hello! let's get started</h4> -->
              <h6 class="font-weight-light">Sign in to continue.</h6>
              <form class="pt-3" method="POST" autocomplete="off">
                <div class="form-group">
                  <input type="email" class="form-control form-control-lg" autocomplete="off" name="email" placeholder="Email Address">
                </div>
                <div class="form-group">
                  <input type="password" class="form-control form-control-lg" autocomplete="off" name="password" placeholder="Password">
                </div>
                <div class="mt-3">
                  <button type="submit" name="login" class="btn btn-block btn-primary btn-lg font-weight-medium auth-form-btn">LOGIN</button>
                </div>
                <!-- <div class="my-2 d-flex justify-content-between align-items-center">
                  <div class="form-check">
                    <label class="form-check-label text-muted">
                      <input type="checkbox" class="form-check-input">
                      Keep me signed in
                    </label>
                  </div>
                </div> -->

              </form>
              <?php
              if ($_SERVER["REQUEST_METHOD"] == "POST") {

                $email = $_POST['email'];
                $password = sha1($_POST['password']);

                if (authentication($email, $password, $conn)) {
                  if ($_SESSION['usertype'] == 'super admin') {
                    header("location: admin/pages/dashboard.php");
                  } elseif ($_SESSION['usertype'] == 'admin') {
                    header("location: secretary/pages/dashboard.php");
                  }
                  exit();
                } else {
                  echo "<script>alert('Invalid Credential or Inactive Account');self.location='index.php';</script>";
                }
              }

              ?>

            </div>
          </div>
        </div>
      </div>
      <!-- content-wrapper ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>
  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="vendors/js/vendor.bundle.base.js"></script>
  <script src="vendors/js/vendor.bundle.addons.js"></script>
  <!-- endinject -->
  <!-- inject:js -->
  <script src="js/off-canvas.js"></script>
  <script src="js/hoverable-collapse.js"></script>
  <script src="js/misc.js"></script>
  <script src="js/settings.js"></script>
  <script src="js/todolist.js"></script>
  <!-- endinject -->
</body>


<!-- Mirrored from www.urbanui.com/melody/template/pages/samples/login.html by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 15 Sep 2018 06:08:53 GMT -->

</html>
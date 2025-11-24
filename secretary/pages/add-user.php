<?php
require 'inc/header.php';
require 'inc/sidebar.php';
?>

<?php
$username = "";
$email = "";
$usertype = "";
$status = "";


if (isset($_POST['trash'])) {

  $trash = $_POST['trash'];

  $sql = $conn->prepare("DELETE FROM users WHERE user_id=:trash");
  $sql->bindParam(':trash', $trash);
  $sql->execute();

  if ($sql) {
    echo "<script>alert('Well done! Data has been deleted');self.location='users.php';</script>";
  } else {
    echo "<script>alert('Opps! Data has not been deleted');self.location='users.php';</script>";
  }
}


if (isset($_POST['save'])) {

  $code = rand(1, 100);
  $user_code = 'AB-SM' . $code;
  $username = $_POST['username'];
  $email = $_POST['email'];
  $usertype = $_POST['usertype'];
  $status = $_POST['status'];
  $password = sha1($_POST['password']);
  $cpassword = sha1($_POST['cpassword']);

  if ($password === $cpassword) {
    if (adduser($user_code, $username, $email, $usertype, $status, $password, $conn)) {
      echo "<script>alert('Well done! Data has been inserted');self.location='users.php';</script>";
    } else {
      echo "<script>alert('Opps! Data has not been inserted');self.location='add-user.php';</script>";
    }
  } else {
    echo "<script>alert('Opps! Password should be the same!!!');self.location='add-user.php';</script>";
  }
}
if (isset($_POST['edit'])) {

  $user_id = $_POST['edit'];
  $update = true;

  $sql = "SELECT *FROM users WHERE user_id=:user_id";
  $sql = $conn->prepare($sql);
  $sql->bindParam(':user_id', $user_id);
  $sql->execute();
  while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {

    $user_id = $row['user_id'];
    $username = $row['username'];
    $email = $row['email'];
    $usertype = $row['usertype'];
    $status = $row['status'];
    $password = sha1($row['password']);
  }
}
?>
<!-- partial -->
<div class="main-panel">
  <div class="content-wrapper">
    <div class="page-header">
      <h3 class="page-title">
        User Panel
      </h3>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
          <li class="breadcrumb-item"><a href="#">Users</a></li>
          <li class="breadcrumb-item active" aria-current="page">Add Users</li>
        </ol>
      </nav>
    </div>
    <div class="row">
      <div class="col-12 grid-margin stretch-card">
        <div class="card">
          <div class="card-body">
            <h4 class="card-title">Add User</h4>
            <form class="forms-sample" method="POST">
              <div class="row">
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Username</label>
                    <div class="col-sm-9">
                      <input type="text" autocomplete="off" class="form-control" id="username" name="username" placeholder="Enter username" value="<?php echo $username ?>" required />
                    </div>
                    <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Email</label>
                    <div class="col-sm-9">
                      <input type="email" class="form-control" name="email" placeholder="Enter email" value="<?php echo $email ?>" required />

                    </div>
                  </div>
                </div>

                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">User Type</label>
                    <div class="col-sm-9">
                      <select class="form-control" name="usertype" required>
                        <option selected disabled value="">--- Select User Type ---</option>
                        <option <?php if ($usertype == "super admin") echo "selected"; ?>>super admin</option>
                        <option <?php if ($usertype == "admin") echo "selected"; ?>>admin</option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Status</label>
                    <div class="col-sm-9">
                      <select class="form-control" name="status" required>
                        <option selected disabled value="">---Select User Status---</option>
                        <option <?php if ($status == 'Active') echo "selected" ?>> Active</option>
                        <option <?php if ($status == 'Inactive') echo "selected" ?>> Inactive </option>
                      </select>
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Password</label>
                    <div class="col-sm-9">
                      <input type="password" class="form-control" name="password" placeholder="Enter password" value="" required />
                    </div>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Confirm Password</label>
                    <div class="col-sm-9">
                      <input type="password" class="form-control" name="cpassword" placeholder="Confirm password" value="" required />
                    </div>
                  </div>
                </div>
              </div>
              <?php if ($update == false) : ?>
                <button type="submit" name="save" class="btn btn-primary mr-2">Save</button>
              <?php else : ?>
                <button type="submit" name="update" class="btn btn-success mr-2">Edit</button>
              <?php endif; ?>
            </form>
            <?php

            if (isset($_POST['update'])) {

              $user_id = $_POST['user_id'];
              $username = $_POST['username'];
              $email = $_POST['email'];
              $usertype = $_POST['usertype'];
              $status = $_POST['status'];
              $password = sha1($_POST['password']);

              $sql = $conn->prepare("UPDATE users SET username=:username, email=:email, usertype=:usertype, status=:status, password=:password WHERE user_id=:user_id");
              $sql->bindParam(':username', $username);
              $sql->bindParam(':email', $email);
              $sql->bindParam(':usertype', $usertype);
              $sql->bindParam(':status', $status);
              $sql->bindParam(':password', $password);
              $sql->bindParam(':user_id', $user_id);
              $sql->execute();



              if ($sql) {
                echo "<script>alert('Well done! Data has been updated');self.location='users.php';</script>";
              } else {
                echo "<script>alert('Opps! Data has not been updated');self.location='users.php';</script>";
              }
            }
            ?>
          </div>
        </div>
      </div>

    </div>
  </div>
  <!-- content-wrapper ends -->
  <!-- partial:../../partials/_footer.html -->

  <?php
  require 'inc/footer.php';
  ?>
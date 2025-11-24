<?php
require 'inc/header.php';
require 'inc/sidebar.php';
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
          <li class="breadcrumb-item active" aria-current="page">View Users</li>
        </ol>
      </nav>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="card-title">List of Users</h4>
          <a href="add-user.php" class="btn btn-primary">Add User</a>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table id="order-listing" class="table">
                <thead>
                  <tr>
                    <th>User Id</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Position</th>
                    <th>Status</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <?php
                $sql = "SELECT * FROM users";
                $sql = $conn->prepare($sql);
                $sql->execute();
                ?>
                <tbody>
                  <?php
                  if ($sql->rowCount() > 0) {
                    while ($row = $sql->fetch(PDO::FETCH_ASSOC)) {
                  ?>
                      <tr>
                        <td><?php echo $row['user_code'] ?></td>
                        <td><?php echo $row['username'] ?></td>
                        <td><?php echo $row['email'] ?></td>
                        <td><?php echo $row['usertype'] ?></td>
                        <td><?php echo $row['status'] ?></td>
                        <td>
                          <form method="POST" action="add-user.php">
                            <button type="submit" name="edit" value="<?php echo $row['user_id'] ?>" class="btn btn-dark">
                              <i class="fas fa-pencil-alt btn-icon-append"></i>
                            </button>
                            <button type="submit" name="trash" value="<?php echo $row['user_id'] ?>" class="btn btn-dark">
                              <i class="fas fa-trash-alt btn-icon-append"></i>
                            </button>
                          </form>
                        </td>
                      </tr>
                    <?php
                    }
                  } else {
                    ?>
                    <tr>
                      <td colspan="5">No Record Found</td>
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
</div>
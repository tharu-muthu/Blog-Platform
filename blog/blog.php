<?php
//error_reporting(0);
require_once "../manager.php";
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title><?php echo $info["blogtitle"]; ?></title>
  <link rel="stylesheet" href="../css/style.css">
  
</head>

<body>
  <?php include "../navbar.php"; ?>
  <div class="container mt-4">
    <div class="row">
      <div class="col-md-1-12 mx-auto">
        <div class="card text-center">
          <div class="card-body">
            <h5 class="card-title"><?php echo $info["blogtitle"]; ?></h5>
            <p class="card-text  text-break"><?php echo $info["blogtext"]; ?></p>
            <?php

            // Check if the logged-in user is the author of this post
            if (isset($_SESSION["userid"]) && $_SESSION["userid"] == $info["user_id"] ||($authority == "Admin")) {
              ?>
                <a href="editblog.php?blogid=<?php echo $info["blogid"]; ?>" class="btn btn-primary">Edit</a>
                <a href="deleteblog.php?blogid=<?php echo $info["blogid"]; ?>" class="btn btn-danger">Delete</a>
              
              <?php
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>

</html>


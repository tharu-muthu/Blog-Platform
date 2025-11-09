<?php
require_once "manager.php";
define('BASE_URL', '/blog_platform/');
?>
<link rel="stylesheet" href="<?= BASE_URL ?>css/style.css">
<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= BASE_URL ?>index.php">Blog</a>
    
    <form class="form-inline my-2 my-lg-0">
      <?php
      if(isset($_SESSION["email"]))
      {
        if($authority == "User")
        {
          ?>
        
        <a class="nav-link" href="<?= BASE_URL ?>blog/addblog.php">Create Post</a>
          <?php
        }
        ?>
        
        <a class="nav-link" href="<?= BASE_URL ?>profile.php">Profile</a>
        <a class="nav-link" href="<?= BASE_URL ?>logout.php">Logout</a>
        <?php
      }
      else
      {
        ?>
        <a class="nav-link" href="login.php">Login</a>
        <a class="nav-link" href="register.php">Register</a>
        <?php
      }
      ?>
    </form>
  </div>
</nav>
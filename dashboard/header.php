<?php
session_start();
$con=mysqli_connect("localhost","root","","shop_db");
if(isset($_SESSION['admin_email']))
{
$email=$_SESSION['admin_email'];
$sql="select * from admin where email='$email'";
$res=mysqli_query($con,$sql);
$rs=mysqli_fetch_row($res);
$name=$rs[1];
}

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Products</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="assets/img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="assets/js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["assets/css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>

    <!-- CSS Files -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" />
    <link rel="stylesheet" href="assets/css/plugins.min.css" />
    <link rel="stylesheet" href="assets/css/kaiadmin.min.css" />

    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="assets/css/demo.css" />
  </head>
  <body>
    <div class="wrapper">
      <!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="index.html" class="logo" style="color:white;text-decoration:none;font-size:30px;">
                <h3>  Mukteshwari Enterprises </h3>
              </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <!-- Divider -->
        <hr class="sidebar-divider my-0">

<!-- Nav Item - Dashboard -->
         
<!-- Divider -->
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
           
              <?php
              if(isset($_SESSION['admin_email']))
              {

             
              ?>
            <li class="nav-item active">
              <a class="nav-link" href="registrationlist.php">
                  <i class="fas fa-fw fa-tachometer-alt"></i>
                  <span>Registration Details</span></a>
          </li>

          <li class="nav-item active">
              <a class="nav-link" href="productlist.php">
                  <i class="fas fa-fw fa-tachometer-alt"></i>
                  <span>Product Details</span></a>
          </li>     
          <li class="nav-item active">
              <a class="nav-link" href="contactlist.php">
                  <i class="fas fa-fw fa-tachometer-alt"></i>
                  <span>Contact Details</span></a>
          </li>   
          <li class="nav-item active">
              <a class="nav-link" href="orderlist.php">
                  <i class="fas fa-fw fa-tachometer-alt"></i>
                  <span>Order Details</span></a>
          </li> 
          <li class="nav-item active">
             <a class="nav-link" href="logout.php">
                  <i class="fas fa-fw fa-tachometer-alt"></i>
                  <h4 style=" font-weight: bold;"><?php echo $name;?></h4></a>
          </li>  
          <li class="nav-item active">
             <a class="nav-link" href="logout.php">
                  <i class="fas fa-fw fa-tachometer-alt"></i>
                  <span>Logout</span></a>
          </li>  
          
        <?php
              }
              else{

             
        ?>
          
          <li class="nav-item active">
             <a class="nav-link" href="login.php">
                  <i class="fas fa-fw fa-tachometer-alt"></i>
                  <span>Login</span></a>
          </li>  
          <?php
           }
           ?>
         
          </div>
        </div>
      </div>
    </body>
</html>
<?php
    $con = mysqli_connect("localhost","root","","shop_db");
    $pname = '';
    $price = '';
    $image='';
   
    
    if(isset($_POST['product']))
    {
        $pname = $_POST['pname'];
        $price = $_POST['price'];
      
        $filename=$_FILES['image']['name']; 
        $tempname=$_FILES['image']['tmp_name']; 
        $folder="./product_images/".$filename;

        if(move_uploaded_file($tempname,$folder)) 
        {
        $sql = "INSERT INTO product(pname,price,image)VALUES('$pname','$price','$filename')";

        $res = mysqli_query($con,$sql);
        if($res)
        {
            echo "<script>alert('Record inserted')</script>";
        }
        else{
            echo mysqli_error($con);
        }
      

    }
  }
    else if(isset($_POST['update']))
    {
      $pname = $_POST['pname'];
      $price = $_POST['price'];
    
      $filename=$_FILES['image']['name']; 
      $tempname=$_FILES['image']['tmp_name']; 
      $folder="./product_images/".$filename;

      if(move_uploaded_file($tempname,$folder)) 
      {
      $sql = "update product set pname='".$pname."',price='".$price."',image='".$filename."' where id=".$_GET['id'];

      $res = mysqli_query($con,$sql);
      if($res)
      {
          echo "<script>alert('Record Updated')</script>";
      }
      else{
          echo mysqli_error($con);
      }
    

  }
    }
    else if(isset($_GET['id'])){
        if($_GET['operation'] == "update"){
            $sql = "select * from product where id=".$_GET['id'];
            $res = mysqli_query($con,$sql);
            $row = mysqli_fetch_row($res);
            $pname = $row[1];
            $price = $row[3];
            
            
        }
        else if($_GET['operation'] == "delete")
        {
            $id = $_GET['id'];
            $sql = "delete from product where id=".$id;
            $res = mysqli_query($con,$sql);
            if($res){
                echo "<script>alert('Record Deleted')</script>";
                header('location:productlist.php');
            }
            else{
                echo mysqli_error($con);
            }
        }
    }
?>
<?php
include('header.php');
?>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
           
            <!-- End Logo Header -->
          </div>
         
        </div>

        <div class="container">
          <div class="page-inner">
            <div
              class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4"
            >
              <div>
                <h3 class="fw-bold mb-3">Mukteshwari Enterprises</h3>
                <h6 class="op-7 mb-2">Products</h6>
              </div>
              <div class="ms-md-auto py-2 py-md-0">
                <a href="productlist.php" class="btn btn-label-info btn-round me-2">Manage</a>
                <a href="product.php" class="btn btn-primary btn-round">Add Product</a>
              </div>
            </div>
            
            
            <!-- Content Row -->
            <div class="row">
                        <div class="col-sm-10">
                        <form method="post" enctype='multipart/form-data'>
                        <?php
                                    if(isset($_GET['id']))
                                    {
                                        echo "<input type='hidden' value=".$_GET['id']." name='id'/>";
                                    }
                                ?>
                                <div class="form-group row">
                                    <div class="col-sm-6 mb-3 mb-sm-0">
                                    <input type="text" class="form-control form-control-user" id="examplepname"
                                    placeholder="ProductName" name="pname" value="<?php echo $pname;?>"> 
                                    </div>
                                    
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 ">
                                    <input type="number" class="form-control form-control-user" id="exampleprice"
                                         name="price" value="<?php echo $price;?>">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-sm-6 ">
                                    <input type="file" class="form-control form-control-user" id="exampleprice"
                                         name="image" value="<?php echo $image?>">
                                    </div>
                                </div>
                                
                                    
                                
                                <?php 
                if(isset($_GET['operation']) && $_GET['operation'] == "update" )
                {?>
                    <input type="submit" class="btn btn-primary btn-user btn-block" name="update" value="Update"/>
            <?php
                }
                else{
            ?>
                       <input type="submit" class="btn btn-primary btn-user btn-block" name="product" value="Send"/>
            <?php } ?>      
                            </form>
                        </div>  
                    </div>
                    
                    <!-- Content Row -->
           
          </div>
        </div>
        <footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link" href="http://www.themekita.com">
                    ThemeKita
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Help </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#"> Licenses </a>
                </li>
              </ul>
            </nav>
            <div class="copyright">
              2024, made with <i class="fa fa-heart heart text-danger"></i> by
              <a href="http://www.themekita.com">ThemeKita</a>
            </div>
            <div>
              Distributed by
              <a target="_blank" href="https://themewagon.com/">ThemeWagon</a>.
            </div>
          </div>
        </footer>
      </div>

      <!-- Custom template | don't include it in your project! -->
      <div class="custom-template">
        <div class="title">Settings</div>
        <div class="custom-content">
          <div class="switcher">
            <div class="switch-block">
              <h4>Logo Header</h4>
              <div class="btnSwitch">
                <button
                  type="button"
                  class="selected changeLogoHeaderColor"
                  data-color="dark"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="blue"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="purple"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="light-blue"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="green"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="orange"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="red"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="white"
                ></button>
                <br />
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="dark2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="blue2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="purple2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="light-blue2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="green2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="orange2"
                ></button>
                <button
                  type="button"
                  class="changeLogoHeaderColor"
                  data-color="red2"
                ></button>
              </div>
            </div>
            <div class="switch-block">
              <h4>Navbar Header</h4>
              <div class="btnSwitch">
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="dark"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="blue"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="purple"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="light-blue"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="green"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="orange"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="red"
                ></button>
                <button
                  type="button"
                  class="selected changeTopBarColor"
                  data-color="white"
                ></button>
                <br />
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="dark2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="blue2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="purple2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="light-blue2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="green2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="orange2"
                ></button>
                <button
                  type="button"
                  class="changeTopBarColor"
                  data-color="red2"
                ></button>
              </div>
            </div>
            <div class="switch-block">
              <h4>Sidebar</h4>
              <div class="btnSwitch">
                <button
                  type="button"
                  class="changeSideBarColor"
                  data-color="white"
                ></button>
                <button
                  type="button"
                  class="selected changeSideBarColor"
                  data-color="dark"
                ></button>
                <button
                  type="button"
                  class="changeSideBarColor"
                  data-color="dark2"
                ></button>
              </div>
            </div>
          </div>
        </div>
        <div class="custom-toggle">
          <i class="icon-settings"></i>
        </div>
      </div>
      <!-- End Custom template -->
    </div>
    <!--   Core JS Files   -->
    <script src="assets/js/core/jquery-3.7.1.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="assets/js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="assets/js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="assets/js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="assets/js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="assets/js/plugin/datatables/datatables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="assets/js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="assets/js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="assets/js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="assets/js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="assets/js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="assets/js/setting-demo.js"></script>
    <script src="assets/js/demo.js"></script>
    <script>
      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#177dff",
        fillColor: "rgba(23, 125, 255, 0.14)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#f3545d",
        fillColor: "rgba(243, 84, 93, .14)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#ffa534",
        fillColor: "rgba(255, 165, 52, .14)",
      });
    </script>
  </body>
</html>

<?php include'db.php';?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>log-In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css"
    integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css"
    integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js "
    integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p"
    crossorigin="anonymous"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Sweet Alert CDNs -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.24/sweetalert2.min.js" integrity="sha512-dnyteqeKASHjUgi20CTeO5cfd1JwMTNV2ZS+tx5rlPCdWgnd6UKYNLM2EarSU9E6J3lMtMhUkcA6g8f3cAjoQQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.24/sweetalert2.css" integrity="sha512-gAU9FxrcktP/m5fRrn5P4FmIutdMP/kpVKsPerqffFy9gKQkR4cxrcrK3PtgTAgFiiN7b5+fwRbpCcO1F5cPew==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 <!-- End Sweet Alert CDNs -->
 <script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>

</head>

<body style="background: url('https://cdn.shopify.com/s/files/1/1442/8846/t/54/assets/pf-pattern.svg?v=13729595711906222224'); 
background-color: #E9E4DF;">

   <!-- 1st navbar style & tag -->
   <?php include'navbar.php';?>
      <div class="container">
        
              <br>
                  <h2 class="card-title text-center" style="font-size: 32px;">Insert City 
                  Form</h2>
                  <div class="container">
                    <div class="row">
                      <div class="col-md-8 offset-md-2">
                  <form class="form-sample" method="post">

                      <div class="form-group">
                      <label for="exampleInputEmail1"><b>Enter City Name</b></label>&nbsp;            
                      <i class=" fa fa-city"></i>
                      <input type="text" class="form-control" name="city_name"   placeholder="Enter City Name">
                      </div>
                    <br>
                    <div class="row">
                    <div class="col-md-12 text-center ">
                        <button type="submit" class="btn btn-primary mr-2" name="save_btn">Submit</button>
                      
                      
                        <button class="btn btn-dark ">Cancel</button>
                      </div>
                        </div>
                      
                   
                  </form>
                  </div></div></div>
      </div>
   </body>

</html>


<?php

if(isset($_POST['save_btn'])){
   $city_name=$_POST['city_name'];

   $query=mysqli_query($conn,"Select * from city where city_name='".$city_name."'");
   if(mysqli_num_rows($query)>0){
    ?>
        <script type="text/javascript">
                      Swal.fire({
                      title: 'Warning',
                      text: 'Data Already Inserted',
                      icon: 'warning',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'Ok'
                       }).then((result) => {
                          if (result.isConfirmed) {
                           window.location = "addcity.php";
                          }
                    })
               </script>
    <?php

   }
   else{
    $query=mysqli_query($conn,"insert into city (city_name) values ('".$city_name."')");
   if($query){

         ?>
               <script type="text/javascript">
                      Swal.fire({
                      title: 'Congratulation',
                      text: 'Data Inserted Successfully',
                      icon: 'success',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'Ok'
                       }).then((result) => {
                          if (result.isConfirmed) {
                           window.location = "addcity.php";
                          }
                    })
               </script>
   <?php
        }
        else{
        ?>
                <script type="text/javascript">
                      Swal.fire({
                      title: 'Warning',
                      text: 'Data not Inserted',
                      icon: 'warning',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'Ok'
                       }).then((result) => {
                          if (result.isConfirmed) {
                           window.location = "addcity.php";
                          }
                    })
               </script>
                    <?php

                     }
                 }

              }
            ?>
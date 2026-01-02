
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Find Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"
    integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- Sweet Alert CDNs -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.24/sweetalert2.min.js" integrity="sha512-dnyteqeKASHjUgi20CTeO5cfd1JwMTNV2ZS+tx5rlPCdWgnd6UKYNLM2EarSU9E6J3lMtMhUkcA6g8f3cAjoQQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/limonte-sweetalert2/11.4.24/sweetalert2.css" integrity="sha512-gAU9FxrcktP/m5fRrn5P4FmIutdMP/kpVKsPerqffFy9gKQkR4cxrcrK3PtgTAgFiiN7b5+fwRbpCcO1F5cPew==" crossorigin="anonymous" referrerpolicy="no-referrer" />
 <!-- End Sweet Alert CDNs -->
 <script src="https://cdn.ckeditor.com/4.19.1/standard/ckeditor.js"></script>
 <!-- jQuery library -->
<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>

</head>

<body style="background-image: url('https://img.freepik.com/free-photo/overhead-view-stethoscope-with-medical-equipments-blue-background_23-2147874884.jpg?w=900&t=st=1664672332~exp=1664672932~hmac=e809343d1489d3171b8c51bca6cff977138ee33ca30abbae38c087d03ac513a8'  );
background-repeat: no-repeat;
background-attachment: fixed;
background-size: cover;
">
<?php 

session_start();
if(@$_SESSION['email']=="" && @$_SESSION['password']=="")
{
  ?>
      <script type="text/javascript">
                      Swal.fire({
                      title: 'Error',
                      text: 'Login First or Signup First...',
                      icon: 'error',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'Ok'
                       }).then((result) => {
                          if (result.isConfirmed) {
                           window.location = "index.php";
                          }
                    })
               </script>

  <?php
}else{
  include'db.php';
  include'user_navbar.php';
?>

   <!-- 1st navbar style & tag -->

      <div class="container" style="max-width: 578px;">
        
              <br>
                  <h2 class="card-title text-center" style="font-size: 32px;" >Search Doctor</h2>
                  <form class="form-sample" method="post" action="Details.php">

                     <div class="form-group">
                      <label for="exampleInputEmail1"><b >Search By City</b></label>&nbsp;            
                      <i class="fa-solid fa-city" style="color:white;"></i>
                      <select class="form-select text-capitalize" name="city" aria-label="Default select example">
                    <option value="" disabled selected >Select City</option>
                        <?php
                          $query=mysqli_query($conn,"Select * from city order by city_name asc");
               
                           while ($rows=mysqli_fetch_assoc($query)) {
                        ?>
                    
                      <option value="<?php echo $rows['city_id'];?>"><?php echo $rows['city_name'];?></option>
                    <?php
                          }
                    ?>
                  </select>
                      
                    </div>
                    <br>
                    <div class="form-group">
                      <label for="exampleInputEmail1"><b >Search By Name</b></label>&nbsp;            
                      <i class="fa-solid fa-city" style="color:white;"></i>
                      <select class="form-select text-capitalize" name="name" aria-label="Default select example">
                    <option value="" disabled selected>Select By Doctor Name</option>
                        <?php
                          $query=mysqli_query($conn,"Select * from doctor");
               
                           while ($rows=mysqli_fetch_assoc($query)) {
                        ?>
                    
                      <option  value="<?php echo $rows['name'];?>"><?php echo $rows['name'];?></option>
                    <?php
                          }
                    ?>
                  </select>
                      
                    </div>
                    <br>
                    <div class="form-group">
                      <label for="exampleInputEmail1"><b >Search By Doctor Specialization</b></label>&nbsp;            
                      <i class="fa-solid fa-city" style="color:white;"></i>
                      <select class="form-select text-capitalize" name="specialization" aria-label="Default select example">
                    <option value="" disabled selected>Select Doctor Specialization</option>
                        <?php
                          $query=mysqli_query($conn,"Select * from DoctorSpecialties");
               
                           while ($rows=mysqli_fetch_assoc($query)) {
                        ?>
                    
                      <option  value="<?php echo $rows['DoctorSpecialties_id'];?>"><?php echo $rows['Doctor_Specialties_name'];?></option>
                    <?php
                          }
                        
                    ?>
                  </select>
                      
                    </div>
                    <br>
                    <div class="row">
                    <div class="col-md-12 text-center ">
                       <input type="submit"  value="Search"  class="btn btn-primary mr-2" name="search_btn"> 
                      
                        <input type="reset"  value="Reset" class="btn btn-dark">
                      </div>
                        </div>
                      
                   
                  </form>
                  
      </div>

   </body>

</html>
<?php
                         
                        }
                    ?>

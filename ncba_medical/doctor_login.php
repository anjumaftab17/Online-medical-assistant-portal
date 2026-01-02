
<?php include'db.php';
session_start();
?>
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
 
  <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script>

 

</head>

<body style="background-image: url('https://img.freepik.com/free-photo/flat-lay-health-still-life-arrangement-with-copy-space_23-2148854064.jpg?w=900&t=st=1661933806~exp=1661934406~hmac=37df43e7afeed7de0e02fee0346adc00294760ea00c1a5dc41f90aa5a068c01e'  );
background-repeat: no-repeat;
background-attachment: fixed;
background-size: cover;">

   <!-- 1st navbar style & tag -->


<nav class="navbar navbar-expand-lg navbar-light bg-info">
    
        <div class="col-2 mx-4"> <a class="navbar-brand" href="index.php"><b>MEDICAL <br> ASSISTANCE PORTAL</b> </a></div>
       
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
            aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarScroll" >
                 
                 <ul class="navbar-nav ms-5 my-5 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                <li class="nav-item px-4">
                    <a class="nav-link btn btn-light" aria-current="page" href="index.php"><b>Home</b> </a>
                </li>
                <li class="nav-item px-4">
                    <a class="nav-link btn btn-light " href="Doctor_login.php"><b>Doctor Login</b> </a>
                </li>
                
                
                <li class="nav-item px-4">
                    <a class="nav-link btn btn-light " href="patient_login.php"><b>Patient Login</b> </a>
                </li>
                 <li class="nav-item px-4">
                    <a class="nav-link btn btn-light " href="about_us.php"><b>About Us</b> </a>
                </li>
                
                
            </div>
                               
              
              </ul>
       
            
        </div>
    
        </nav>


    <div class="container my-5">
        <h3 class="tile text-center my-3" style="font: robot slug;">Doctor Login Account</h3>
        <div class="row">
            <div class="col-md-6 offset-md-3 px-5 py-2" style="background-color: #2e2c2a42; border: 1px solid black;">


                <form method="post">
                    <div class="form-group my-3">
                        <label for="exampleInputEmail1" style="color: white";>CNIC<small
                                style="color: red; font-size: large;"> *</small></label>
                        <input type="number" name="CNIC" class="form-control" pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==13) return false;"  placeholder="Enter CNIC without dashes" required autocomplete="cnic">
                    </div>
                    <div class="form-group my-3">
                        <label for="exampleInputPassword1" style="color: white";>Password <small
                                style="color: red; font-size: large;"> *</small></label>
                        <input type="password" class="form-control"  name="Password" 
                            placeholder="Password" required autocomplete="new-password">
                    </div>
                    <div class="row d-flex justify-content-center">
                    <button type="submit" name="login_btn" class="btn btn-danger  my-2">Log In</button>
                    </div>
                </form>
                <div class=" justify-content-center">
                     
                      <div class="form-group">
                        <h5 class=" mt-4" style="text-align: center;">Don't have an account yet? </h5>
                            <h3 style="text-align: center;">
                          <button type="button" class="btn btn-warning text-white" style="padding: 0px;" >
                <a data-toggle="modal" href="#registerdoctor" 
              style="text-decoration: none;font-size: 16px; color: white; display: block;padding:6px;">Sign up</a></button>
                    </h3>
                      </div>
                    </div>
              
            </div>
        </div>
    </div>

<div class="modal fade modal hide fade in" id="registerdoctor" role="dialog"  data-keyboard="false" data-backdrop="static">

     <div class="modal-dialog modal-dialog-centered">
       
          <!-- Modal content-->
        <div class="modal-content">


        <div class="modal-header bg-dark">
              <h3 style="color:white;">Doctor Signup Form</h3>
                <button type="button" class="close text-dark" data-dismiss="modal">&times;</button>
              </div>
            
            
               <div class="modal-body">
                  
                  <form method="post" action="">
                  
                    <div class="form-group">
                            <label for="exampleInputEmail1">Full Name <small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="text" pattern="[a-zA-Z\s]*" title="Name Do not cantain Special character or Numbers"  class="form-control" name="Name"  placeholder="Enter Full Name" required>
                        </div>

                      
                      
                      <div class="form-group my-3">
                            <label for="exampleInputEmail1">Phone No<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="Number" class="form-control" name="phone_no" id="exampleInputEmail1" 
                                aria-describedby="emailHelp" placeholder="Enter Phone Number" required>
                        </div>
                        <div class="form-group my-3">
                            <label for="exampleInputEmail1">CNIC<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="Number" class="form-control" name="CNIC" pattern="/^-?\d+\.?\d*$/" onKeyPress="if(this.value.length==13) return false;"  placeholder="Enter CNIC without dashes" required>
                        </div>


                        <div class="form-group my-3">
                            <label for="exampleInputEmail1">Date of Birth<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="date" class="form-control" name="dob"  placeholder="Date of Birth" required>
                        </div>

                        <div class="form-group my-3">
                            <label for="exampleInputEmail1">Gender<small
                                    style="color: red; font-size: large;">*</small></label>
                            
                            <input class="form-check-input" type="radio" name="gender" value="male" id="flexRadioDefault1" required> Male
                            <input class="form-check-input" type="radio" value="female" name="gender" id="flexRadioDefault1" required> Female
                        </div>
                        
                        <div class="form-group my-3">
                            <label for="exampleInputPassword1">Password<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="password" class="form-control" name="Password" placeholder="Enter Password"  pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}"
  title="Must contain at least one  number and one uppercase and lowercase letter, and at least 8 or more characters" autocomplete="new-password">
                            
                        </div>
                        <div class="form-group my-3">
                            <label for="exampleInputPassword1">Confirm Password<small
                                    style="color: red; font-size: large;">*</small></label>
                            <input type="password" class="form-control" name="Confirm_password" id="exampleInputPassword1"  placeholder="Confirm Your Password" required >
                        </div>

                      <div class="form-group row " style="width: 50%;margin: auto;">
                     <input type="submit" class="btn btn-primary " value="Save" name="submit">
                      
                      </div>
                  </form> 
                  
                        </div>
                  
                    
                          
                            

            </div>
        </div>
      </div>


</body>

</html>
<?php
        if(isset($_POST['login_btn']))
        {
            $CNIC=$_POST['CNIC'];
            $Password=$_POST['Password'];

       $query=mysqli_query($conn,"Select * from doctor_registration where CNIC='".$CNIC."' and Password='".$Password."'");
       if(mysqli_num_rows($query)>0){
        $q3=mysqli_fetch_assoc($query);
        $_SESSION['doctor_registration_id']=$q3['doctor_registration_id'];

         ?>
               <script type="text/javascript">
                      Swal.fire({
                      title: 'Congratulation',
                      text: 'Login successfully',
                      icon: 'success',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'Ok'
                       }).then((result) => {
                          if (result.isConfirmed) {
                           window.location = "doctor_adminpanel.php";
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
                      text: 'Login or Password are Wrong',
                      icon: 'warning',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'Ok'
                       }).then((result) => {
                          if (result.isConfirmed) {
                           window.location = "doctor_login.php";
                          }
                    })
               </script>
                    <?php

       }
        }


if(isset($_POST['submit'])){
$Name=$_POST['Name'];
$phone_no=$_POST['phone_no'];
$CNIC=$_POST['CNIC'];
$dob=$_POST['dob'];
$gender=$_POST['gender'];
$Password=$_POST['Password'];
$Confirm_password=$_POST['Confirm_password'];
if($Password===$Confirm_password){

  $query=mysqli_query($conn,"Select * from doctor_registration where CNIC='".$CNIC."'");
       if(mysqli_num_rows($query)>0){
        ?>
               <script type="text/javascript">
                      Swal.fire({
                      title: 'Error',
                      text: 'Doctor Already Registered',
                      icon: 'error',
                      confirmButtonColor: '#3085d6',
                      confirmButtonText: 'Ok'
                       }).then((result) => {
                          if (result.isConfirmed) {
                           window.location = "doctor_login.php";
                          }
                    })
               </script>
   <?php
}
else{
  $query=mysqli_query($conn,"insert into  `doctor_registration`(Name,phone_no,CNIC,dob,gender,Password) values ('$Name','$phone_no','$CNIC','$dob','$gender','$Password')");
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
                           window.location = "doctor_login.php";
                          }
                    })
               </script>
   <?php

}
}
}else{
  ?>
<script type="text/javascript">
                  Swal.fire({
                  icon: 'Warning',
                  text: 'Password and Confirm Password not match',
                  icon: 'warning',
                  confirmButtonColor: '#3085d6',
                  confirmButtonText: 'Ok'
                })
                                      
               </script>
  <?php
}
}

?>

    
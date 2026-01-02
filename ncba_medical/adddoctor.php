<?php 
include'db.php';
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

</head>

<body style="background-image: url('https://img.freepik.com/free-photo/dna-genetic-biotechnology-science-with-scientist-rsquo-s-hands-disruptive-technology-remix_53876-126745.jpg?w=740&t=st=1664587513~exp=1664588113~hmac=f9b6d6513a3008360e552f61a0fa5d8d087a048dbe09a2aee680a24228597b33'  );
background-repeat: no-repeat;
background-attachment: fixed;
background-size: cover;">

   <!-- 1st navbar style & tag -->
      <?php include'doc_admin_navbar.php';?>
      <div class="container" style="max-width: 578px;">
        
              <br>
                  <h2 class="card-title text-center" style="font-size: 32px;">Doctor Registrantion Form</h2>
                  <form class="form-sample" method="post"  enctype="multipart/form-data">

                      <div class="form-group">
                      <label for="exampleInputEmail1"><b>Full Name</b></label>&nbsp;            
                      <i class=" fa fa-user"></i>
                      <input type="text" class="form-control" name="name"   placeholder="Enter Name">
                      <input type="hidden" class="form-control" name="doctor_registration_id"   value="<?php echo $_SESSION['doctor_registration_id'];?>">
                      </div>
                        <br>    
                      <div class="form-group">
                      <label for="exampleInputEmail1"><b>Email Address</b></label>&nbsp;            
                      <i class=" fa fa-envelope"></i>
                      <input type="email" class="form-control" name="email"  placeholder="Enter email">
                    </div>
                    <br>
                    <div class="form-group">
                      <label for="exampleInputEmail1"><b>Phone / Contact N.o</b></label>&nbsp;            
                      <i class=" fa fa-phone"></i>
                      <input type="text" class="form-control" name="phone" placeholder="Enter Contact Number">
                    </div>
                      <br>
                    <div class="form-group">
                      <label for="exampleInputEmail1"><b>Details</b></label>&nbsp;            
                      <i class=" fa fa-info-circle"></i>
                      <textarea  name="details"></textarea> 
                    </div>
                        <br>
                      <div class="form-group">
                      <label for="exampleInputEmail1"><b>Choose City</b></label>&nbsp;            
                      <i class="fa-solid fa-city"></i>
                      <select class="form-select text-capitalize" name="city" aria-label="Default select example">
                    <option value="" disabled selected>Select City</option>
                        <?php
                          $query=mysqli_query($conn,"Select * from city order by city_name asc");
               
                           while ($rows=mysqli_fetch_assoc($query)) {
                        ?>
                    
                      <option class="" value="<?php echo $rows['city_id'];?>"><?php echo $rows['city_name'];?></option>
                    <?php
                          }
                    ?>
                  </select>
                      
                    </div>

                     <br>
                      <div class="form-group">
                      <label for="exampleInputEmail1"><b>Choose Doctor Specialty</b></label>&nbsp;            
                      <i class="fa-solid fa-city"></i>
                      <select class="form-select text-capitalize" name="doctorspecialties" aria-label="Default select example">
                    <option value="" disabled selected>Select Doctor Specialty</option>
                        <?php
                          $query=mysqli_query($conn,"Select * from doctorspecialties order by Doctor_Specialties_name asc");
               
                           while ($rows=mysqli_fetch_assoc($query)) {
                        ?>
                    
                      <option class="" value="<?php echo $rows['DoctorSpecialties_id'];?>"><?php echo $rows['Doctor_Specialties_name'];?></option>
                    <?php
                          }
                    ?>
                  </select>
                      
                    </div>
                    
                    <br>
                     <div class="form-group">
                      <label for="exampleInputEmail1"><b>File</b></label>&nbsp;            
                      <i class="fa fa-image"></i>
                      <input type="file" name="image" class="form-control">
                    </div>
                      <br>
                    
                    <div class="row ">
                    <div class="col-md-12  text-center">
                        <button type="submit" class="btn btn-primary mr-2" name="save_btn">Submit</button>
                        <button class="btn btn-dark ">Cancel</button>
                      </div>
                       </div>
                   
                  </form>
      </div>
   </body>

</html>
 <script>
                        CKEDITOR.replace( 'details' );
                        CKEDITOR.config.resize_enabled = false;
                </script>


                <?php
if(isset($_POST['save_btn'])){
  $name=$_POST['name'];
  $doctor_registration_id=$_POST['doctor_registration_id'];
  $email=$_POST['email'];
  $phone=$_POST['phone'];
  $details=$_POST['details'];
  $city=$_POST['city'];
  $image=$_FILES['image'];
  $doctorspecialties=$_POST['doctorspecialties'];
  $filename=$image['name'];
  $fileerror=$image['error'];
  $filetempname=$image['tmp_name'];
  $destinationfile='uploads/'.$filename;
  move_uploaded_file($filetempname, $destinationfile);

  $query=mysqli_query($conn,"insert into  doctor (name,email,phone,city_id,details,image,DoctorSpecialties_id,doctor_registration_id) values
        ('$name','$email','$phone','$city','$details','$destinationfile','$doctorspecialties','$doctor_registration_id')");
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
                           window.location = "viewdoctorlist.php";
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
                           window.location = "adddoctor.php";
                          }
                    })
               </script>
                    <?php

  }


}

?>
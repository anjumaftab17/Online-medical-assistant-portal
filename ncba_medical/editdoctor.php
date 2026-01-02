<?php

session_start();

?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title></title>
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
<?php

if(@$_SESSION['doctor_registration_id']=="")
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
  include'doc_admin_navbar.php';
    if(isset($_POST['edit_btn'])){
 $record_id=$_POST['record_id'];
$query=mysqli_query($conn,"select * from doctor where doctor_id='".$record_id."'");
$row=mysqli_fetch_assoc($query);

}


?>
    
                <div class="container" style="max-width: 578px;">
        
              <br>
                  <h2 class="card-title text-center" style="font-size: 32px;">Update Doctor Registrantion Form</h2>
                  <form class="form-sample" method="post" action="updatedoctor.php"   enctype="multipart/form-data">

                        <div class="form-group">
                      <label for="exampleInputEmail1"><b>First Name</b></label>&nbsp;            
                      <i class=" fa fa-user"></i>
                      <input type="text" class="form-control" name="name"   value="<?php echo $row['name'];?>">
                      <input type="hidden" class="form-control" name="record_id" value="<?php echo $row['doctor_id'];?>"  >
                      </div>
                        <br>    
                      
                      <div class="form-group">
                      <label for="exampleInputEmail1"><b>Email Address</b></label>&nbsp;            
                      <i class=" fa fa-envelope"></i>
                      <input type="email" class="form-control" name="email"  value="<?php echo $row['email'];?>">
                    </div>
                    <br>
                    <div class="form-group">
                      <label for="exampleInputEmail1"><b>Phone / Contact N.o</b></label>&nbsp;            
                      <i class=" fa fa-phone"></i>
                      <input type="text" class="form-control" name="phone" value="<?php echo $row['phone'];?>">
                    </div>
                      <br>
                    <div class="form-group">
                      <label for="exampleInputEmail1"><b>Details</b></label>&nbsp;            
                      <i class=" fa fa-info-circle"></i>
                      <textarea  name="details"><?php echo $row['details'];?></textarea> 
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
                    
                      <option <?php 
                                if($row['city_id']==$rows['city_id'])
                                  {
                                ?>
                                    selected
                                  <?php
                                }?>
                     value="<?php echo $rows['city_id'];?>"><?php echo $rows['city_name'];?></option>
                    <?php
                          }
                    ?>
                  </select>
                      
                    </div>
                    <br>
                      <div class="form-group">
                      <label for="exampleInputEmail1"><b>Choose Doctor Speciality</b></label>&nbsp;            
                      <i class="fa-solid fa-city"></i>
                      <select class="form-select text-capitalize" name="doctorspecialties" aria-label="Default select example">
                    <option value="" disabled selected>Select Doctor Speciality</option>
                        <?php
                          $query=mysqli_query($conn,"Select * from doctorspecialties order by Doctor_Specialties_name asc");
               
                           while ($rows=mysqli_fetch_assoc($query)) {
                        ?>
                    
                      <option <?php 
                                if($row['DoctorSpecialties_id']==$rows['DoctorSpecialties_id'])
                                  {
                                ?>
                                    selected
                                  <?php
                                }?>
                     value="<?php echo $rows['DoctorSpecialties_id'];?>"><?php echo $rows['Doctor_Specialties_name'];?></option>
                    <?php
                          }
                    ?>
                  </select>
                      
                    </div>
                    
                    <br>
                     <div class="form-group">
                      <label for="exampleInputEmail1"><b>Upload Image</b></label>&nbsp;            
                      <i class="fa fa-image"></i>
                      <input type="file" name="newimage" class="form-control" value="<?php echo $row['image']; ?>">
                    </div>

                    
     <input type="hidden" name="oldimage"  class="form-control" value="<?php echo $row['image']; ?>"/>

    <p ><img src="<?php echo $row['image']; ?>"style="width: 200px;height:100px;padding-top: 4px;margin-left: 15px"></p>

                      <br>
                    
                    <div class="row ">
                    <div class="col-md-12  text-center">
                         <input type="submit"  value="Update"  class="btn btn-primary mr-2" name="update_btn">
                          <input type="button"  value="Back" onclick="location.href = 'viewdoctorlist.php';" class="btn btn-dark"> 
                      </div>
                       </div>


                       
                   
                  </form>
      </div>
      
</body>
</html>
<?php
}
?>
<script>
                        CKEDITOR.replace( 'details' );
                        CKEDITOR.config.resize_enabled = false;
                </script>

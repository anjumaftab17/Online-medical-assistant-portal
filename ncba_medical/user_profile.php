<?php include'db.php';
session_start();
// echo $_SESSION['doctor_registration_id'];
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

<body style="background-image: url('https://img.freepik.com/free-vector/clean-medical-background_53876-97927.jpg?w=740&t=st=1664585321~exp=1664585921~hmac=71b136d058a7a37678d5f311a3733fb1390eebf7f8c5eedbeac93f0cba9a87c9'  );
background-repeat: no-repeat;
background-attachment: fixed;
background-size: cover;
">
<?php 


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
   
      <div class="container">
        
              <br>
              <h2 class="card-title text-center bg-dark text-white" style="font-size: 32px;">User  Profile</h2>
                  <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
                <div class="table-responsive">
                <table class="table table-bordered table-striped text-center ">
           <?php
         
              $query=mysqli_query($conn,"Select *
                                    from user where email='".$_SESSION['email']."'");
                
             $row=mysqli_fetch_assoc($query);

              
            ?>
              
            
          <tbody>
            
            <tr  >
              <th scope="col">Name</th><td ><?php echo $row['username'];?></td>
             <th scope="col">Email</th><td ><?php echo $row['email'];?></td>
           </tr>
            <tr>
              <th scope="col">Phone No</th><td><?php echo $row['phone'];?></td>
              
            </tr>
            
            
            <tr class="row ">
              <td >
                <form method="POST" action="edituser.php">
        <input type="hidden" name="record_id" value="<?php echo $row['user_id'];?>"> 
        <input type="hidden" name="edit_btn" value="<?php echo $row['user_id'];?>"> 
        <button  onclick='updatefunction(event)' class="btn btn-warning btn-sm"><i class="fa fa-edit"></i>  Edit</button> 
        </form>
              </td>
              
             
            </tr>
           
            
        
          </tbody>
        </table>
           </div>
            
          </div>
          <!-- content-wrapper ends -->
          <!-- partial:partials/_footer.html -->
         </div>
        <!-- main-panel ends -->
                  
      </div>
   </body>

</html>
<?php

}
?>
<script type="text/javascript">
   
  
function updatefunction() {
event.preventDefault(); // prevent form submit
var form = event.target.form; // storing the form
        Swal.fire({
  title: 'Are you sure?',
  text: "You want to update this data!",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Edit',
   allowOutsideClick: false
}).then((result) => {
  if (result.isConfirmed) {
    form.submit(); 
    
  }
})
}

   


</script>

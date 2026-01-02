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
<body 
style="background-image: url('https://img.freepik.com/free-vector/clean-medical-background-vector_53876-140865.jpg?w=900&t=st=1664588428~exp=1664589028~hmac=6b89e912c1ca9cecf05cab8a02589f95972045feab994b2660613b98afe604be'  );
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

?>

   
<div class="container  justify-content-center  mt-5 text-white " style=" text-align: center; max-width :550px;">
		
  <h1 class="  changepassword" style = "color : Black;">Change Password</h1>

  <hr class="bg-secondary">
  
  <form method="POST">
  
  <div class="form-row">
  	<div class="col">
  		<label for="email" class="mr-sm-2" style = "color : Black;">Enter Old Password:</label>
  	</div>
    <div class="col">
      <input type="Password" class="form-control mb-2 mr-sm-2"  placeholder="Enter Old Password" name="prepass">
    </div>
  </div>
  <div class="form-row">
  	<div class="col">
  		<label for="email" class="mr-sm-2" style = "color : Black;">Enter New Password:</label>
  	</div>
    <div class="col">
      <input type="Password" class="form-control mb-2 mr-sm-2"  placeholder="Enter New Password" name="newpass">
    </div>
  </div>
  <div class="form-row">
  	<div class="col">
  		<label for="email" class="mr-sm-2" style = "color : Black;">Enter Confirm Password:</label>
  	</div>
    <div class="col">
      <input type="Password" class="form-control mb-2 mr-sm-2"  placeholder="Enter Confirm Password" name="confpass">
    </div>
  </div>
  <button type="submit" class="btn btn-primary mb-2 mr-sm-2" name="submit">Change Password</button>
    
</form>
  
</div>
</body>
</html>

<?php

if(isset($_POST['submit']))
{
		$previouspassword=$_POST['prepass'];
		 $newpassword=$_POST['newpass'];
		 $confirmpassword=$_POST['confpass'];
		 
	 
	$q2=mysqli_query($conn,"SELECT * FROM `doctor_registration` WHERE doctor_registration_id='".$_SESSION['doctor_registration_id']."'");
	
			$q3=mysqli_fetch_assoc($q2);
 			//echo $_SESSION['password'];
 			if($previouspassword==$q3['Password'])
				
				{
					if($newpassword!=$confirmpassword)
						{
							?>
							<script>
						    	
						 Swal.fire({
						    icon:'error',
						    type: 'error',
						    title: 'New Password and Confirm Password are not Same...',
						    confirmButtonText: 'Okay. . .',
						    text: 'Please Try Again ...',
						    footer: '',
						    showCloseButton: false,
  							allowOutsideClick: false
						 
						})
						.then(function (result) {
						    if (result.value) {
						        window.location = "change_password.php";
						    }
						});
						    	</script>

							<?php 
					}
					else
					{
						
						$q1="UPDATE `doctor_registration` SET Password='$newpassword' WHERE doctor_registration_id='".$_SESSION['doctor_registration_id']."'";
						$q2=mysqli_query($conn,$q1);
						if($q2)
						{
							?>
    	
							 		<script type="text/javascript">
												 Swal.fire({
											    icon:'success',
											    type: 'success',
											    title: 'Congratulation',
											    confirmButtonText: 'Okay. . .',
											    text: 'Password change Successfully...',
											    footer: '',
											    showCloseButton: false,
                                                allowOutsideClick: false
											})
											.then(function (result) {
											    if (result.value) {
											        window.location = "change_password.php";
											    }
											})
									</script>
		
							<?php

						}
					}

				}
	 else
	 {
		 	?>
		 	<script>
    	
 Swal.fire({
    icon:'error',
    type: 'error',
    title: 'You Enter Wrong Old Password   ...',
    confirmButtonText: 'Okay. . .',
    text: 'Please Try Again ...',
    footer: '',
    allowOutsideClick: false
 
})
.then(function (result) {
    if (result.value) {
        window.location = "change_password.php";
    }
});
    	</script>

		 	<?php

		 }
}
}
?>
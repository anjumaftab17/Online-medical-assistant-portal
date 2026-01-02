<?php
include'db.php';
session_start();
if(isset($_POST['edit_btn'])){
$record_id=$_POST['record_id'];
$query=mysqli_query($conn,"select * from user where user_id='".$record_id."'");
$row=mysqli_fetch_assoc($query);

}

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
<?php include'user_navbar.php';?>
    
                <div class="container">
        
              <br>
                  <h2 class="card-title text-center" style="font-size: 32px;">Update User Registrantion Form</h2>
                  <form class="form-sample" method="post" action="updateuser.php"   enctype="multipart/form-data">

                        <div class="form-group">
                      <label for="exampleInputEmail1"><b>Name</b></label>&nbsp;            
                      <i class=" fa fa-user"></i>
                      <input type="text" class="form-control" name="username"   value="<?php echo $row['username'];?>">
                      <input type="hidden" class="form-control" name="record_id" value="<?php echo $row['user_id'];?>"  >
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
                    
                    <div class="row ">
                    <div class="col-md-12  text-center">
                         <input type="submit"  value="Update"  class="btn btn-primary mr-2" name="update_btn">
                          <input type="button"  value="Back" onclick="location.href = 'user_profile.php';" class="btn btn-dark"> 
                      </div>
                       </div>


                       
                   
                  </form>
      </div>
</body>
</html>


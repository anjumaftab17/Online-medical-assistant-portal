<?php 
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

?>
   <!-- 1st navbar style & tag -->
   
      <div class="container">
        
              <br>
              <h2 class="card-title text-center bg-dark text-white" style="font-size: 32px;">Doctor  Details</h2>
                  <!-- partial -->
        <div class="main-panel">
          <div class="content-wrapper">
                <div class="table-responsive">
                <table class="table table-bordered table-striped text-center ">
           <?php
         
              $query=mysqli_query($conn,"Select doctor.*,city.*, doctorspecialties.*
                                    from doctor 
                                    join city on doctor.city_id=city.city_id  
                                    join doctorspecialties on doctor.DoctorSpecialties_id= doctorspecialties.DoctorSpecialties_id where doctor.doctor_registration_id='".$_SESSION['doctor_registration_id']."'");
                
             $row=mysqli_fetch_assoc($query);

              
            ?>
              
            
          <tbody>
            
            <tr  >
              <th scope="col">Name</th><td ><?php echo $row['name'];?></td>
             <th scope="col">Email</th><td ><?php echo $row['email'];?></td>
           </tr>
            <tr>
              <th scope="col">Phone No</th><td><?php echo $row['phone'];?></td>
              <th scope="col">City</th><td><?php echo $row['city_name'];?></td>
            </tr>
            <tr>
              <th scope="col">Image</th><td><img  style="width:75px;height:75px;border-radius: 0px;"src="<?php echo $row['image']; ?>"></td>
              <th scope="col">Doctor Specialties</th><td><?php echo $row['Doctor_Specialties_name'];?></td>
            </tr>
            <tr>
              <td><label for="exampleInputEmail1"><b>Details</b></label>&nbsp; </td>
              <td>  
                  <textarea  name="details"><?php echo $row['details'];?></textarea> 
                    </td>
            </tr>
            <tr class="row ">
              <td colspan="2">
                <form method="POST" action="editdoctor.php">
        <input type="hidden" name="record_id" value="<?php echo $row['doctor_id'];?>"> 
        <input type="hidden" name="edit_btn" value="<?php echo $row['doctor_id'];?>"> 
        <button  onclick='updatefunction(event)' class="btn btn-warning"><i class="fa fa-edit"></i>  Edit</button> 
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
   
   CKEDITOR.replace( 'details' );
  CKEDITOR.config.resize_enabled = false;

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

    $(document).ready(function() {
        $('#example').dataTable( {
            "columnDefs": [
                {  "searchable": false,
            "orderable": false,
            "targets": 0 }
            ],
            ordering:false,
            lengthMenu:[[5, 10, 25,-1],[5,10,25,"All"]],
        } );
    } );


</script>

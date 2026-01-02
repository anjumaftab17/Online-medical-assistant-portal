<?php include'db.php';?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Page</title>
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
 <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css">
 <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.1.3/css/bootstrap.min.css">

 
<script  src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script  src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script  src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

</head>

<body style="background-image: url('https://img.freepik.com/free-photo/dna-genetic-biotechnology-science-with-scientist-rsquo-s-hands-disruptive-technology-remix_53876-126745.jpg?w=740&t=st=1664587513~exp=1664588113~hmac=f9b6d6513a3008360e552f61a0fa5d8d087a048dbe09a2aee680a24228597b33'  );
background-repeat: no-repeat;
background-attachment: fixed;
background-size: cover;">

   <!-- 1st navbar style & tag -->
   <?php include'navbar.php';?>
      <div class="container">
        
              <br>
              <div class="row">
  <div class="text-white bg-dark text-capitalize text-center " style="font-size: 32px;font-weight: bolder;">All Doctors Detail List</div>
</div>
                <div class="main-panel">
          <div class="content-wrapper">
                <div class="table-responsive">
                <table class="table table-responsive table-striped  justify-content-center  w-100 d-block d-md-table" id="example"  >

           <thead class="thead-dark">
              <tr class="text-capitalize">
                <th scope="col">Sr.#</th>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Phone</th>
                <th scope="col">City</th>
                <th scope="col">Doctor Specilaity</th>
                <th scope="col">Image</th>
                <th scope="col">Description</th>
                
                <th scope="col">Delete</th>
                
              </tr>
            </thead>
          <tbody>
            <?php
              $query=mysqli_query($conn,"Select doctor.*,city.*, doctorspecialties.*
                                    from doctor join city on doctor.city_id=city.city_id  
                                    join doctorspecialties on doctor.DoctorSpecialties_id= doctorspecialties.DoctorSpecialties_id");
                $count=1;
                while ($rows=mysqli_fetch_assoc($query)) {
                
            ?>
           <tr class="text-capitalize">
      <th scope="row"><?php echo $count;?></th>
      <td><?php echo $rows['name'];?></td>
      <td><?php echo $rows['email'];?></td>
      <td><?php echo $rows['phone'];?></td>
      <td><?php echo $rows['city_name'];?></td>
      <td style="display: none;"><?php echo $rows['doctor_registration_id'];?></td>
      <td><?php echo $rows['Doctor_Specialties_name'];?></td>
      <td><img  style="width:75px;height:75px;border-radius: 0px;"src="<?php echo $rows['image']; ?>"></td>
      <td><?php echo $rows['details'];?></td>

        <td>
        <form method="POST" action="deletedoctor.php">
        
        <input type="hidden" name="record_id" value="<?php echo $rows['doctor_id'];?>"> 
        <input type="hidden" name="del_btn" value="<?php echo $rows['doctor_id'];?>"> 
        <input type="hidden" name="doctor_registration_id" value="<?php echo $rows['doctor_registration_id'];?>"> 
        <button onclick='deletefunction(event)' class="btn btn-danger btn-sm" ><i class="fa fa-trash"></i>  Delete</button>
        </form>
      </td>
      <!-- onclick="deletefunction(event);" -->
    </tr>
    <?php
    $count++;
        }
    ?>
          </tbody>
        </table>
           </div>
            
          </div>
          <!-- content-wrapper ends -->
          
        </div>
                  
      </div>
   </body>

</html>
<script type="text/javascript">
 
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



   function deletefunction() {
event.preventDefault(); // prevent form submit
var form = event.target.form; // storing the form
        Swal.fire({
  title: 'Are you sure?',
  text: "You want to delete this!",
  icon: 'warning',
  showCancelButton: true,
  confirmButtonColor: '#3085d6',
  cancelButtonColor: '#d33',
  confirmButtonText: 'Delete',
   allowOutsideClick: false
}).then((result) => {
  if (result.isConfirmed) {
    form.submit(); 
    
  }
})
}

 
   

</script>

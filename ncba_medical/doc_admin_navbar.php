<!-- 1st navbar style & tag -->
   <nav class="navbar navbar-expand-lg navbar-light bg-info">
    
        <div class="col-2 mx-4"> <a class="navbar-brand" href="doctor_adminpanel.php"><b>MEDICAL <br> ASSISTANCE PORTAL</b></a></div>
       
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll"
            aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarScroll" >
                 
                 <ul class="navbar-nav ms-5 my-5 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
                <li class="nav-item px-4">
                    <a class="nav-link btn btn-light" aria-current="page" href="doctor_adminpanel.php"><b>Home</b> </a>
                </li>
                
                <li class="nav-item px-4" <?php
                 include'db.php';
                 $query=mysqli_query($conn,"Select * from doctor where doctor_registration_id=".$_SESSION['doctor_registration_id']);
                   if(mysqli_num_rows($query)>0){
                        echo " style='display: none'"; }
                   
                    ?>>
                    <a class="nav-link btn btn-light" href="adddoctor.php"><b>Add Details</b> </a>
                </li>
               
                                <li class="nav-item px-4" <?php
                 include'db.php';
                 $query=mysqli_query($conn,"Select * from doctor where doctor_registration_id=".$_SESSION['doctor_registration_id']);
                   if(mysqli_num_rows($query)==0){
                        echo " style='display: none'"; }
                   
                    ?>>
                    <a class="nav-link btn btn-light" href="viewdoctorlist.php"><b>View Details</b> </a>
                </li>
               <li class="nav-item px-4">
                    <a class="nav-link btn btn-light" aria-current="page" href="change_password.php"><b>Change Password</b> </a>
                </li>
                               
                <div class="col-4 mx-5" style="width: auto;">
                <button class="btn btn-warning mr-3" type="button" style="padding: 0px;"><a href="logout.php" style="text-decoration: none;font-size: 16px; color: white; display: block;padding:6px;">Logout</a> </button>
                
            </div>
              
              </ul>
       
          
      
        </div>
    
        </nav>
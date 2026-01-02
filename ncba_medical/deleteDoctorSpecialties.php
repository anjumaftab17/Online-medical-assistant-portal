<?php
include'db.php';
if(isset($_POST['del_btn'])){
 $record_id=$_POST['record_id'];
$query=mysqli_query($conn,"delete from DoctorSpecialties where DoctorSpecialties_id='".$record_id."'");
if($query){
	header('location:viewDoctorSpecialtieslist.php');
	}
}

?>

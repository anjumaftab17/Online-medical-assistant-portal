<?php
include'db.php';
if(isset($_POST['del_btn'])){
echo  $record_id=$_POST['record_id'];
echo  $doctor_registration_id=$_POST['doctor_registration_id'];
$query=mysqli_query($conn,"delete from doctor where doctor_id='".$record_id."'");
$query=mysqli_query($conn,"delete from doctor_registration where doctor_registration_id='".$doctor_registration_id."'");
if($query){
	header('location:viewdoctorlists.php');
	}

}
?>

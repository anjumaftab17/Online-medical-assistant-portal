<?php
include'db.php';
if(isset($_POST['del_btn'])){
  $record_id=$_POST['record_id'];
// echo  $doctor_registration_id=$_POST['doctor_registration_id'];
$query=mysqli_query($conn,"delete from user where user_id='".$record_id."'");
// $query=mysqli_query($conn,"delete from doctor_registration where doctor_registration_id='".$doctor_registration_id."'");
if($query){
	header('location:viewuserlist.php');
	}

}
?>

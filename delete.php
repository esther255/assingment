?php 

include 'connetion.php';
$w=$_GET['a'];
$del=mysqli_query($con,"DELETE FROM students WHERE stu_id='$w'");
if ($del) {
	header('location:studdisplay.php');
}
else{
	echo "Error";
}
 ?>

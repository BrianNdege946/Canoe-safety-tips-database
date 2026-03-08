<?php
$con= mysqli_connect('localhost:330', 'root', 'B35657088', 'form_users');
if($con){
    echo "Connection sucessful";

}
else{
    echo "Connection failed";
}
mysqli_select_db($con, 'form_users');

$Name=$_POST['Name'];
$Email=$_POST['Email'];
$Phonenumber=$_POST['Phone number'];
$Canoetype=$_POST['Canoe type'];
$Purpose=$_POST['Purpose'];
$Sailingdate=$_POST['Sailing date'];
$query="INSERT INTO booking (Name, Email, Phonenumber, Canoetype, Purpose, Sailingdate) VALUES ('$Name', '$Email', '$Phonenumber', '$Canoetype', '$Purpose', '$Sailingdate')";
mysqli_query($con, $query);
header('location:BOOK.html');
?>
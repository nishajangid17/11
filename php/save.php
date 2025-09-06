<?php

$_SERVER ="localhost";
$username ="root";
$password ="";
$dbname ="nishacoding";

$con = mysqli_connect($_SERVER,$username, $password, $dbname);

if(!$con)
{
    echo"not connected";
}
else{
    echo"connected succcessfully";
}


$username= $_POST['username'];
$password= $_POST['password'];

$sql ="INSERT INTO `test`(`username`, `password`) VALUES ('$username', '$password')";

$result = mysqli_query($con,$sql);

if($result)
{
    echo"data submited";
}
else{
    echo"query failed...";
}
?>

<?php

$conn = mysqli_connect("localhost", "root","","secutesting");

if(!$conn){
    die ("error!");
}

$username = $_POST['username'];
$password = $_POST['password'];


$sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";

$result = mysqli_query($conn, $sql);

if(mysqli_num_rows($result) > 0){
    echo("Congrats!");
    exit();
} else {
    echo("SALA GED YAH!");

mysqli_close();
}
?>
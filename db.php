<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "cloud_storange"
);

if(!$conn){
    die(mysqli_connect_error());
}

?>
<?php
$connection = mysqli_connect('localhost','root','','crud_operations');
if(!$connection){
    die("Connection failed:".mysqli_connect_errno());
}
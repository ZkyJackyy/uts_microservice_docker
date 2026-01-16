<?php

$host = "db";          
$db   = "uts_microservice_zacky";  
$user = "userku";      
$pass = "passku";      

$con = new mysqli($host, $user, $pass, $db);

if ($con->connect_error) {
    die("Koneksi gagal: " . $con->connect_error);
}
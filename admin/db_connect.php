<?php 

$conn = new mysqli('127.0.0.1:3307', 'root', '', 'fos_db') 
    or die("Could not connect to mysql".mysqli_error($conn));

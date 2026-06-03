<?php
$conn = mysqli_connect("localhost", "root", "", "pendaftaran_smk");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
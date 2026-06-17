<?php

$conn = mysqli_connect(
    "sql106.infinityfree.com",
    "if0_42204395",
    "1lSyDTL7JVxnSaB",
    "if0_42204395_portfolio"
);

if(!$conn){
    die("Koneksi gagal: " . mysqli_connect_error());
}
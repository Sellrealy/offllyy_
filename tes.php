<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "portfolio"
);

if($conn){
    echo "Koneksi berhasil";
}else{
    echo "Koneksi gagal";
}
?>
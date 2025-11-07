        

<?php

//gunakan fungsi di bawah ini agar session bisa dibuat
session_start();

//koneksi ke database latihan
$koneksi = mysqli_connect("localhost", "root", "", "latihan");

//ambil data yang diparsing dari form sebelumnya
$judul  = $_POST['judul'];
$isi    = $_POST['isi'];

//masukkan data ke dalam tabel post
$insert = mysqli_query($koneksi, "insert into post set judul='$judul', isi='$isi'");

//set session sukses
$_SESSION["sukses"] = 'Data Berhasil Disimpan';

//redirect ke halaman index.php
header('Location: index.php');   

?>

<?php
session_start();
//TODO 1. Mengkoneksikan Database dengan Aplikasi
//Koneksi ke database
$conn = mysqli_connect("localhost","root","","inventaris_ski");

//TODO 12. Membuat Penghubung Tambah Barang ke Database
//tambah barang
if(isset($_POST['simpandatabarang'])){
	$kd_barang = $_POST['kd_barang'];
	$nama_barang = $_POST['nama_barang'];
	$stok = $_POST['stok'];
	$dipakai = $_POST['dipakai'];
	$rusak = $_POST['rusak'];
	$tersedia = $_POST['tersedia'];

	$addtotable = mysqli_query($conn,"insert into barang (K_barang, Nama_Barang, Stok, Dipakai, Rusak, Tersedia) values('$kd_barang','$nama_barang','$stok','$dipakai','$rusak','$tersedia')");
	if($addtotable){
		header('location:index.php');
	}else{
		echo 'Gagal';
		header('location:index.php');
	}
}

//TODO 13. Membuat Penghubung Update Barang ke Database
//update barang
if(isset($_POST['updatedatabarang'])){
	$kd_barang = $_POST['kd_barang'];
	$nama_barang = $_POST['nama_barang'];
	$stok = $_POST['stok'];
	$dipakai = $_POST['dipakai'];
	$rusak = $_POST['rusak'];
	$tersedia = $_POST['tersedia'];

	$update = mysqli_query($conn,"update barang set K_barang='$kd_barang', Nama_Barang='$nama_barang',Stok='$stok',Dipakai='$dipakai',Rusak='$rusak',Tersedia='$tersedia' where K_barang ='$kd_barang'");
	if($update){
		header('location:index.php');
	}else{
		echo 'Gagal';
		header('location:index.php');
	}
}

//TODO 14. Membuat Penghubung Hapus Barang ke Database
//hapus barang
if(isset($_POST['hapusdatabarang'])){
	$kd_barang = $_POST['kd_barang'];

	$hapus = mysqli_query($conn, "delete from barang where K_barang='$kd_barang'");
	if($hapus){
		header('location:index.php');
	}else{
		echo 'Gagal';
		header('location:index.php');
	}
}
?>
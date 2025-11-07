<!DOCTYPE HTML>
<html>
<head>
	<title>Membuat kode otomatis menggunakan php</title>
</head>
<body>

	<h2>Membuat Penomoran Otomatis</h2>

<?php

//hubungkan dengan db
include 'koneksi.php';

//mengambil data barang dengan yang terbesar
$query = mysqli_query($koneksi, "SELECT MAX(kode) as kodeTerbesar FROM BARANG");
$data = mysqli_fetch_array($query);
$kodeBarang = $data['kodeTerbesar'];

//mrgambil data dari kode barang terbesar menggunakan fungsi sub str
//dan diubah ke integer dengan int
$urutan = (int)substr($kodeBarang, 3, 3);

//bilangan yang diambil ini ditambah 1 untuk menentukan nomor berikutnya

$urutan++;

//membentuk kode barang baru
//perintah sprint ("%03s", 15 ); berguna untuk membuat string menjadi 3 karakter
//angka yang diambil sigabungkan dengan kode huruf yang kita inginkan 

$huruf = "BRG";
$kodeBarang = $huruf . sprintf("%03s", $urutan);


?> 

<form method="POST" action="simpan.php">
	<label for="kode">Kode Barang</label>
	<input type="text" name="kode" value="<?php echo "$kodeBarang";?>">
	<br>

	<label for="nama">Nama BArang</label>
	<input type="text" name="nama">
	<br>

	<label for="jumlah">jumlah</label>
	<input type="number" name="jumlah">
	<br>

	<label for="harga">Harga</label>
	<input type="number" name="harga">
	<br>

	<input type="submit" value="simpan">
</form>
<br>
<hr>
<br>

	<table border="1">
		<thead>
			<tr>
				<th>Kode</th>
				<th>Nama Barang</th>
				<th>Jumlah</th>
				<th>Harga</th>
			</tr>
		</thead>
		<tbody>
			<?php 
			$barang = mysqli_query($koneksi,"SELECT * FROM barang");
			while($b = mysqli_fetch_array($barang)){
				?>
				<tr>
					<td><?php echo $b['kode']; ?></td>
					<td><?php echo $b['nama_barang']; ?></td>
					<td><?php echo $b['jumlah']; ?></td>
					<td><?php echo "Rp. ".number_format($b['harga'])." ,-"; ?></td>
				</tr>
				<?php 
			}
			?>
		</tbody>
	</table>
 


</body>
</html>

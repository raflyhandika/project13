<?php
require 'koneksi.php';
$id = $_POST['id'];
$xnim = $_POST['nim'];
$xnama = $_POST['nama'];
$xumur = $_POST['umur'];
$xtempatLahir = $_POST['tempatLahir'];
$xtanggaLahir = $_POST['tanggaLahir'];
$xjmlSaudara = $_POST['jumlahSaudara'];
$xalamat = $_POST['alamat'];
$xkota = $_POST['kota'];
$xjenisKelamin = $_POST['jenisKelamin'];
$xstatusKeluarga = $_POST['statusKeluarga'];
$xhobi = isset($_POST['hobi']) ? implode(',', $_POST['hobi']) : '';
$xemail = $_POST['email'];
//$xpass = $_POST['pass'];
if (empty($id)) {
die("ERROR: ID tidak ditemukan");
}
$sql1 = "UPDATE mhs SET
nim='$xnim',
nama='$xnama',
umur='$xumur',
tempatLahir='$xtempatLahir',
tanggaLahir='$xtanggaLahir',
jmlSaudara='$xjmlSaudara',
alamat='$xalamat',
kota='$xkota',
jenisKelamin='$xjenisKelamin',
statusKeluarga='$xstatusKeluarga',
hobi='$xhobi',
email='$xemail'
WHERE id='$id'";
mysqli_query($koneksi, $sql1) or die(mysqli_error($koneksi));
header('location:tampilDataMhs.php');
?>
<?php
include 'header.php';

$nama = $_POST['nama'];
$nim = $_POST['nim'];
$prodi = $_POST['prodi'];
$semester = $_POST['semester'];
$email = $_POST['email'];

if($semester <=2){
    $pesan = "Anda masih mahasiswa tingkat awal.";
}
else{
    $pesan = "Anda sudah mahasiswa tingkat lanjut.";
}
?>

<div class="container">
    <h2>Hasil Data Mahasiswa</h2>

    <p><b>Nama :</b> <?php echo $nama; ?></p>

    <p><b>NIM :</b> <?php echo $nim; ?></p>
    <p><b>Program Studi :</b> <?php echo $prodi; ?></p>
    <p><b>Semester :</b> <?php echo $semester; ?></p>
    <p><b>Email :</b> <?php echo $email; ?></p>

<h3>
<?php echo $pesan; ?>
</h3>

<br>

<a href="form.php">
    <button>Kembali ke Form</button>
</a>

</div>

<?php
include 'footer.php';
?>
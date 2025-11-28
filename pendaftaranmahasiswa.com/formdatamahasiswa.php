<h2>data mahasiswa</h2>

<form action="" method="post">
    <table>
        <tr>
            <td>Nama Mahasiswa</td>
            <td><input type="text" name="nama" required></td>
        </tr>

        <tr>
            <td>NIM</td>
            <td><input type="text" name="nim" required></td>
        </tr>

        <tr>
            <td>Fakultas</td>
            <td><input type="text" name="fakultas" required></td>
        </tr>

        <tr>
            <td>Jurusan</td>
            <td><input type="text" name="jurusan" required></td>
        </tr>

        <tr>
            <td>No HP</td>
            <td><input type="text" name="nohp" required></td>
        </tr>

        <tr>
            <td></td>
            <td><input type="submit" name="proses" value="Daftar"></td>
        </tr>
    </table>
</form>

<?php
include 'koneksi.php';

if (isset($_POST['proses'])) {
    // Ambil data dari form
    $nama     = $_POST['nama'];
    $nim      = $_POST['nim'];
    $fakultas = $_POST['fakultas'];   
    $jurusan  = $_POST['jurusan'];    
    $nohp     = $_POST['nohp'];

    // Query Insert
    $query = "INSERT INTO pendaftaran_mahasiswa (nama, nim, fakultas, jurusan, no_hp)
              VALUES ('$nama', '$nim', '$fakultas', '$jurusan', '$nohp')";

    // Eksekusi query
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Pendaftaran berhasil!'); window.location.href='tampilmahasiswa.php';</script>";
    } else {
        echo 'Error: ' . mysqli_error($koneksi);
    }
}
?>
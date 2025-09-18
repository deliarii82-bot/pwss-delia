<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create-siswa</title>
</head>
<body>
    <form action="" method="post">
    </form>
    <?php
    if(isset($_POST['sumbit'])){
        include "koneksi.php";

        $NIS = $_POST['nis'];
        $nama = $_POST['nama'];
        $jk = $_POST['jk'];
        $alamat = $_POST['alamat'];
        $nohp = $_POST['nohp'];

        $sql = "INSERT INTO siswa VALUES ('$NIS', '$nama', '$jk', '$alamat', '$nohp')";
        $query = mysqli_query($koneksi, $sql);
        if($query){
            echo "data berhasil disimpan";
            ?>
            <a href="siswa.php">Lihat Data</a>
            <?php
        }
    }
    ?>
</body>
</html>
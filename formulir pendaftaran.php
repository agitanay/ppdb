<?php
include 'koneksi.php';

if (isset($_POST['send'])) {
    $no = mysqli_real_escape_string($conn, $_POST['no_pendaftaran']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $jenis = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $asal = mysqli_real_escape_string($conn, $_POST['asal_sekolah']);
    $jurusan = mysqli_real_escape_string($conn, $_POST['jurusan_pilihan']);
    $kelas = mysqli_real_escape_string($conn, $_POST['kelas']);
    $telepon = mysqli_real_escape_string($conn, $_POST['no_telepon']);

    $cek_nomor = mysqli_query($conn, "SELECT * FROM pendaftar WHERE no_pendaftaran = '$no'");
    
    if (mysqli_num_rows($cek_nomor) > 0) {
        echo "<script>alert('Nomor pendaftaran sudah terdaftar! Gunakan nomor lain.'); window.history.back();</script>";
    } else {
        $query = mysqli_query($conn, "INSERT INTO pendaftar (no_pendaftaran, nama_lengkap, jenis_kelamin, asal_sekolah, jurusan_pilihan, kelas, no_telepon) 
                                      VALUES ('$no', '$nama', '$jenis', '$asal', '$jurusan', '$kelas', '$telepon')");

        if ($query) {
            $id_baru = mysqli_insert_id($conn);
            echo "<script>alert('Pendaftaran Berhasil! Silakan periksa kembali data Anda.'); window.location='selesai.php?id=$id_baru';</script>";
        } else {
            echo "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir</title>
    <link rel="stylesheet" href="css/formulir.css">
</head>
<body>

    <div class="container">
        <h2>Formulir Pendaftaran</h2>
        <p>Silakan isi data calon siswa dengan lengkap dan benar.</p>
        <hr>

        <form action="" method="POST">
            
            <div class="form-group">
                <label for="no_pendaftaran">Nomor Pendaftaran:</label>
                <input type="text" id="no_pendaftaran" name="no_pendaftaran" required>
            </div>

            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap:</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label>Jenis Kelamin:</label>
                <div class="radio-group">
                    <label class="radio-option" for="laki">
                        <input type="radio" id="laki" name="jenis_kelamin" value="Laki-laki" required>
                        Laki-laki
                    </label>
                    <label class="radio-option" for="perempuan">
                        <input type="radio" id="perempuan" name="jenis_kelamin" value="Perempuan" required>
                        Perempuan
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="asal_sekolah">Asal Sekolah:</label>
                <input type="text" id="asal_sekolah" name="asal_sekolah" required>
            </div>

            <div class="form-group">
                <label for="jurusan_pilihan">Jurusan Pilihan:</label>
                <select id="jurusan_pilihan" name="jurusan_pilihan" required>
                    <option value=""> Pilih Jurusan </option>
                    <option value="RPL">RPL (Rekayasa Perangkat Lunak)</option>
                    <option value="TB">TB (Tata Busana)</option>
                    <option value="TSM">TSM (Teknik Sepeda Motor)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="kelas">Pilih Kelas:</label>
                <select name="kelas" id="kelas" required>
                    <option value="">Kelas</option>
                    <option value="10">10</option>
                    <option value="11">11</option>
                    <option value="12">12</option>
                </select>
            </div>

            <div class="form-group">
                <label for="no_telepon">Nomor Telepon / WhatsApp:</label>
                <input type="tel" id="no_telepon" name="no_telepon" required>
            </div>

            <div class="btn-group">
                <button type="submit" name="send">Kirim Pendaftaran</button>
                <button type="reset">Reset</button>
            </div>

        </form>
    </div>

</body>
</html>
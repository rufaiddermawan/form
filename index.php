<!DOCTYPE html>
<html>
<head>
    <title>Formulir Pendaftaran</title>
    <style>
        body {
            font-family: Arial;
        }
        .container {
            width: 400px;
            border: 1px solid #ccc;
            padding: 20px;
            margin: auto;
        }
        h2 {
            text-align: left;
        }
        table {
            width: 100%;
        }
        td {
            padding: 5px;
        }
        input[type=text], input[type=number], input[type=password], textarea, select {
            width: 100%;
        }
        .button-container {
            text-align: left;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <hr>
        <h2>Data Diri</h2>
        <hr>
        <form method="POST" action="">
            <table>
                <tr>
                    <td>Nama Lengkap :</td>
                    <td><input type="text" name="nama_lengkap" required></td>
                </tr>
                <tr>
                    <td>Nama Panggilan :</td>
                    <td><input type="text" name="nama_panggilan"></td>
                </tr>
                <tr>
                    <td>NIM :</td>
                    <td><input type="number" name="nim" required></td>
                </tr>
                <tr>
                    <td>Alamat :</td>
                    <td><textarea name="alamat" rows="2"></textarea></td>
                </tr>
                <tr>
                    <td>Jenis Kelamin :</td>
                    <td>
                        <input type="radio" name="jk" value="Laki-Laki"> Laki-Laki
                        <input type="radio" name="jk" value="Perempuan"> Perempuan
                    </td>
                </tr>
                <tr>
                    <td>Hobi :</td>
                    <td>
                        <input type="checkbox" name="hobi[]" value="Baca"> Baca<br>
                        <input type="checkbox" name="hobi[]" value="Nonton"> Nonton<br>
                        <input type="checkbox" name="hobi[]" value="Tidur"> Tidur
                    </td>
                </tr>
                <tr>
                    <td>Prodi :</td>
                    <td>
                        <select name="prodi">
                            <option>- Pilih Prodi -</option>
                            <option value="Sistem Informasi">Sistem Informasi</option>
                            <option value="Ilmu Komputer">Ilmu Komputer</option>
                            <option value="Teknik Informatika">Teknik Informatika</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Semester :</td>
                    <td><input type="number" name="semester"></td>
                </tr>
                <tr>
                    <td>Password :</td>
                    <td><input type="password" name="password"></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <div class="button-container">
                            <input type="submit" name="proses" value="Proses">
                            <input type="reset" value="Batal">
                        </div>
                    </td>
                </tr>
            </table>
        </form>

        <?php
        if (isset($_POST['proses'])) {
            echo "<hr>";
            echo "<h3>Data Diri</h3>";
            echo "<hr>";
            echo "Nama Lengkap: " . $_POST['nama_lengkap'] . "<br>";
            echo "Nama Panggilan: " . $_POST['nama_panggilan'] . "<br>";
            echo "NIM: " . $_POST['nim'] . "<br>";
            echo "Alamat: " . $_POST['alamat'] . "<br>";
            echo "Jenis Kelamin: " . $_POST['jk'] . "<br>";
            echo "Hobi: ";
            if (!empty($_POST['hobi'])) {
                echo implode(", ", $_POST['hobi']);
            }
            echo "<br>";
            echo "Prodi: " . $_POST['prodi'] . "<br>";
            echo "Semester: " . $_POST['semester'] . "<br>";
            echo "Password: " . $_POST['password'] . "<br>";
        }
        ?>
    </div>
</body>
</html>

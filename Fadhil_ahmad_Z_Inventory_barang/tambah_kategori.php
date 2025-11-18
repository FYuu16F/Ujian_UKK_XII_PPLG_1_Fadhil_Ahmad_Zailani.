<?php
include 'config/db.php';

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];

    if (!empty($nama)) {
        $query = "INSERT INTO categories (nama) VALUES ('$nama')";
        mysqli_query($conn, $query);

        header("Location: index.php");  
        exit;
    } else {
        $error = "Nama kategori tidak boleh kosong!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef6ff;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 90%;
            max-width: 450px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        h2 {
            text-align: center;
            color: #0b5ed7;
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 15px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 6px;
            border: 1px solid #bcd0ff;
            background: #f7faff;
        }
        .btn {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #0b5ed7;
            border: none;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        .btn:hover {
            background: #0a4db3;
        }
        .btn-back {
            display: block;
            text-align: center;
            margin-top: 12px;
            padding: 12px;
            background: #6c99ff;
            color: white;
            border-radius: 6px;
            text-decoration: none;
        }
        .btn-back:hover {
            background: #527ee8;
        }
        .error {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Tambah Kategori</h2>

    <?php if (!empty($error)) echo "<div class='error'>$error</div>"; ?>

    <form method="POST">
        <label>Nama Kategori</label>
        <input type="text" name="nama" placeholder="Contoh: Elektronik" required>

        <button type="submit" name="submit" class="btn">Simpan</button>
        <a class="btn-back" href="index.php">Kembali</a>
    </form>
</div>

</body>
</html>

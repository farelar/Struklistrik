<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Pelanggan</title>
</head>
<body>
    <h2>Data Pelanggan</h2>
    <a href="pelanggan.php?add">Tambah Pelanggan</a>
    <hr>

    <?php
    // CREATE
    if (isset($_POST['simpan'])) {
        $id   = $_POST['id'];
        $nama = $_POST['nama'];
        $gol  = $_POST['gol'];
        $daya = $_POST['daya'];

        $sql = "INSERT INTO Pelanggan VALUES('$id','$nama','$gol','$daya')";
        $conn->query($sql);
    }

    // DELETE
    if (isset($_GET['hapus'])) {
        $id = $_GET['hapus'];
        $conn->query("DELETE FROM Pelanggan WHERE ID_Pelanggan='$id'");
    }

    // READ
    $result = $conn->query("SELECT * FROM Pelanggan");
    echo "<table border=1 cellpadding=5 cellspacing=0>
    <tr><th>ID</th><th>Nama</th><th>Gol</th><th>Daya</th><th>Aksi</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['ID_Pelanggan']}</td>
            <td>{$row['Nama_Pelanggan']}</td>
            <td>{$row['Gol_Tarif']}</td>
            <td>{$row['Daya']}</td>
            <td>
                <a href='pelanggan.php?hapus={$row['ID_Pelanggan']}'>Hapus</a>
            </td>
        </tr>";
    }
    echo "</table>";
    ?>

    <?php if (isset($_GET['add'])): ?>
    <h3>Form Tambah Pelanggan</h3>
    <form method="post">
        ID: <input type="text" name="id"><br><br>
        Nama: <input type="text" name="nama"><br><br>
        Gol: <input type="text" name="gol"><br><br>
        Daya: <input type="number" name="daya"><br><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>
    <?php endif; ?>

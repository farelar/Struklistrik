<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>CRUD Konter</title>
</head>
<body>
    <h2>Data Konter</h2>
    <a href="konter.php?add">Tambah Konter</a>
    <hr>

    <?php
    // CREATE
    if (isset($_POST['simpan'])) {
        $nama = $_POST['nama'];
        $sql = "INSERT INTO Konter (Nama_Konter) VALUES('$nama')";
        $conn->query($sql);
    }

    // DELETE
    if (isset($_GET['hapus'])) {
        $id = $_GET['hapus'];
        $conn->query("DELETE FROM Konter WHERE ID_Konter='$id'");
    }

    // READ
    $result = $conn->query("SELECT * FROM Konter");
    echo "<table border=1 cellpadding=5 cellspacing=0>
    <tr><th>ID Konter</th><th>Nama Konter</th><th>Aksi</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
            <td>{$row['ID_Konter']}</td>
            <td>{$row['Nama_Konter']}</td>
            <td>
                <a href='konter.php?hapus={$row['ID_Konter']}'>Hapus</a>
            </td>
        </tr>";
    }
    echo "</table>";
    ?>

    <?php if (isset($_GET['add'])): ?>
    <h3>Form Tambah Konter</h3>
    <form method="post">
        Nama Konter: <input type="text" name="nama"><br><br>
        <button type="submit" name="simpan">Simpan</button>
    </form>
    <?php endif; ?>
</body>
</html>

<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Pencatatan Pelanggaran Siswa</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; margin: 40px; background-color: #f4f7f6; color: #333; }
        h2 { color: #2c3e50; }
        
        form { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px; }
        input { padding: 10px; margin: 5px 0; border: 1px solid #ddd; border-radius: 4px; width: 200px; }
        button { padding: 10px 20px; background-color: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background-color: #219150; }
        
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        th { background-color: #34495e; color: white; padding: 15px; text-align: left; }
        td { padding: 12px; border-bottom: 1px solid #ddd; }
        tr:hover { background-color: #f9f9f9; }
        
        a { color: #e74c3c; font-weight: bold; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <h2>Pencatatan Pelanggaran Siswa (BK)</h2>

    <form action="proses.php" method="POST">
        <input type="text" name="nis" placeholder="NIS" required>
        <input type="text" name="nama_siswa" placeholder="Nama Siswa" required>
        <input type="text" name="jenis_pelanggaran" placeholder="Jenis Pelanggaran" required>
        <input type="number" name="poin" placeholder="Poin" required>
        <button type="submit" name="tambah">Simpan Data</button>
    </form>

    <table>
        <tr>
            <th>ID</th><th>NIS</th><th>Nama Siswa</th><th>Jenis Pelanggaran</th><th>Poin</th><th>Aksi</th>
        </tr>
        <?php
        $data = mysqli_query($conn, "SELECT * FROM pelanggaran");
        while ($row = mysqli_fetch_assoc($data)) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nis']}</td>
                <td>{$row['nama_siswa']}</td>
                <td>{$row['jenis_pelanggaran']}</td>
                <td>{$row['poin']}</td>
                <td><a href='proses.php?hapus={$row['id']}' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a></td>
            </tr>";
        }
        ?>
    </table>

</body>
</html>
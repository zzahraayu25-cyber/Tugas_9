<?php
include 'komponen/koneksi.php';
include 'komponen/header.php'; 

$sql = "
    SELECT 
        n.nilai, n.nilaiHuruf, 
        mhs.nim, mhs.nama AS namaMahasiswa,
        mk.namaMatkul
    FROM 
        tbl_nilai n
    JOIN 
        tbl_mahasiswa mhs ON n.nim = mhs.nim
    JOIN 
        tbl_matkul mk ON n.kodeMatkul = mk.kodeMatkul
    ORDER BY mhs.nama ASC, mk.namaMatkul ASC
";
$result = $koneksi->query($sql);

?>

    <h2 class="header-title text-center">Transkrip Nilai Mahasiswa</h2>

    <div class="table-responsive">
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>NIM</th>
                    <th>Nama Mahasiswa</th>
                    <th>Mata Kuliah</th>
                    <th>Nilai Angka</th>
                    <th>Nilai Huruf</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['nim']; ?></td>
                    <td><?php echo $row['namaMahasiswa']; ?></td>
                    <td><?php echo $row['namaMatkul']; ?></td>
                    <td><?php echo $row['nilai']; ?></td>
                    <td><span class="badge rounded-pill text-bg-info"><?php echo $row['nilaiHuruf']; ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning text-center" role="alert">
            Tidak ada data nilai ditemukan.
        </div>
    <?php endif; ?>
    </div>

</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $koneksi->close(); ?>
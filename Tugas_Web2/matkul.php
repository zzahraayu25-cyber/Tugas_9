<?php
include 'komponen/koneksi.php';
include 'komponen/header.php'; 

$sql = "
    SELECT 
        m.kodeMatkul, m.namaMatkul, m.sks, d.nama AS namaDosen
    FROM 
        tbl_matkul m
    JOIN 
        tbl_dosen d ON m.nidn = d.nidn
    ORDER BY m.kodeMatkul ASC
";
$result = $koneksi->query($sql);

?>

    <h2 class="header-title text-center">Data Mata Kuliah</h2>

    <div class="table-responsive">
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Dosen Pengampu</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['kodeMatkul']; ?></td>
                    <td><?php echo $row['namaMatkul']; ?></td>
                    <td><?php echo $row['sks']; ?></td>
                    <td><?php echo $row['namaDosen']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning text-center" role="alert">
            Tidak ada data mata kuliah ditemukan.
        </div>
    <?php endif; ?>
    </div>

</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $koneksi->close(); ?>
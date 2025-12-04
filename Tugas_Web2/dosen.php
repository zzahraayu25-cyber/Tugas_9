<?php
include 'komponen/koneksi.php'; 
include 'komponen/header.php';

$sql = "SELECT nidn, nama, prodi, email FROM tbl_dosen ORDER BY nidn ASC";
$result = $koneksi->query($sql);

?>

    <h2 class="header-title text-center">Data Dosen </h2>

    <div class="table-responsive">
    <?php if ($result->num_rows > 0): ?>
        <table class="table table-striped table-hover align-middle">
            <thead>
                <tr>
                    <th>NIDN</th>
                    <th>Nama Lengkap</th>
                    <th>Program Studi</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['nidn']; ?></td>
                    <td><?php echo $row['nama']; ?></td>
                    <td><?php echo $row['prodi']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else: ?>
        <div class="alert alert-warning text-center" role="alert">
            Tidak ada data dosen ditemukan.
        </div>
    <?php endif; ?>
    </div>

</div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php $koneksi->close(); ?>
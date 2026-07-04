<?php
$search      = $_GET['search']  ?? '';
$jurusan     = $_GET['jurusan'] ?? '';
$kelas       = $_GET['kelas']   ?? '';
$order_field = $_GET['sort']    ?? '';
$order_mode  = $_GET['order']   ?? '';
$hasFilter   = !empty($search) || !empty($jurusan) || !empty($kelas);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
<link rel="stylesheet" href="media/css/index.css">

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
</head>
<body>

<header class="topbar">
    <div class="topbar-brand">&#10024; SiData Siswa</div>
    <div class="topbar-user">
        Halo, <strong><?= htmlspecialchars($_SESSION['username']) ?></strong>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</header>

<div class="container">

    <div class="page-header">
        <div class="page-title">
            <h1>Daftar Siswa</h1>
            <p>Kelola data siswa sekolah</p>
        </div>
        <a href="tambah.php" class="btn btn-primary">+ Tambah Siswa</a>
    </div>

    <!-- Flash Message -->
    <?php if (!empty($success)): ?>
        <div class="alert alert-success" style="margin-bottom:15px;"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" style="margin-bottom:15px;"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <div class="search-card">
        <form method="GET" action="index.php" id="formCari">
            <div class="search-grid">
                <div class="form-group">
                    <label>Cari Nama / NIS</label>
                    <div class="input-wrap">
                        <input type="text" name="search" class="form-control"
                               placeholder="Nama atau NIS..."
                               value="<?= htmlspecialchars($search) ?>" id="inputSearch">
                        <?php if (!empty($search)): ?>
                        <button type="button" class="input-clear" onclick="clearField('inputSearch')">&#x2715;</button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Jurusan</label>
                    <div class="input-wrap">
                        <input type="text" name="jurusan" class="form-control"
                               placeholder="Contoh: RPL..."
                               value="<?= htmlspecialchars($jurusan) ?>" id="inputJurusan">
                        <?php if (!empty($jurusan)): ?>
                        <button type="button" class="input-clear" onclick="clearField('inputJurusan')">&#x2715;</button>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="form-group">
                    <label>Kelas</label>
                    <div class="input-wrap">
                        <input type="text" name="kelas" class="form-control"
                               placeholder="Contoh: X, XI, XII..."
                               value="<?= htmlspecialchars($kelas) ?>" id="inputKelas">
                        <?php if (!empty($kelas)): ?>
                        <button type="button" class="input-clear" onclick="clearField('inputKelas')">&#x2715;</button>
                        <?php endif; ?>
                    </div>
                </div>
                <button type="submit" class="btn-search">&#128269; Cari</button>
            </div>
        </form>
    </div>

    <?php if ($hasFilter): ?>
    <div class="filter-tags">
        <?php if (!empty($search)): ?>
        <span class="tag">Nama/NIS: <?= htmlspecialchars($search) ?>
            <a href="?<?= http_build_query(array_diff_key($_GET, ['search' => ''])) ?>" class="tag-x">&#x2715;</a>
        </span>
        <?php endif; ?>
        <?php if (!empty($jurusan)): ?>
        <span class="tag">Jurusan: <?= htmlspecialchars($jurusan) ?>
            <a href="?<?= http_build_query(array_diff_key($_GET, ['jurusan' => ''])) ?>" class="tag-x">&#x2715;</a>
        </span>
        <?php endif; ?>
        <?php if (!empty($kelas)): ?>
        <span class="tag">Kelas: <?= htmlspecialchars($kelas) ?>
            <a href="?<?= http_build_query(array_diff_key($_GET, ['kelas' => ''])) ?>" class="tag-x">&#x2715;</a>
        </span>
        <?php endif; ?>
        <a href="index.php" class="tag-reset">&#x2715; Reset Semua</a>
    </div>
    <?php endif; ?>

    <div class="table-wrap">
        <div class="table-meta">
            <span>Total <strong><?= isset($listSiswa) ? $listSiswa->num_rows : 0 ?> siswa</strong> ditemukan</span>
            <?php if ($hasFilter): ?><span class="filter-active-label">Filter aktif</span><?php endif; ?>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>#</th>
                    <th>
                        <a href="?sort=nis&order=<?= ($order_field == 'nis' && $order_mode == 'ASC') ? 'DESC' : 'ASC' ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                            NIS <?= $order_field == 'nis' ? ($order_mode == 'ASC' ? '&#8593;' : '&#8595;') : '' ?>
                        </a>
                    </th>
                    <th>
                        <a href="?sort=nama_lengkap&order=<?= ($order_field == 'nama_lengkap' && $order_mode == 'ASC') ? 'DESC' : 'ASC' ?><?= !empty($search) ? '&search=' . urlencode($search) : '' ?>">
                            Nama <?= $order_field == 'nama_lengkap' ? ($order_mode == 'ASC' ? '&#8593;' : '&#8595;') : '' ?>
                        </a>
                    </th>
                    <th>J/K</th>
                    <th>Jurusan</th>
                    <th>Kelas</th>
                    <th>Gol. Darah</th>
                    <th>Nama Ibu</th>
                    <th>No. Telp</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; if (isset($listSiswa)) while ($s = $listSiswa->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php if (!empty($s['file'])): ?>
                        <img src="<?= base_url() ?>media/images/<?= htmlspecialchars($s['file']) ?>" width="80px" alt="" />
                    <?php else: ?>
                        <span style="color:#ccc;">-</span>
                    <?php endif; ?>
                </td>
                <td><?= $no++ ?></td>
                <td class="nis-cell"><?= htmlspecialchars($s['nis']) ?></td>
                <td><?= htmlspecialchars($s['nama_lengkap']) ?></td>
                <td><span class="badge <?= $s['jenis_kelamin'] === 'L' ? 'badge-l' : 'badge-p' ?>"><?= $s['jenis_kelamin'] === 'L' ? 'L' : 'P' ?></span></td>
                <td class="jurusan-cell"><?= htmlspecialchars($s['jurusan'] ?? '-') ?></td>
                <td class="kelas-cell"><?= htmlspecialchars($s['nama_kelas'] ?? '-') ?></td>
                <td><span class="badge-gol"><?= htmlspecialchars($s['gol_darah'] ?? '-') ?></span></td>
                <td><?= htmlspecialchars($s['nama_ibu'] ?? '-') ?></td>
                <td class="telp-cell"><?= htmlspecialchars($s['no_telp'] ?? '-') ?></td>
                <td>
                    <div class="action-group">
                        <a href="edit.php?nis=<?= urlencode($s['nis']) ?>" class="act-edit">&#9998; Edit</a>
                        <a href="delet.php?nis=<?= urlencode($s['nis']) ?>" class="act-hapus btnDelete">&#128465; Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            <?php if (!isset($listSiswa) || $listSiswa->num_rows == 0): ?>
            <tr><td colspan="11" style="text-align:center;padding:30px;color:#b8a9d9;">Data tidak ditemukan</td></tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- MODAL KONFIRMASI HAPUS -->
<div class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Konfirmasi</h4>
            </div>
            <div class="modal-body">
                Anda yakin ingin menghapus data ini?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary btnYa">Ya</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
            </div>
        </div>
    </div>
</div>

<script>
function clearField(id) {
    document.getElementById(id).value = '';
    document.getElementById('formCari').submit();
}

$(function() {
    <?php if (!empty($success)): ?>
    toastr.success('<?= addslashes(htmlspecialchars($success)) ?>', 'Berhasil');
    <?php endif; ?>
    <?php if (!empty($error)): ?>
    toastr.error('<?= addslashes(htmlspecialchars($error)) ?>', 'Error');
    <?php endif; ?>

    $(".btnDelete").on("click", function(e) {
        e.preventDefault();
        var nama = $(this).closest('tr').find('td').eq(3).text().trim();
        var tr   = $(this).closest('tr');
        var href = $(this).attr('href');

        $(".modal-body").html('Anda yakin ingin menghapus data <b>' + nama + '</b> ?');
        $(".modal").modal('show');

        $(".btnYa").off();
        $(".btnYa").on("click", function() {
            $.ajax({
                url    : href,
                type   : 'POST',
                success: function(result) {
                    if (result == 1) {
                        $(".modal").modal('hide');
                        tr.fadeOut();
                        toastr.success('Data berhasil dihapus', 'Informasi');
                    } else {
                        $(".modal").modal('hide');
                        toastr.error('Gagal menghapus data', 'Error');
                    }
                }
            });
        });
    });
});
</script>

</body>
</html>
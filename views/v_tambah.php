<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $form == 'edit' ? 'Edit' : 'Tambah' ?> Data Siswa</title>
    <link rel="stylesheet" href="media/css/tambah.css">
    <style>
        input[readonly] {
            background-color: #f0f0f0 !important;
            color: #888 !important;
            cursor: not-allowed !important;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="navbar-brand">SiData Siswa</a>
    <div class="navbar-user">
        <span>Halo, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'admin') ?></strong></span>
        <a href="logout.php" class="btn-logout">Logout</a>
    </div>
</nav>

<div class="card-container">

    <div class="card-header">
        <h2><?= $form == 'edit' ? 'Edit' : 'Tambah' ?> Data Siswa</h2>
        <p><?= $form == 'edit' ? 'Perbarui informasi siswa di bawah ini. NIS dan Nama tidak dapat diubah.' : 'Isi formulir untuk menambahkan data siswa baru.' ?></p>
    </div>

    <?php if (!empty($success)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form class="form-horizontal" action="<?= $url ?>" method="POST" enctype="multipart/form-data">

        <!-- Baris 1: NIS + Nama Lengkap -->
        <div class="form-row">
            <div class="form-group">
                <label for="nis">NIS <?= $form == 'edit' ? '<small style="color:#aaa;">(tidak dapat diubah)</small>' : '' ?></label>
                <input type="text" name="nis" id="nis" class="form-control"
                       placeholder="Contoh: 17811720"
                       value="<?= htmlspecialchars($result->nis ?? '') ?>"
                       <?= $form == 'edit' ? 'readonly' : '' ?>>
            </div>
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap <?= $form == 'edit' ? '<small style="color:#aaa;">(tidak dapat diubah)</small>' : '' ?></label>
                <input type="text" name="nama_lengkap" id="nama_lengkap" class="form-control"
                       placeholder="Nama siswa"
                       value="<?= htmlspecialchars($result->nama_lengkap ?? '') ?>"
                       <?= $form == 'edit' ? 'readonly' : 'required' ?>>
            </div>
        </div>

        <!-- Baris 2: Jenis Kelamin + Golongan Darah -->
        <div class="form-row">
            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin <?= $form == 'edit' ? '<small style="color:#aaa;">(tidak dapat diubah)</small>' : '' ?></label>
                <?php if ($form == 'edit'): ?>
                    <input type="text" class="form-control"
                           value="<?= ($result->jenis_kelamin ?? '') == 'L' ? 'Laki-laki' : 'Perempuan' ?>"
                           readonly>
                    <input type="hidden" name="jenis_kelamin" value="<?= htmlspecialchars($result->jenis_kelamin ?? '') ?>">
                <?php else: ?>
                    <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" required>
                        <option value="">-- Pilih --</option>
                        <option value="L" <?= ($result->jenis_kelamin ?? '') == 'L' ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="P" <?= ($result->jenis_kelamin ?? '') == 'P' ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="gol_darah">Golongan Darah <?= $form == 'edit' ? '<small style="color:#aaa;">(tidak dapat diubah)</small>' : '' ?></label>
                <?php if ($form == 'edit'): ?>
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($result->gol_darah ?? '-') ?>"
                           readonly>
                    <input type="hidden" name="gol_darah" value="<?= htmlspecialchars($result->gol_darah ?? '') ?>">
                <?php else: ?>
                    <select name="gol_darah" id="gol_darah" class="form-control">
                        <option value="">-- Pilih --</option>
                        <option value="A"  <?= ($result->gol_darah ?? '') == 'A'  ? 'selected' : '' ?>>A</option>
                        <option value="B"  <?= ($result->gol_darah ?? '') == 'B'  ? 'selected' : '' ?>>B</option>
                        <option value="AB" <?= ($result->gol_darah ?? '') == 'AB' ? 'selected' : '' ?>>AB</option>
                        <option value="O"  <?= ($result->gol_darah ?? '') == 'O'  ? 'selected' : '' ?>>O</option>
                    </select>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kelas -->
        <div class="form-group">
            <label for="id_kelas">Kelas</label>
            <select name="id_kelas" id="id_kelas" class="form-control" required>
                <option value="">[ Pilih Kelas ]</option>
                <?php
                if (isset($listKelas)) {
                    $listKelas->data_seek(0);
                    while ($k = $listKelas->fetch_array()):
                ?>
                <option value="<?= $k['id_kelas'] ?>"
                    <?= ($result->id_kelas ?? '') == $k['id_kelas'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($k['nama_kelas']) ?> - <?= htmlspecialchars($k['jurusan']) ?>
                </option>
                <?php
                    endwhile;
                }
                ?>
            </select>
        </div>

        <!-- No. Telepon -->
        <div class="form-group">
            <label for="no_telp">No. Telepon</label>
            <input type="text" name="no_telp" id="no_telp" class="form-control"
                   placeholder="Contoh: 08111111111"
                   value="<?= htmlspecialchars($result->no_telp ?? '') ?>">
        </div>

        <!-- Alamat -->
        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control"
                      placeholder="Alamat lengkap siswa..."><?= htmlspecialchars($result->alamat ?? '') ?></textarea>
        </div>

        <!-- Nama Ibu Kandung -->
        <div class="form-group">
            <label for="nama_ibu">Nama Ibu Kandung</label>
            <input type="text" name="nama_ibu" id="nama_ibu" class="form-control"
                   placeholder="Nama ibu kandung"
                   value="<?= htmlspecialchars($result->nama_ibu ?? '') ?>">
        </div>

        <!-- FOTO -->
        <div class="form-group">
            <label>Foto</label>
            <?php if ($form == "edit" && !empty($result->file)): ?>
                <br>
                <img src="media/images/<?= htmlspecialchars($result->file) ?>"
                     width="80px" alt="Foto Siswa" class="foto-preview"
                     style="margin-bottom:8px;border-radius:6px;" />
                <input type="hidden" name="foto" value="<?= htmlspecialchars($result->file) ?>" />
            <?php endif; ?>
            <input type="file" name="foto" class="form-control" accept="image/*" />
        </div>

        <!-- Tombol Aksi -->
        <div class="form-actions">
            <?php if ($form == "add"): ?>
                <button type="submit" class="btn btn-primary">&#128190; Simpan</button>
            <?php else: ?>
                <button type="submit" class="btn btn-warning">&#128190; Update</button>
            <?php endif; ?>
            <a href="index.php" class="btn btn-secondary">&#8592; Kembali</a>
        </div>

    </form>

</div>

</body>
</html>
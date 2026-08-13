<?php
$currentPage = 'form';
include __DIR__ . '/../layout/header.php';


// Debug: Cek apakah $pegawai ada
// var_dump($pegawai); // Uncomment untuk debugging


$isEdit = isset($pegawai) && !empty($pegawai->getId());
$title = $isEdit ? 'Edit Data Pegawai' : 'Tambah Data Pegawai';
$submitLabel = $isEdit ? 'Update Data' : 'Simpan Data';


// Jika $errors tidak didefinisikan, buat array kosong
if (!isset($errors)) {
    $errors = [];
}


// Jika $pegawai tidak ada, buat objek kosong
if (!isset($pegawai)) {
    $pegawai = new Pegawai();
}
?>


<h2><?= $title ?></h2>


<?php if ($flash = Session::getFlash('error')): ?>
    <div class="flash-message flash-error">
        <?= htmlspecialchars($flash) ?>
    </div>
<?php endif; ?>


<?php if (!empty($errors)): ?>
    <div class="flash-message flash-error">
        <strong>⚠️ Terdapat kesalahan:</strong>
        <ul style="margin:5px 0 0 20px;">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>


<form method="POST" action="index.php?action=save" style="max-width:800px;margin:20px 0;">

    <?php if ($isEdit): ?>
        <input
            type="hidden"
            name="id"
            value="<?= htmlspecialchars($pegawai->getId()) ?>"
        >
    <?php endif; ?>


    <div class="form-row">

        <div class="form-group">
            <label for="nama">
                Nama Lengkap <span class="required">*</span>
            </label>

            <input
                type="text"
                id="nama"
                name="nama"
                value="<?= htmlspecialchars($pegawai->getNama() ?? '') ?>"
                placeholder="Masukkan nama lengkap"
                class="<?= isset($errors['nama']) ? 'error' : '' ?>"
                required
            >

            <?php if (isset($errors['nama'])): ?>
                <div class="error-text">
                    <?= htmlspecialchars($errors['nama']) ?>
                </div>
            <?php endif; ?>
        </div>


        <div class="form-group">
            <label for="nip">
                NIP <span class="required">*</span>
            </label>

            <input
                type="text"
                id="nip"
                name="nip"
                value="<?= htmlspecialchars($pegawai->getNip() ?? '') ?>"
                placeholder="Masukkan NIP (min 10 digit)"
                class="<?= isset($errors['nip']) ? 'error' : '' ?>"
                required
            >

            <?php if (isset($errors['nip'])): ?>
                <div class="error-text">
                    <?= htmlspecialchars($errors['nip']) ?>
                </div>
            <?php endif; ?>
        </div>

    </div>


    <div class="form-row">

        <div class="form-group">
            <label for="jabatan">
                Jabatan <span class="required">*</span>
            </label>

            <input
                type="text"
                id="jabatan"
                name="jabatan"
                value="<?= htmlspecialchars($pegawai->getJabatan() ?? '') ?>"
                placeholder="Contoh: Manager, Staff, Supervisor"
                class="<?= isset($errors['jabatan']) ? 'error' : '' ?>"
                required
            >

            <?php if (isset($errors['jabatan'])): ?>
                <div class="error-text">
                    <?= htmlspecialchars($errors['jabatan']) ?>
                </div>
            <?php endif; ?>
        </div>


        <div class="form-group">
            <label for="departemen">
                Departemen <span class="required">*</span>
            </label>

            <input
                type="text"
                id="departemen"
                name="departemen"
                value="<?= htmlspecialchars($pegawai->getDepartemen() ?? '') ?>"
                placeholder="Contoh: IT, HRD, Finance"
                class="<?= isset($errors['departemen']) ? 'error' : '' ?>"
                required
            >

            <?php if (isset($errors['departemen'])): ?>
                <div class="error-text">
                    <?= htmlspecialchars($errors['departemen']) ?>
                </div>
            <?php endif; ?>
        </div>

    </div>


    <div class="form-row">

        <div class="form-group">
            <label for="email">
                Email <span class="required">*</span>
            </label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($pegawai->getEmail() ?? '') ?>"
                placeholder="contoh@email.com"
                class="<?= isset($errors['email']) ? 'error' : '' ?>"
                required
            >

            <?php if (isset($errors['email'])): ?>
                <div class="error-text">
                    <?= htmlspecialchars($errors['email']) ?>
                </div>
            <?php endif; ?>
        </div>


        <div class="form-group">
            <label for="telepon">
                Telepon <span class="required">*</span>
            </label>

            <input
                type="text"
                id="telepon"
                name="telepon"
                value="<?= htmlspecialchars($pegawai->getTelepon() ?? '') ?>"
                placeholder="Contoh: 081234567890"
                class="<?= isset($errors['telepon']) ? 'error' : '' ?>"
                required
            >

            <?php if (isset($errors['telepon'])): ?>
                <div class="error-text">
                    <?= htmlspecialchars($errors['telepon']) ?>
                </div>
            <?php endif; ?>
        </div>

    </div>


    <div class="form-group">

        <label for="tanggal_masuk">
            Tanggal Masuk <span class="required">*</span>
        </label>

        <input
            type="date"
            id="tanggal_masuk"
            name="tanggal_masuk"
            value="<?= htmlspecialchars($pegawai->getTanggalMasuk() ?? date('Y-m-d')) ?>"
            class="<?= isset($errors['tanggal_masuk']) ? 'error' : '' ?>"
            required
        >

        <?php if (isset($errors['tanggal_masuk'])): ?>
            <div class="error-text">
                <?= htmlspecialchars($errors['tanggal_masuk']) ?>
            </div>
        <?php endif; ?>

    </div>


    <div style="display:flex;gap:10px;margin-top:30px;padding-top:20px;border-top:1px solid #e9ecef;">

        <button
            type="submit"
            class="btn btn-primary"
            style="padding:12px 30px;font-size:16px;"
        >
            💾 <?= $submitLabel ?>
        </button>

        <a
            href="index.php?action=list"
            class="btn btn-danger"
            style="padding:12px 30px;font-size:16px;"
        >
            ❌ Batal
        </a>

    </div>

</form>


<!-- Informasi tambahan -->
<div style="background:#f8f9fa;padding:15px;border-radius:6px;margin-top:20px;">

    <p style="font-size:13px;color:#666;margin:0;">

        <strong>📝 Catatan:</strong>

        Field dengan tanda
        <span class="required">*</span>
        wajib diisi.

        Pastikan NIP unik dan tidak digunakan oleh pegawai lain.

    </p>

</div>


<?php include __DIR__ . '/../layout/footer.php'; ?>

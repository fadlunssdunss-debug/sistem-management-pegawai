<?php
$currentPage = 'list';
include __DIR__ . '/../layout/header.php';

if (!$pegawai) {
    echo '<div class="flash-message flash-error">Data pegawai tidak ditemukan.</div>';
    echo '<a href="index.php?action=list" class="btn btn-primary">Kembali</a>';
    include __DIR__ . '/../layout/footer.php';
    exit;
}
?>

<h2>📄 Detail Pegawai</h2>

<div style="background:#f8f9fa;padding:30px;border-radius:6px;margin:20px 0;">
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div>
            <p style="color:#666;font-size:12px;margin-bottom:3px;">Nama Lengkap</p>
            <p style="font-size:18px;font-weight:bold;color:#1a3c5e;"><?= htmlspecialchars($pegawai->getNama()) ?></p>
        </div>
        <div>
            <p style="color:#666;font-size:12px;margin-bottom:3px;">NIP</p>
            <p style="font-size:16px;font-weight:600;"><?= htmlspecialchars($pegawai->getNip()) ?></p>
        </div>
        <div>
            <p style="color:#666;font-size:12px;margin-bottom:3px;">Jabatan</p>
            <p><span style="background:#e9ecef;padding:5px 15px;border-radius:12px;"><?= htmlspecialchars($pegawai->getJabatan()) ?></span></p>
        </div>
        <div>
            <p style="color:#666;font-size:12px;margin-bottom:3px;">Departemen</p>
            <p><span style="background:#d4edda;padding:5px 15px;border-radius:12px;"><?= htmlspecialchars($pegawai->getDepartemen()) ?></span></p>
        </div>
        <div>
            <p style="color:#666;font-size:12px;margin-bottom:3px;">Email</p>
            <p><?= htmlspecialchars($pegawai->getEmail()) ?></p>
        </div>
        <div>
            <p style="color:#666;font-size:12px;margin-bottom:3px;">Telepon</p>
            <p><?= htmlspecialchars($pegawai->getTelepon()) ?></p>
        </div>
        <div>
            <p style="color:#666;font-size:12px;margin-bottom:3px;">Tanggal Masuk</p>
            <p><?= date('d F Y', strtotime($pegawai->getTanggalMasuk())) ?></p>
        </div>
        <div>
            <p style="color:#666;font-size:12px;margin-bottom:3px;">ID Pegawai</p>
            <p style="font-size:12px;color:#666;"><?= $pegawai->getId() ?></p>
        </div>
    </div>
</div>

<div class="flex" style="gap:10px;">
    <a href="index.php?action=form&id=<?= $pegawai->getId() ?>" class="btn btn-warning">✏️ Edit Data</a>
    <a href="index.php?action=list" class="btn btn-primary">📋 Kembali ke Daftar</a>
</div>

<?php include __DIR__ . '/../layout/footer.php'; ?>

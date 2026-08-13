<?php
$currentPage = 'list';
include __DIR__ . '/../layout/header.php';


// Pagination settings
$perPage = 10;
$total = count($pegawaiList);
$totalPages = ceil($total / $perPage);

$currentPageNum = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

if ($currentPageNum < 1) {
    $currentPageNum = 1;
}

if ($currentPageNum > $totalPages && $totalPages > 0) {
    $currentPageNum = $totalPages;
}


$start = ($currentPageNum - 1) * $perPage;
$displayList = array_slice($pegawaiList, $start, $perPage);


// Build query string for pagination
$queryParams = [];

if (!empty($search)) {
    $queryParams['search'] = $search;
}

if (!empty($filterDepartemen)) {
    $queryParams['departemen'] = $filterDepartemen;
}

if (!empty($filterJabatan)) {
    $queryParams['jabatan'] = $filterJabatan;
}

if (!empty($sort)) {
    $queryParams['sort'] = $sort;
}

$queryString = http_build_query($queryParams);
?>


<!-- Flash Messages -->

<?php if ($flash = Session::getFlash('success')): ?>
    <div class="flash-message flash-success">
        ✅ <?= htmlspecialchars($flash) ?>
    </div>
<?php endif; ?>


<?php if ($flash = Session::getFlash('error')): ?>
    <div class="flash-message flash-error">
        ❌ <?= htmlspecialchars($flash) ?>
    </div>
<?php endif; ?>


<?php if ($flash = Session::getFlash('info')): ?>
    <div class="flash-message flash-info">
        ℹ️ <?= htmlspecialchars($flash) ?>
    </div>
<?php endif; ?>


<!-- Filter Section -->

<div class="filter-section">

    <!-- Search Form -->

    <form
        method="GET"
        action="index.php"
        style="flex:2;display:flex;gap:10px;flex-wrap:wrap;"
    >

        <input
            type="hidden"
            name="action"
            value="list"
        >


        <div style="flex:1;min-width:200px;">

            <label
                style="display:block;font-size:12px;color:#666;margin-bottom:3px;"
            >
                🔍 Cari Pegawai
            </label>

            <input
                type="text"
                name="search"
                placeholder="Nama, NIP, Jabatan, atau Departemen..."
                value="<?= htmlspecialchars($search) ?>"
                style="width:100%;padding:8px 12px;border:1px solid #ced4da;border-radius:4px;"
            >

        </div>


        <div style="min-width:150px;">

            <label
                style="display:block;font-size:12px;color:#666;margin-bottom:3px;"
            >
                📊 Departemen
            </label>

            <select
                name="departemen"
                style="width:100%;padding:8px 12px;border:1px solid #ced4da;border-radius:4px;"
            >

                <option value="">
                    Semua Departemen
                </option>

                <?php foreach ($departemenList as $dep): ?>

                    <option
                        value="<?= htmlspecialchars($dep) ?>"
                        <?= ($filterDepartemen === $dep) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($dep) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <div style="min-width:150px;">

            <label
                style="display:block;font-size:12px;color:#666;margin-bottom:3px;"
            >
                📊 Jabatan
            </label>

            <select
                name="jabatan"
                style="width:100%;padding:8px 12px;border:1px solid #ced4da;border-radius:4px;"
            >

                <option value="">
                    Semua Jabatan
                </option>

                <?php foreach ($jabatanList as $jab): ?>

                    <option
                        value="<?= htmlspecialchars($jab) ?>"
                        <?= ($filterJabatan === $jab) ? 'selected' : '' ?>
                    >
                        <?= htmlspecialchars($jab) ?>
                    </option>

                <?php endforeach; ?>

            </select>

        </div>


        <div style="min-width:150px;">

            <label
                style="display:block;font-size:12px;color:#666;margin-bottom:3px;"
            >
                🔄 Urutkan
            </label>

            <select
                name="sort"
                style="width:100%;padding:8px 12px;border:1px solid #ced4da;border-radius:4px;"
            >

                <option
                    value="nama_asc"
                    <?= ($sort === 'nama_asc') ? 'selected' : '' ?>
                >
                    Nama A-Z
                </option>

                <option
                    value="nama_desc"
                    <?= ($sort === 'nama_desc') ? 'selected' : '' ?>
                >
                    Nama Z-A
                </option>

                <option
                    value="tanggal_masuk_asc"
                    <?= ($sort === 'tanggal_masuk_asc') ? 'selected' : '' ?>
                >
                    Masuk Lama
                </option>

                <option
                    value="tanggal_masuk_desc"
                    <?= ($sort === 'tanggal_masuk_desc') ? 'selected' : '' ?>
                >
                    Masuk Baru
                </option>

                <option
                    value="departemen_asc"
                    <?= ($sort === 'departemen_asc') ? 'selected' : '' ?>
                >
                    Departemen A-Z
                </option>

                <option
                    value="departemen_desc"
                    <?= ($sort === 'departemen_desc') ? 'selected' : '' ?>
                >
                    Departemen Z-A
                </option>

                <option
                    value="jabatan_asc"
                    <?= ($sort === 'jabatan_asc') ? 'selected' : '' ?>
                >
                    Jabatan A-Z
                </option>

                <option
                    value="jabatan_desc"
                    <?= ($sort === 'jabatan_desc') ? 'selected' : '' ?>
                >
                    Jabatan Z-A
                </option>

            </select>

        </div>


        <div style="display:flex;align-items:flex-end;gap:5px;">

            <button
                type="submit"
                class="btn btn-primary"
                style="padding:8px 20px;"
            >
                Filter
            </button>

            <a
                href="index.php?action=list"
                class="btn btn-danger"
                style="padding:8px 20px;"
            >
                Reset
            </a>

        </div>

    </form>

</div>


<div class="flex-between">

    <span>
        Total Pegawai:
        <strong><?= $total ?></strong>
    </span>

    <div class="flex">

        <span
            class="text-muted"
            style="font-size:12px;"
        >

            <?php if ($total > 0): ?>

                Menampilkan
                <?= $start + 1 ?>
                -
                <?= min($total, $start + $perPage) ?>
                dari
                <?= $total ?>

            <?php else: ?>

                Tidak ada data

            <?php endif; ?>

        </span>

    </div>

</div>


<div class="table-container">

    <table>

        <thead>

            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Jabatan</th>
                <th>Departemen</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Tanggal Masuk</th>
                <th>Aksi</th>
            </tr>

        </thead>


        <tbody>

            <?php if (empty($displayList)): ?>

                <tr>

                    <td
                        colspan="9"
                        class="text-center text-muted"
                        style="padding:40px;"
                    >

                        <div style="font-size:16px;">
                            📭 Tidak ada data pegawai
                        </div>

                        <div
                            style="font-size:12px;margin-top:5px;"
                        >
                            Gunakan tombol "Seed Data"
                            untuk menambahkan data contoh
                        </div>

                    </td>

                </tr>

            <?php else: ?>

                <?php $no = $start + 1; ?>

                <?php foreach ($displayList as $pegawai): ?>

                    <tr>

                        <td>
                            <?= $no++ ?>
                        </td>


                        <td>
                            <strong>
                                <?= htmlspecialchars($pegawai->getNama()) ?>
                            </strong>
                        </td>


                        <td>
                            <?= htmlspecialchars($pegawai->getNip()) ?>
                        </td>


                        <td>

                            <span
                                style="background:#e9ecef;padding:3px 10px;border-radius:12px;font-size:12px;display:inline-block;"
                            >
                                <?= htmlspecialchars($pegawai->getJabatan()) ?>
                            </span>

                        </td>


                        <td>

                            <span
                                style="background:#d4edda;padding:3px 10px;border-radius:12px;font-size:12px;display:inline-block;"
                            >
                                <?= htmlspecialchars($pegawai->getDepartemen()) ?>
                            </span>

                        </td>


                        <td>
                            <?= htmlspecialchars($pegawai->getEmail()) ?>
                        </td>


                        <td>
                            <?= htmlspecialchars($pegawai->getTelepon()) ?>
                        </td>


                        <td>
                            <?= date(
                                'd/m/Y',
                                strtotime($pegawai->getTanggalMasuk())
                            ) ?>
                        </td>


                        <td>

                            <div
                                style="display:flex;gap:5px;flex-wrap:wrap;"
                            >

                                <a
                                    href="index.php?action=detail&id=<?= $pegawai->getId() ?>"
                                    class="btn btn-info btn-sm"
                                >
                                    Detail
                                </a>


                                <a
                                    href="index.php?action=form&id=<?= $pegawai->getId() ?>"
                                    class="btn btn-warning btn-sm"
                                >
                                    Edit
                                </a>


                                <a
                                    href="index.php?action=delete&id=<?= $pegawai->getId() ?>"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin hapus data ini?')"
                                >
                                    Hapus
                                </a>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php endif; ?>

        </tbody>

    </table>

</div>


<!-- Pagination -->

<?php if ($totalPages > 1): ?>

    <div class="pagination">

        <?php if ($currentPageNum > 1): ?>

            <a
                href="?action=list&page=<?= $currentPageNum - 1 ?>&<?= $queryString ?>"
            >
                «
            </a>

        <?php else: ?>

            <span class="disabled">
                «
            </span>

        <?php endif; ?>


        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

            <?php if ($i == $currentPageNum): ?>

                <span class="active">
                    <?= $i ?>
                </span>

            <?php else: ?>

                <a
                    href="?action=list&page=<?= $i ?>&<?= $queryString ?>"
                >
                    <?= $i ?>
                </a>

            <?php endif; ?>

        <?php endfor; ?>


        <?php if ($currentPageNum < $totalPages): ?>

            <a
                href="?action=list&page=<?= $currentPageNum + 1 ?>&<?= $queryString ?>"
            >
                »
            </a>

        <?php else: ?>

            <span class="disabled">
                »
            </span>

        <?php endif; ?>

    </div>

<?php endif; ?>


<?php include __DIR__ . '/../layout/footer.php'; ?>

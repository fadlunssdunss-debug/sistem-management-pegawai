<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Memanggil file yang dibutuhkan
require_once 'logic/Session.php';
require_once 'logic/Pegawai.php';
require_once 'logic/PegawaiManager.php';
require_once 'logic/Validator.php';

// Memulai session
Session::start();

// Membuat object PegawaiManager
$manager = new PegawaiManager();

// Mengambil action dari URL
$action = $_GET['action'] ?? 'list';


switch ($action) {

    // =====================================================
    // LIST / DAFTAR PEGAWAI
    // =====================================================
    case 'list':

        $search = isset($_GET['search'])
            ? trim($_GET['search'])
            : '';

        $filterDepartemen = isset($_GET['departemen'])
            ? trim($_GET['departemen'])
            : '';

        $filterJabatan = isset($_GET['jabatan'])
            ? trim($_GET['jabatan'])
            : '';

        $sort = isset($_GET['sort'])
            ? trim($_GET['sort'])
            : 'nama_asc';

        // Mengambil data pegawai berdasarkan filter
        $pegawaiList = $manager->applyFilters(
            $search,
            $filterDepartemen,
            $filterJabatan
        );

        // Sorting data
        if (!empty($sort) && strpos($sort, '_') !== false) {

            // PERBAIKAN: sebelumnya menggunakan explode('_', $sort, 2)
            // yang memotong dari underscore PERTAMA. Untuk field
            // 'tanggal_masuk_asc' hasilnya field='tanggal', order='masuk_asc'
            // (salah!). Sekarang dipotong dari underscore TERAKHIR,
            // sehingga field='tanggal_masuk', order='asc' (benar).
            $lastUnderscore = strrpos($sort, '_');

            $field = substr($sort, 0, $lastUnderscore);
            $order = substr($sort, $lastUnderscore + 1);

            $pegawaiList = $manager->sortData(
                $pegawaiList,
                $field,
                $order
            );
        }

        // Mengambil data departemen dan jabatan
        $departemenList = $manager->getUniqueDepartemen();
        $jabatanList = $manager->getUniqueJabatan();

        // Menampilkan halaman list
        include 'views/pegawai/list.php';

        break;


    // =====================================================
    // FORM TAMBAH / EDIT
    // =====================================================
    case 'form':

        $id = $_GET['id'] ?? '';

        $pegawai = null;
        $errors = [];

        // Jika ada ID berarti sedang edit
        if (!empty($id)) {

            $pegawai = $manager->getById($id);

            if (!$pegawai) {

                Session::setFlash(
                    'error',
                    'Data pegawai tidak ditemukan.'
                );

                header('Location: index.php?action=list');
                exit;
            }
        }

        include 'views/pegawai/form.php';

        break;


    // =====================================================
    // SIMPAN DATA
    // =====================================================
    case 'save':

        // Mengambil ID jika sedang edit
        $id = $_POST['id'] ?? '';

        // Mengambil data dari form
        $data = [
            'nama' => trim($_POST['nama'] ?? ''),
            'nip' => trim($_POST['nip'] ?? ''),
            'jabatan' => trim($_POST['jabatan'] ?? ''),
            'departemen' => trim($_POST['departemen'] ?? ''),
            'email' => trim($_POST['email'] ?? ''),
            'telepon' => trim($_POST['telepon'] ?? ''),
            'tanggal_masuk' => trim($_POST['tanggal_masuk'] ?? '')
        ];

        // Membuat validator
        $validator = new ValidatorClass();

        // Aturan validasi
        $rules = [
            'nama' => 'required|min:3|max:100',
            'nip' => 'required|min:10|max:20',
            'jabatan' => 'required|min:3|max:50',
            'departemen' => 'required|min:3|max:50',
            'email' => 'required|email',
            'telepon' => 'required|min:10|max:15',
            'tanggal_masuk' => 'required|date'
        ];

        // Menjalankan validasi
        if (!$validator->validate($data, $rules)) {

            $errors = $validator->getErrors();

            // PERBAIKAN: sebelumnya "new Pegawai($data)" tanpa menyertakan
            // 'id', sehingga saat mode EDIT gagal validasi, object Pegawai
            // yang ditampilkan kembali ke form mendapat id BARU (uniqid())
            // bukan id asli. Akibatnya jika user submit ulang, sistem
            // mencoba update ke id yang salah/tidak ada -> selalu gagal.
            // Sekarang id asli (dari $_POST, bisa kosong jika mode tambah)
            // ikut disertakan.
            $pegawai = new Pegawai(array_merge($data, ['id' => $id]));

            // Menampilkan kembali form
            include 'views/pegawai/form.php';

            break;
        }


        // =================================================
        // UPDATE DATA
        // =================================================
        if (!empty($id)) {

            if ($manager->update($id, $data)) {

                Session::setFlash(
                    'success',
                    'Data pegawai berhasil diupdate.'
                );

            } else {

                Session::setFlash(
                    'error',
                    'Gagal mengupdate data pegawai. NIP mungkin sudah digunakan.'
                );
            }

        }


        // =================================================
        // TAMBAH DATA BARU
        // =================================================
        else {

            if ($manager->add($data)) {

                Session::setFlash(
                    'success',
                    'Data pegawai berhasil ditambahkan.'
                );

            } else {

                Session::setFlash(
                    'error',
                    'Gagal menambahkan data pegawai. NIP sudah terdaftar.'
                );
            }
        }

        header('Location: index.php?action=list');
        exit;


    // =====================================================
    // DELETE / HAPUS
    // =====================================================
    case 'delete':

        $id = $_GET['id'] ?? '';

        if (!empty($id)) {

            if ($manager->delete($id)) {

                Session::setFlash(
                    'success',
                    'Data pegawai berhasil dihapus.'
                );

            } else {

                Session::setFlash(
                    'error',
                    'Gagal menghapus data pegawai.'
                );
            }
        }

        header('Location: index.php?action=list');
        exit;


    // =====================================================
    // DETAIL PEGAWAI
    // =====================================================
    case 'detail':

        $id = $_GET['id'] ?? '';

        $pegawai = null;

        if (!empty($id)) {

            // Mengambil pegawai berdasarkan ID
            $pegawai = $manager->getById($id);
        }

        include 'views/pegawai/detail.php';

        break;


    // =====================================================
    // SEED DATA
    // =====================================================
    case 'seed':

        if ($manager->seedData()) {

            Session::setFlash(
                'success',
                'Data contoh berhasil ditambahkan! (' .
                $manager->count() .
                ' data pegawai)'
            );

        } else {

            Session::setFlash(
                'error',
                'Gagal menambahkan data contoh.'
            );
        }

        header('Location: index.php?action=list');
        exit;


    // =====================================================
    // CLEAR DATA
    // =====================================================
    case 'clear':

        if ($manager->clearData()) {

            Session::setFlash(
                'info',
                'Semua data pegawai berhasil dihapus.'
            );

        } else {

            Session::setFlash(
                'error',
                'Gagal menghapus data.'
            );
        }

        header('Location: index.php?action=list');
        exit;


    // =====================================================
    // CLEAR SESSION
    // =====================================================
    case 'clear_session':

        $manager->clearAllData();

        Session::setFlash(
            'info',
            'Semua session dan data pegawai berhasil dihapus.'
        );

        header('Location: index.php?action=list');
        exit;


    // =====================================================
    // DEFAULT
    // =====================================================
    default:

        header('Location: index.php?action=list');
        exit;
}

?>

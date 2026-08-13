<?php

require_once 'Session.php';

// PERBAIKAN: sebelumnya file ini tidak me-require Pegawai.php sama sekali.
// Class ini kebetulan tetap berjalan karena index.php selalu me-require
// Pegawai.php SEBELUM PegawaiManager.php, tapi itu rapuh -- kalau class
// ini dipakai dari file lain dengan urutan berbeda, akan error
// "Class Pegawai not found". Sekarang di-require langsung di sini.
require_once 'Pegawai.php';

class PegawaiManager
{
    private $sessionKey = 'pegawai_data';
    private $pegawaiList = [];

    public function __construct()
    {
        // Start session jika belum dimulai
        Session::start();
        $this->loadData();
    }

    private function loadData()
    {
        $this->pegawaiList = [];

        // Ambil data dari session
        $data = Session::get($this->sessionKey);

        if ($data && is_array($data)) {
            foreach ($data as $item) {
                $this->pegawaiList[] = new Pegawai($item);
            }
        }
    }

    private function saveData()
    {
        $data = array_map(function ($pegawai) {
            return $pegawai->toArray();
        }, $this->pegawaiList);

        // Simpan ke session
        Session::set($this->sessionKey, $data);
    }

    public function getAll()
    {
        return $this->pegawaiList;
    }

    public function getById($id)
    {
        foreach ($this->pegawaiList as $pegawai) {
            if ($pegawai->getId() === $id) {
                return $pegawai;
            }
        }

        return null;
    }

    public function add($data)
    {
        // Cek duplikat NIP
        foreach ($this->pegawaiList as $existing) {
            if ($existing->getNip() === $data['nip']) {
                return false;
            }
        }

        $pegawai = new Pegawai($data);
        $this->pegawaiList[] = $pegawai;

        $this->saveData();

        return $pegawai;
    }

    public function update($id, $data)
    {
        foreach ($this->pegawaiList as $index => $pegawai) {

            if ($pegawai->getId() === $id) {

                // Cek duplikat NIP kecuali untuk dirinya sendiri
                foreach ($this->pegawaiList as $other) {
                    if (
                        $other->getId() !== $id &&
                        $other->getNip() === $data['nip']
                    ) {
                        return false;
                    }
                }

                $this->pegawaiList[$index]->setNama($data['nama']);
                $this->pegawaiList[$index]->setNip($data['nip']);
                $this->pegawaiList[$index]->setJabatan($data['jabatan']);
                $this->pegawaiList[$index]->setDepartemen($data['departemen']);
                $this->pegawaiList[$index]->setEmail($data['email']);
                $this->pegawaiList[$index]->setTelepon($data['telepon']);
                $this->pegawaiList[$index]->setTanggalMasuk(
                    $data['tanggal_masuk']
                );

                $this->saveData();

                return true;
            }
        }

        return false;
    }

    public function delete($id)
    {
        foreach ($this->pegawaiList as $index => $pegawai) {

            if ($pegawai->getId() === $id) {

                array_splice($this->pegawaiList, $index, 1);

                $this->saveData();

                return true;
            }
        }

        return false;
    }

    public function search($keyword)
    {
        if (empty($keyword)) {
            return $this->pegawaiList;
        }

        $keyword = strtolower(trim($keyword));
        $result = [];

        foreach ($this->pegawaiList as $pegawai) {

            $nama = strtolower($pegawai->getNama());
            $nip = strtolower($pegawai->getNip());
            $jabatan = strtolower($pegawai->getJabatan());
            $departemen = strtolower($pegawai->getDepartemen());

            if (
                strpos($nama, $keyword) !== false ||
                strpos($nip, $keyword) !== false ||
                strpos($jabatan, $keyword) !== false ||
                strpos($departemen, $keyword) !== false
            ) {
                $result[] = $pegawai;
            }
        }

        return $result;
    }

    public function filterByDepartemen($departemen)
    {
        if (empty($departemen)) {
            return $this->pegawaiList;
        }

        $result = [];

        foreach ($this->pegawaiList as $pegawai) {

            if ($pegawai->getDepartemen() === $departemen) {
                $result[] = $pegawai;
            }
        }

        return $result;
    }

    public function filterByJabatan($jabatan)
    {
        if (empty($jabatan)) {
            return $this->pegawaiList;
        }

        $result = [];

        foreach ($this->pegawaiList as $pegawai) {

            if ($pegawai->getJabatan() === $jabatan) {
                $result[] = $pegawai;
            }
        }

        return $result;
    }

    public function applyFilters(
        $search = '',
        $departemen = '',
        $jabatan = ''
    ) {
        $result = $this->pegawaiList;

        // Apply search
        if (!empty($search)) {
            $result = $this->search($search);
        }

        // Apply departemen filter
        if (!empty($departemen)) {

            $filtered = [];

            foreach ($result as $pegawai) {

                if ($pegawai->getDepartemen() === $departemen) {
                    $filtered[] = $pegawai;
                }
            }

            $result = $filtered;
        }

        // Apply jabatan filter
        if (!empty($jabatan)) {

            $filtered = [];

            foreach ($result as $pegawai) {

                if ($pegawai->getJabatan() === $jabatan) {
                    $filtered[] = $pegawai;
                }
            }

            $result = $filtered;
        }

        return $result;
    }

    public function sortData($data, $field, $order = 'asc')
    {
        if (empty($data)) {
            return $data;
        }

        usort($data, function ($a, $b) use ($field, $order) {

            // PERBAIKAN: sebelumnya "'get' . ucfirst($field)".
            // Untuk field 'tanggal_masuk', ucfirst() hanya mengubah huruf
            // pertama -> 'Tanggal_masuk' -> getter 'getTanggal_masuk',
            // padahal method yang benar-benar ada adalah 'getTanggalMasuk'
            // (camelCase, tanpa underscore). Akibatnya method_exists()
            // selalu false dan data dengan field ini tidak pernah
            // terurut. Sekarang underscore diubah dulu ke camelCase.
            $fieldCamel = str_replace(
                ' ',
                '',
                ucwords(str_replace('_', ' ', $field))
            );

            $getter = 'get' . $fieldCamel;

            if (!method_exists($a, $getter)) {
                return 0;
            }

            $valA = $a->$getter();
            $valB = $b->$getter();

            // Handle numeric comparison
            if (is_numeric($valA) && is_numeric($valB)) {

                if ($order === 'asc') {
                    return $valA - $valB;
                } else {
                    return $valB - $valA;
                }
            }

            // Handle date comparison
            if ($field === 'tanggal_masuk') {

                $timeA = strtotime($valA);
                $timeB = strtotime($valB);

                if ($order === 'asc') {
                    return $timeA - $timeB;
                } else {
                    return $timeB - $timeA;
                }
            }

            // Handle string comparison
            if ($order === 'asc') {
                return strcmp($valA, $valB);
            } else {
                return strcmp($valB, $valA);
            }
        });

        return $data;
    }

    public function getUniqueDepartemen()
    {
        $departemen = [];

        foreach ($this->pegawaiList as $pegawai) {

            $dep = $pegawai->getDepartemen();

            if (
                !empty($dep) &&
                !in_array($dep, $departemen)
            ) {
                $departemen[] = $dep;
            }
        }

        sort($departemen);

        return $departemen;
    }

    public function getUniqueJabatan()
    {
        $jabatan = [];

        foreach ($this->pegawaiList as $pegawai) {

            $jab = $pegawai->getJabatan();

            if (
                !empty($jab) &&
                !in_array($jab, $jabatan)
            ) {
                $jabatan[] = $jab;
            }
        }

        sort($jabatan);

        return $jabatan;
    }

    public function seedData()
    {
        // Hapus data lama terlebih dahulu
        $this->pegawaiList = [];

        $sampleData = [
            [
                'nama' => 'Budi Santoso',
                'nip' => '198512341234567',
                'jabatan' => 'Manager',
                'departemen' => 'IT',
                'email' => 'budi.santoso@company.com',
                'telepon' => '081234567890',
                'tanggal_masuk' => '2015-06-01'
            ],
            [
                'nama' => 'Siti Rahayu',
                'nip' => '198712341234568',
                'jabatan' => 'Supervisor',
                'departemen' => 'HRD',
                'email' => 'siti.rahayu@company.com',
                'telepon' => '081234567891',
                'tanggal_masuk' => '2016-08-15'
            ],
            [
                'nama' => 'Ahmad Hidayat',
                'nip' => '199012341234569',
                'jabatan' => 'Staff',
                'departemen' => 'IT',
                'email' => 'ahmad.hidayat@company.com',
                'telepon' => '081234567892',
                'tanggal_masuk' => '2018-01-10'
            ],
            [
                'nama' => 'Dewi Lestari',
                'nip' => '198812341234570',
                'jabatan' => 'Manager',
                'departemen' => 'Finance',
                'email' => 'dewi.lestari@company.com',
                'telepon' => '081234567893',
                'tanggal_masuk' => '2014-03-20'
            ],
            [
                'nama' => 'Rudi Hermawan',
                'nip' => '199112341234571',
                'jabatan' => 'Staff',
                'departemen' => 'Marketing',
                'email' => 'rudi.hermawan@company.com',
                'telepon' => '081234567894',
                'tanggal_masuk' => '2019-05-01'
            ],
            [
                'nama' => 'Indah Permata',
                'nip' => '198912341234572',
                'jabatan' => 'Supervisor',
                'departemen' => 'IT',
                'email' => 'indah.permata@company.com',
                'telepon' => '081234567895',
                'tanggal_masuk' => '2017-09-12'
            ],
            [
                'nama' => 'Hendra Gunawan',
                'nip' => '199212341234573',
                'jabatan' => 'Staff',
                'departemen' => 'Finance',
                'email' => 'hendra.gunawan@company.com',
                'telepon' => '081234567896',
                'tanggal_masuk' => '2020-02-28'
            ],
            [
                'nama' => 'Rina Marlina',
                'nip' => '199312341234574',
                'jabatan' => 'Staff',
                'departemen' => 'HRD',
                'email' => 'rina.marlina@company.com',
                'telepon' => '081234567897',
                'tanggal_masuk' => '2021-04-15'
            ],
            [
                'nama' => 'Agus Setiawan',
                'nip' => '198612341234575',
                'jabatan' => 'Manager',
                'departemen' => 'Marketing',
                'email' => 'agus.setiawan@company.com',
                'telepon' => '081234567898',
                'tanggal_masuk' => '2013-11-01'
            ],
            [
                'nama' => 'Nurul Hikmah',
                'nip' => '199412341234576',
                'jabatan' => 'Supervisor',
                'departemen' => 'Finance',
                'email' => 'nurul.hikmah@company.com',
                'telepon' => '081234567899',
                'tanggal_masuk' => '2019-07-22'
            ]
        ];

        foreach ($sampleData as $data) {

            $pegawai = new Pegawai($data);

            $this->pegawaiList[] = $pegawai;
        }

        $this->saveData();

        return true;
    }

    public function clearData()
    {
        $this->pegawaiList = [];

        $this->saveData();

        return true;
    }

    // Method baru: Clear semua data termasuk session
    public function clearAllData()
    {
        // Hapus data pegawai
        $this->pegawaiList = [];

        $this->saveData();

        // Hapus semua session terkait
        Session::clearPegawaiData();

        return true;
    }

    public function count()
    {
        return count($this->pegawaiList);
    }
}

?>

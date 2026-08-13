<?php

class Pegawai
{
    private $id;
    private $nama;
    private $nip;
    private $jabatan;
    private $departemen;
    private $email;
    private $telepon;
    private $tanggal_masuk;


    // =====================================================
    // CONSTRUCTOR
    // =====================================================
    public function __construct($data = [])
    {
        if (is_array($data)) {

            $this->id = $data['id'] ?? uniqid();
            $this->nama = $data['nama'] ?? '';
            $this->nip = $data['nip'] ?? '';
            $this->jabatan = $data['jabatan'] ?? '';
            $this->departemen = $data['departemen'] ?? '';
            $this->email = $data['email'] ?? '';
            $this->telepon = $data['telepon'] ?? '';
            $this->tanggal_masuk = $data['tanggal_masuk'] ?? date('Y-m-d');

        } else {

            $this->id = uniqid();
            $this->nama = '';
            $this->nip = '';
            $this->jabatan = '';
            $this->departemen = '';
            $this->email = '';
            $this->telepon = '';
            $this->tanggal_masuk = date('Y-m-d');
        }
    }


    // =====================================================
    // GETTERS
    // =====================================================

    public function getId()
    {
        return $this->id;
    }

    public function getNama()
    {
        return $this->nama;
    }

    public function getNip()
    {
        return $this->nip;
    }

    public function getJabatan()
    {
        return $this->jabatan;
    }

    public function getDepartemen()
    {
        return $this->departemen;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getTelepon()
    {
        return $this->telepon;
    }

    public function getTanggalMasuk()
    {
        return $this->tanggal_masuk;
    }


    // =====================================================
    // SETTERS
    // =====================================================

    public function setNama($nama)
    {
        $this->nama = trim($nama);
    }

    public function setNip($nip)
    {
        $this->nip = trim($nip);
    }

    public function setJabatan($jabatan)
    {
        $this->jabatan = trim($jabatan);
    }

    public function setDepartemen($departemen)
    {
        $this->departemen = trim($departemen);
    }

    public function setEmail($email)
    {
        $this->email = trim($email);
    }

    public function setTelepon($telepon)
    {
        $this->telepon = trim($telepon);
    }

    public function setTanggalMasuk($tanggal_masuk)
    {
        $this->tanggal_masuk = $tanggal_masuk;
    }


    // =====================================================
    // CONVERT OBJECT KE ARRAY
    // =====================================================

    public function toArray()
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'nip' => $this->nip,
            'jabatan' => $this->jabatan,
            'departemen' => $this->departemen,
            'email' => $this->email,
            'telepon' => $this->telepon,
            'tanggal_masuk' => $this->tanggal_masuk
        ];
    }
}

?>

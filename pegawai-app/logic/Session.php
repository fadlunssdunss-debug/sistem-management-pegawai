<?php

class Session {

    public static function start() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    public static function get($key) {
        return $_SESSION[$key] ?? null;
    }

    public static function has($key) {
        return isset($_SESSION[$key]);
    }

    public static function remove($key) {
        unset($_SESSION[$key]);
    }

    public static function setFlash($key, $message) {
        if (!isset($_SESSION['flash'])) {
            $_SESSION['flash'] = [];
        }

        $_SESSION['flash'][$key] = $message;
    }

    public static function getFlash($key) {
        if (isset($_SESSION['flash'][$key])) {
            $message = $_SESSION['flash'][$key];
            unset($_SESSION['flash'][$key]);
            return $message;
        }

        return null;
    }

    public static function getAllFlash() {
        $flashes = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $flashes;
    }

    public static function destroy() {
        session_destroy();
        $_SESSION = [];
    }

    // Method baru: Clear session data pegawai saja
    public static function clearPegawaiData() {

        // Hapus data pegawai dari session
        unset($_SESSION['pegawai_data']);

        // Hapus juga flash messages jika ada
        unset($_SESSION['flash']);

        return true;
    }

    // Method baru: Get all session data untuk debugging
    public static function getAll() {
        return $_SESSION;
    }
}

?>

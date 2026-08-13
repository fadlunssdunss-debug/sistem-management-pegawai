<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Pegawai</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #1a3c5e;
            margin-bottom: 10px;
            font-size: 28px;
        }
        .subtitle {
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .nav {
            background: #1a3c5e;
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .nav a {
            color: white;
            text-decoration: none;
            padding: 6px 15px;
            border-radius: 4px;
            transition: background 0.3s;
        }
        .nav a:hover {
            background: #2a5c7e;
        }
        .nav a.active {
            background: #3a7c9e;
        }
        .nav .nav-left {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .nav .nav-right {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }
        .flash-message {
            padding: 12px 20px;
            margin-bottom: 20px;
            border-radius: 6px;
            border-left: 4px solid;
        }
        .flash-success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        .flash-error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        .flash-info {
            background: #d1ecf1;
            border-color: #17a2b8;
            color: #0c5460;
        }
        .btn {
            display: inline-block;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            transition: all 0.3s;
        }
        .btn-primary {
            background: #1a3c5e;
            color: white;
        }
        .btn-primary:hover {
            background: #2a5c7e;
        }
        .btn-success {
            background: #28a745;
            color: white;
        }
        .btn-success:hover {
            background: #218838;
        }
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .btn-warning {
            background: #ffc107;
            color: #212529;
        }
        .btn-warning:hover {
            background: #e0a800;
        }
        .btn-info {
            background: #17a2b8;
            color: white;
        }
        .btn-info:hover {
            background: #138496;
        }
        .btn-sm {
            padding: 4px 10px;
            font-size: 12px;
        }
        .table-container {
            overflow-x: auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th {
            background: #1a3c5e;
            color: white;
            padding: 12px 15px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #e9ecef;
            font-size: 14px;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        .form-group input, .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #1a3c5e;
            box-shadow: 0 0 0 3px rgba(26, 60, 94, 0.1);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .error-text {
            color: #dc3545;
            font-size: 12px;
            margin-top: 5px;
        }
        .filter-section {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: flex-end;
            margin-bottom: 20px;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 6px;
        }
        .filter-section .form-group {
            margin-bottom: 0;
            flex: 1;
            min-width: 150px;
        }
        .filter-section .form-group label {
            font-size: 12px;
            color: #666;
            margin-bottom: 3px;
        }
        .search-box {
            display: flex;
            gap: 10px;
            flex: 2;
        }
        .search-box input {
            flex: 1;
        }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 5px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 8px 14px;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            text-decoration: none;
            color: #1a3c5e;
            transition: all 0.3s;
        }
        .pagination a:hover {
            background: #1a3c5e;
            color: white;
        }
        .pagination .active {
            background: #1a3c5e;
            color: white;
            border-color: #1a3c5e;
        }
        .pagination .disabled {
            color: #6c757d;
            cursor: not-allowed;
        }
        .text-center {
            text-align: center;
        }
        .text-muted {
            color: #6c757d;
        }
        .mt-20 {
            margin-top: 20px;
        }
        .mb-20 {
            margin-bottom: 20px;
        }
        .flex {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .filter-section {
                flex-direction: column;
            }
            .search-box {
                flex-direction: column;
            }
            .nav {
                flex-direction: column;
                align-items: stretch;
            }
            .nav .nav-left, .nav .nav-right {
                justify-content: center;
            }
            .container {
                padding: 15px;
            }
        }
    </style>
    <style>
    /* ... existing styles ... */

    /* Style untuk form */
    .form-container {
        max-width: 800px;
        margin: 20px 0;
        background: #fff;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 600;
        color: #333;
        font-size: 14px;
    }

    .form-group input, .form-group select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 14px;
        transition: border-color 0.3s;
        box-sizing: border-box;
    }

    .form-group input:focus, .form-group select:focus {
        outline: none;
        border-color: #1a3c5e;
        box-shadow: 0 0 0 3px rgba(26, 60, 94, 0.1);
    }

    .form-group input.error {
        border-color: #dc3545;
    }

    .form-group input.error:focus {
        box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1);
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .error-text {
        color: #dc3545;
        font-size: 12px;
        margin-top: 5px;
    }

    .required {
        color: #dc3545;
        font-weight: bold;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        .filter-section {
            flex-direction: column;
        }
        .search-box {
            flex-direction: column;
        }
        .nav {
            flex-direction: column;
            align-items: stretch;
        }
        .nav .nav-left, .nav .nav-right {
            justify-content: center;
            flex-wrap: wrap;
        }
        .container {
            padding: 15px;
        }
    }
</style>
</head>
<body>
<div class="container">
    <h1>🏢 Sistem Manajemen Pegawai</h1>
    <p class="subtitle">Kelola data pegawai dengan mudah dan efisien</p>

    <div class="nav">
        <div class="nav-left">
            <a href="index.php?action=list" class="<?= $currentPage === 'list' ? 'active' : '' ?>">📋 Daftar Pegawai</a>
            <a href="index.php?action=form" class="<?= $currentPage === 'form' ? 'active' : '' ?>">➕ Tambah Pegawai</a>
        </div>
        <div class="nav-right">
            <a href="index.php?action=seed" onclick="return confirm('Tambahkan data contoh? Data yang ada akan dihapus terlebih dahulu.')" class="btn btn-success" style="color:white;background:#28a745;">🌱 Seed Data</a>
            <a href="index.php?action=clear" onclick="return confirm('Hapus semua data pegawai?')" class="btn btn-danger" style="color:white;">🗑️ Clear Data</a>
            <a href="index.php?action=clear_session" onclick="return confirm('Hapus semua session dan data pegawai?')" class="btn btn-danger" style="color:white;background:#6c757d;">🧹 Clear Session</a>
        </div>
    </div>

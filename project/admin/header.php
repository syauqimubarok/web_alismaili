<?php
session_start();

require 'koneksi.php';
?>

<!doctype html>
<html lang="en">
    <head>
        <style>
            body {
                font-family: 'Inter', sans-serif;
                background-color: #f4f6f9;
            }

            /* SIDEBAR */
            .sidebar {
                min-height: 100vh;
                background: linear-gradient(180deg, #0d6efd, #0a58ca);
            }

            .sidebar h5 {
                font-weight: 600;
                letter-spacing: 0.5px;
            }

            .sidebar .nav-link {
                border-radius: 6px;
                padding: 10px 14px;
                transition: all 0.3s ease;
            }

            .sidebar .nav-link:hover {
                background: rgba(255, 255, 255, 0.15);
                padding-left: 18px;
            }

            /* TOP BAR */
            .top-bar {
                background: #fff;
                padding: 15px 20px;
                border-radius: 10px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            }

            /* CARDS */
            .card {
                border: none;
                border-radius: 14px;
                transition: all 0.3s ease;
            }

            .card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            }

            .card h6 {
                color: #6c757d;
                font-weight: 500;
            }

            .card h3 {
                font-weight: 600;
                color: #0d6efd;
            }

            /* WELCOME CARD */
            .welcome-card {
                background: linear-gradient(135deg, #ffffff, #f1f4ff);
            }

            /* LOGOUT */
            .logout {
                margin-top: 30px;
            }
        </style>
    </head>

<body>

    <div class="container-fluid">
        <div class="row">
        <div class="col-md-2 sidebar p-3 text-white">
            <h5 class="text-center mb-4">Admin Al Ismaili</h5>

                <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a class="nav-link text-white" href="/project/admin/dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link text-white" href="/project/admin/berita/index.php">Berita</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link text-white" href="/project/admin/kategori/index.php">Kategori</a>
                </li>
                <li class="nav-item mb-2">
                    <a class="nav-link text-white" href="/project/admin/user/index.php">User</a>
                </li>
                <li class="nav-item mt-4">
                <div class="p-2 rounded bg-warning text-center"
                onmouseover="this.style.opacity='0.85'"
                onmouseout="this.style.opacity='1'">
                    <a class="nav-link fw-bold text-danger" href="/project/admin/logout.php">Logout</a>

                </a>
                </div>
                </li>

                </li>
                </ul>
                </div>

        <!-- CONTENT -->
                <div class="col-md-10 p-4">

        <!-- NAVBAR TOP -->
                <div class="top-bar d-flex justify-content-between align-items-center mb-4">
                <h4 class="mb-0"><?= $pageTitle ?? 'Dashboard'; ?></h4>
                <span>Halo,<strong><?= $_SESSION['username'] ?? 'Admin'; ?></strong>
                </span>
                </div>

                <meta charset="utf-8">
                <meta name="viewport" content="width=device-width, initial-scale=1">
                <title>Bootstrap demo</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
<body>
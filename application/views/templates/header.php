<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital</title>
    <meta name="theme-color" content="#6c5ce7">
    <link rel="manifest" href="<?= base_url('manifest.json') ?>">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <!-- Theme style (using AdminLTE CDN for quick setup or just Bootstrap) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: #343a40;
            color: #fff;
        }

        .sidebar a {
            color: #c2c7d0;
            display: block;
            padding: 10px 15px;
            text-decoration: none;
            position: relative;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #007bff;
            color: #fff;
        }

        .content-wrapper {
            padding: 20px;
            background: linear-gradient(180deg, #f7f9fc 0%, #f1f4f9 100%);
        }

        .card {
            border: none;
            border-radius: 14px;
            box-shadow: 0 16px 40px rgba(0, 0, 0, .06);
        }

        .badge {
            border-radius: 10px;
        }

        .btn-primary {
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0, 123, 255, .25);
        }

        .btn-outline-secondary {
            border-radius: 10px;
        }

        /* Animasi untuk badge notifikasi */
        @keyframes pulse-badge {

            0%,
            100% {
                opacity: 1;
                transform: scale(1);
            }

            50% {
                opacity: 0.8;
                transform: scale(1.1);
            }
        }

        .badge-danger {
            animation: pulse-badge 1.5s infinite;
        }

        /* Animasi untuk alert */
        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            10%,
            30%,
            50%,
            70%,
            90% {
                transform: translateX(-5px);
            }

            20%,
            40%,
            60%,
            80% {
                transform: translateX(5px);
            }
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.7;
            }
        }

        @keyframes ring {

            0%,
            100% {
                transform: rotate(0deg);
            }

            10%,
            30% {
                transform: rotate(-10deg);
            }

            20%,
            40% {
                transform: rotate(10deg);
            }

            50% {
                transform: rotate(0deg);
            }
        }
    </style>
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper d-flex">
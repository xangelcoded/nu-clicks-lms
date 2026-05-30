<?php require_once __DIR__.'/../app/bootstrap.php'; redirect('pages/verify-certificate.php?code=' . urlencode($_GET['code'] ?? ''));

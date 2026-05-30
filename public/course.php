<?php require_once __DIR__.'/../app/bootstrap.php'; redirect('pages/course-details.php?id=' . (int)($_GET['id'] ?? 1));

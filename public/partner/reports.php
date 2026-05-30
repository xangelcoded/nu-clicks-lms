<?php require_once __DIR__.'/../../app/bootstrap.php'; require_once __DIR__.'/../../app/layout.php'; Auth::requireRole('partner'); Crud::render('reports','partner','Partner Participation Report');

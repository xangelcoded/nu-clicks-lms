<?php require_once __DIR__.'/../../app/bootstrap.php'; require_once __DIR__.'/../../app/layout.php'; Auth::requireRole('admin'); Crud::render('backup_records','admin');

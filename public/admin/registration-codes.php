<?php require_once __DIR__.'/../../app/bootstrap.php'; require_once __DIR__.'/../../app/layout.php'; Auth::requireRole('admin'); Crud::render('registration_codes','admin');

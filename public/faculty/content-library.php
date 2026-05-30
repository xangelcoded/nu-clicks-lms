<?php require_once __DIR__.'/../../app/bootstrap.php'; require_once __DIR__.'/../../app/layout.php'; Auth::requireRole('faculty'); Crud::render('class_course_contents','faculty');

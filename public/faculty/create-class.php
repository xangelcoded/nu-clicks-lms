<?php
require_once __DIR__.'/../../app/bootstrap.php';
require_once __DIR__.'/../../app/layout.php';
Auth::requireRole('faculty');
redirect('faculty/classes.php');

<?php
// NUCLICKS local entry point.
// If someone opens http://localhost/nu-clicks-lms/ instead of /public/,
// send them to the real public web root to avoid Apache 403 directory errors.
$dir = str_replace('\\\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
$dir = rtrim($dir, '/');
$target = ($dir === '' || $dir === '.') ? '/public/' : $dir . '/public/';
header('Location: ' . $target, true, 302);
exit;

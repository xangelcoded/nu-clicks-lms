<?php
require_once __DIR__.'/../app/bootstrap.php';
Auth::logout();
flash('You have been logged out.', 'success');
redirect('login.php?logged_out=1');

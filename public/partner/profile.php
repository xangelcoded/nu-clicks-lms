<?php
require_once __DIR__.'/../../app/bootstrap.php'; require_once __DIR__.'/../../app/layout.php'; Auth::requireRole('partner');
$user=Auth::user();
if($_SERVER['REQUEST_METHOD']==='POST'){ Model::updateProfile((int)$user['id'], $_POST); flash('Profile updated.', 'success'); redirect('partner/profile.php'); }
$content='<div class="section-title"><div><h1>Partner Profile</h1><p>Update community partner contact details.</p></div></div><form method="post" class="card grid">'.Csrf::field().'<div class="grid cols-2"><div><label>Name</label><input name="name" value="'.e($user['name']).'"></div><div><label>Contact number</label><input name="contact_number" value="'.e($user['contact_number'] ?? '').'"></div><div><label>Community</label><input name="community" value="'.e($user['community'] ?? '').'"></div></div><button class="btn btn-gold" type="submit">Save Profile</button></form>';
render_app('Partner Profile',$content,'partner');

<?php
require_once __DIR__.'/../../app/bootstrap.php';
require_once __DIR__.'/../../app/layout.php';
Auth::requireRole('learner');
$user=Auth::user();
$courses=Model::learnerCourses((int)$user['id']);
$certs=Model::userCertificates((int)$user['id']);
$badges=Model::userBadges((int)$user['id']);
$steps=[['Registered','completed','Your account exists in NUCLICKS.'],['Approved',$user['status']==='approved'?'completed':'pending','Admin approval is required.'],['Pre-test','in_progress','Take the randomized 50-item pre-test.'],['Lessons',count($courses)?'in_progress':'locked','Complete lessons and modules.'],['Quiz','in_progress','Pass course assessments.'],['Reflection','pending','Submit written reflection for faculty review.'],['Final Project','pending','Submit project evidence.'],['Post-test','locked','Unlocked after learning requirements.'],['Badge',count($badges)?'completed':'locked','Earn pathway badges.'],['Certificate',count($certs)?'completed':'locked','Generate verified certificate.']];
$content='<div class="section-title"><div><h1>Learner Journey</h1><p>One progress center for registration, pre-test, lessons, quiz, reflection, final project, post-test, badges, and certificates.</p></div><a class="btn btn-gold" href="'.base_url('learner/assessment.php?type=pretest').'">Start Next Task</a></div>';
$content.='<div class="card"><h2>What should I do next?</h2><p><strong>Next required task:</strong> Take or review your pre-test, then continue your current course lessons.</p><div class="actions"><a class="btn btn-primary" href="'.base_url('learner/assessment.php?type=pretest').'">Start Pre-test</a><a class="btn btn-soft" href="'.base_url('learner/my-courses.php').'">Continue Learning</a></div></div>';
$content.='<div class="journey-timeline">'; foreach($steps as [$name,$status,$desc]){$content.='<div class="step"><b>'.e(substr($name,0,1)).'</b><h3>'.e($name).'</h3><span class="status '.badge_class($status).'">'.e(str_replace('_',' ',$status)).'</span><p>'.e($desc).'</p></div>';}$content.='</div>';
$content.='<div class="grid cols-3" style="margin-top:22px"><div class="card"><h3>Courses enrolled</h3><div class="stat"><div class="num">'.count($courses).'</div><span>active course records</span></div></div><div class="card"><h3>Badges earned</h3><div class="stat"><div class="num">'.count($badges).'</div><span>digital achievements</span></div></div><div class="card"><h3>Certificates</h3><div class="stat"><div class="num">'.count($certs).'</div><span>verified records</span></div></div></div>';
render_app('Learner Journey',$content,'learner');

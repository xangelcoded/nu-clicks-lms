<?php require_once __DIR__.'/../../app/bootstrap.php'; require_once __DIR__.'/../../app/layout.php';
$steps=['Register with code','Admin approval','Pre-test','Enroll and learn','Quiz / assessment','Self-reflection','Final project','Faculty feedback','Post-test','Badges and certificate']; $html=''; foreach($steps as $i=>$s){$html.='<div class="step"><b>'.($i+1).'</b><strong>'.e($s).'</strong><p>Designed as part of the complete NUCLICKS learner journey.</p></div>';}
$content=hero_block('How It Works','A complete LMS workflow from code-based registration to verified certificate.').'<section class="section"><div class="container"><div class="timeline" style="grid-template-columns:repeat(5,1fr)">'.$html.'</div></div></section>';
render_public('How It Works',$content);

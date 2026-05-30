<?php
require_once __DIR__ . '/../../app/bootstrap.php';
header('Content-Type: application/json');
$code = strtoupper(trim($_GET['code'] ?? ''));
try {
    if ($code === '') {
        echo json_encode(['valid'=>false,'status'=>'missing','message'=>'Enter a registration code first.']);
        exit;
    }
    $check = Model::validateRegistrationCode($code);
    if (!$check['valid']) {
        echo json_encode(['valid'=>false,'status'=>$check['status'],'message'=>$check['message']]);
        exit;
    }
    $row = $check['code'];
    echo json_encode([
        'valid'=>true,
        'status'=>'active',
        'message'=>'Valid code. You can continue registration.',
        'code'=>$row['code'],
        'class_name'=>$row['class_name'] ?? '',
        'program_name'=>$row['program_name'] ?? '',
        'expires_at'=>$row['expires_at'] ?? null
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['valid'=>false,'status'=>'error','message'=>'Registration service is temporarily unavailable. Please contact the NUCLICKS support team.']);
}

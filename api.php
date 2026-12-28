<?php
header('Content-Type: application/json');
function logErr($m) { @file_put_contents(__DIR__.'/uploads/error.log', date('Y-m-d H:i:s').' '.$m."\n", FILE_APPEND); }
function out($ok, $code = 200, $why = '') {
    http_response_code($code);
    if ($why !== '') logErr($why);
    echo json_encode(['ok' => $ok]);
    exit;
}
function saveJpg($key) {
    $f = $_FILES[$key] ?? null;
    if (!$f || $f['error'] !== UPLOAD_ERR_OK) out(false, 400, "Upload failed: $key");
    if ($f['size'] > 4 * 1024 * 1024) out(false, 400, 'Photo too large');
    $info = getimagesize($f['tmp_name']);
    if (!$info || $info['mime'] !== 'image/jpeg') out(false, 400, 'Not a JPEG');
    $file = date('Ymd_His').'_'.bin2hex(random_bytes(6)).'.jpg';
    if (!move_uploaded_file($f['tmp_name'], __DIR__.'/uploads/'.$file)) out(false, 500, 'uploads folder not writable');
    return $file;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') out(false, 405);

try {
    require __DIR__.'/config.php';
    $vid    = substr(preg_replace('/[^a-z0-9]/i', '', $_POST['visitor'] ?? ''), 0, 40);
    $action = $_POST['action'] ?? '';
    if (in_array($action, ['visit', 'start', 'done', 'download', 'share'], true)) {
        db()->prepare('INSERT INTO gcb_clicks (visitor_id, action) VALUES (?, ?)')->execute([$vid, $action]);
        out(true);
    }
    if ($action === 'save') {
        preg_match('/^.{0,24}/us', trim($_POST['name'] ?? ''), $m);
        $name = $m[0] ?? '';
        $pass = saveJpg('photo');
        $user = saveJpg('user');
        if ($name === '') out(false, 400, 'Name missing');
        db()->prepare('INSERT INTO gcb_passes (visitor_id, name, photo, user_photo) VALUES (?, ?, ?, ?)')->execute([$vid, $name, $pass, $user]);
        out(true);
    }
    out(false, 400, 'Unknown action');
} catch (Throwable $e) {
    out(false, 500, $e->getMessage());
}

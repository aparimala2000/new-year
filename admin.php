<?php
require __DIR__.'/config.php';
session_start();
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
if (isset($_GET['logout'])) { session_destroy(); header('Location: admin.php'); exit; }
if (isset($_POST['pass'])) {
    if (ADMIN_PASS !== 'change-this-password' && hash_equals(ADMIN_PASS, $_POST['pass'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
    } else sleep(2);
}
$in = !empty($_SESSION['admin']);
if ($in && isset($_GET['photo'])) {
    $path = __DIR__.'/uploads/'.basename($_GET['photo']);
    if (!is_file($path)) { http_response_code(404); exit; }
    header('Content-Type: image/jpeg');
    readfile($path);
    exit;
}
$counts = []; $rows = []; $checks = []; $log = '';
if ($in) {
    $pdo = null;
    try { $pdo = db(); $checks['Database connection'] = ''; }
    catch (Throwable $x) { $checks['Database connection'] = $x->getMessage(); }
    if ($pdo) {
        try {
            foreach ($pdo->query('SELECT action, COUNT(*) t, COUNT(DISTINCT visitor_id) p FROM gcb_clicks GROUP BY action') as $c) $counts[$c['action']] = $c;
            $checks['Click table'] = '';
        } catch (Throwable $x) { $checks['Click table'] = $x->getMessage(); }
        try {
            $rows = $pdo->query('SELECT * FROM gcb_passes ORDER BY id DESC LIMIT 200')->fetchAll(PDO::FETCH_ASSOC);
            $checks['Pass table'] = '';
            $checks['user_photo column'] = $pdo->query("SHOW COLUMNS FROM gcb_passes LIKE 'user_photo'")->fetch() ? '' : 'Run update.sql in phpMyAdmin';
        } catch (Throwable $x) { $checks['Pass table'] = $x->getMessage(); }
    }
    $checks['uploads folder writable'] = is_writable(__DIR__.'/uploads') ? '' : 'Create the uploads folder and set permission 755';
    $checks['api.php present'] = is_file(__DIR__.'/api.php') ? '' : 'Upload api.php';
    $checks['backend.js present'] = is_file(__DIR__.'/backend.js') ? '' : 'Upload backend.js';
    $page = is_file(__DIR__.'/index.php') ? file_get_contents(__DIR__.'/index.php') : '';
    $checks['index.php loads backend.js'] = strpos($page, 'src="backend.js"') !== false ? '' : 'Add the script line before </body> in index.php, in this same folder';
    if (is_file(__DIR__.'/uploads/error.log')) $log = implode('', array_slice(file(__DIR__.'/uploads/error.log'), -5));
}
$labels = ['visit'=>'Page visits', 'start'=>'Started', 'done'=>'Done', 'download'=>'Downloads', 'share'=>'Shares'];
$bad = array_filter($checks);
?>
<!doctype html>
<html lang="en">
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>GCB Admin</title>
<style>
*{box-sizing:border-box}body{margin:0;background:#050818;color:#fff6e0;font:15px/1.5 system-ui,sans-serif}
main{max-width:1000px;margin:auto;padding:20px 16px}
header{display:flex;justify-content:space-between;align-items:center}
h1{margin:0;font:700 24px Georgia,serif;color:#f4cf6e}h2{font-size:18px;margin:28px 0 12px}a{color:#f4cf6e}
.grid{display:grid;gap:12px;grid-template-columns:repeat(auto-fill,minmax(150px,1fr))}
.card{background:#0e1640;border:1px solid #2b3a86;border-radius:14px;padding:14px;overflow:hidden}
.num{display:block;font-size:32px;font-weight:800;color:#f4cf6e}small{color:#b4bfef}
.tbl{overflow-x:auto;padding:0}table{width:100%;border-collapse:collapse}th,td{padding:10px 14px;text-align:left;border-bottom:1px solid #2b3a86}th{color:#f4cf6e;white-space:nowrap}td img{display:block;width:70px;border-radius:8px}
.card img{width:100%;aspect-ratio:9/16;object-fit:cover;border-radius:8px}.card b{display:block;overflow-wrap:anywhere}
.ok{color:#5ee59a}.no{color:#ff8a8a}pre{white-space:pre-wrap;overflow-wrap:anywhere}
input,button{width:100%;height:46px;border-radius:10px;border:1px solid #2b3a86;padding:0 12px;font-size:16px}
button{background:#f4cf6e;color:#2a1a05;font-weight:700;margin-top:10px}
.login{max-width:340px;margin:18vh auto}.login h1{margin-bottom:14px;text-align:center}
.card td img{width:70px;height:76px;aspect-ratio:auto;object-fit:cover;border-radius:8px}
</style>
<main>
<?php if (!$in): ?>
<form method="post" class="card login">
  <h1>GCB Admin</h1>
  <input type="password" name="pass" placeholder="Password" required>
  <button>Login</button>
</form>
<?php else: ?>
<header><h1>GCB Admin</h1><a href="?logout=1">Logout</a></header>
<h2>Click count</h2>
<div class="grid">
<?php foreach ($labels as $k => $l): ?>
  <div class="card"><small><?= $l ?></small><span class="num"><?= (int)($counts[$k]['t'] ?? 0) ?></span><small><?= (int)($counts[$k]['p'] ?? 0) ?> unique</small></div>
<?php endforeach ?>
</div>
<h2>User data</h2>
<div class="card tbl">
<table>
  <thead><tr><th>S.No</th><th>Name</th><th>Photo</th><th>Photo path</th><th>Date</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $i => $r): $p = $r['user_photo'] ?? ''; $u = '?photo='.urlencode($p); ?>
    <tr>
      <td><?= $i + 1 ?></td>
      <td><?= e($r['name']) ?></td>
      <?php if ($p !== ''): ?>
      <td><a href="<?= e($u) ?>" target="_blank"><img src="<?= e($u) ?>" loading="lazy" alt=""></a></td>
      <td><a href="<?= e($u) ?>" target="_blank">uploads/<?= e($p) ?></a></td>
      <?php else: ?><td>-</td><td>-</td><?php endif ?>
      <td><?= e($r['created_at']) ?></td>
    </tr>
  <?php endforeach ?>
  <?php if (!$rows): ?><tr><td colspan="5">No data yet.</td></tr><?php endif ?>
  </tbody>
</table>
</div>
<h2>Saved passes</h2>
<?php if (!$rows): ?><div class="card">No passes saved yet.</div><?php endif ?>
<div class="grid">
<?php foreach ($rows as $r): $u = '?photo='.urlencode($r['photo']); ?>
  <div class="card"><a href="<?= e($u) ?>" target="_blank"><img src="<?= e($u) ?>" loading="lazy" alt=""></a><b><?= e($r['name']) ?></b><small><?= e($r['created_at']) ?></small></div>
<?php endforeach ?>
</div>
<h2>System check</h2>
<details class="card" <?= ($bad || $log) ? 'open' : '' ?>>
  <summary><?= $bad ? count($bad).' problem(s) found' : 'All checks passed' ?></summary>
  <?php foreach ($checks as $n => $err): ?>
    <div class="<?= $err === '' ? 'ok' : 'no' ?>"><?= $err === '' ? '✔' : '✘' ?> <?= e($n) ?><?= $err === '' ? '' : ': '.e($err) ?></div>
  <?php endforeach ?>
  <?php if ($log): ?><p>Last errors:</p><pre class="no"><?= e($log) ?></pre><?php endif ?>
</details>
<?php endif ?>
</main>
</html>

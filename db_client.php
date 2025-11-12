<?php

declare(strict_types=1);
session_start();

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES|ENT_SUBSTITUTE, 'UTF-8'); }


$host   = $_POST['host']   ?? ($_SESSION['db_host'] ?? '127.0.0.1');
$port   = $_POST['port']   ?? ($_SESSION['db_port'] ?? '3306');
$dbname = $_POST['dbname'] ?? ($_SESSION['db_name'] ?? '');
$user   = $_POST['user']   ?? ($_SESSION['db_user'] ?? '');
$pass   = $_POST['pass']   ?? ($_SESSION['db_pass'] ?? '');
$action = $_POST['action'] ?? '';      
$sql    = $_POST['sql']    ?? '';

$feedback = '';
$pdo = null;


if ($action === 'connect' || $action === 'query' || $action === 'download') {

    $_SESSION['db_host'] = $host;
    $_SESSION['db_port'] = $port;
    $_SESSION['db_name'] = $dbname;
    $_SESSION['db_user'] = $user;
    $_SESSION['db_pass'] = $pass;

    $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $feedback = "Connected to {$host}:{$port}/{$dbname} as {$user}";
    } catch (PDOException $e) {
        $feedback = "Connection failed: " . $e->getMessage();
        $pdo = null;
    }
}


$results = null;
$columns = [];
$affected = null;
$error = null;

if (($action === 'query' || $action === 'download') && $pdo) {
    $trim = ltrim($sql);
    if ($trim === '') {
        $error = 'Empty SQL.';
    } else {
        try {
            
            $stmt = $pdo->query($sql);
            $isSelect = stripos($trim, 'select') === 0 || stripos($trim, 'with') === 0;

            if ($isSelect) {
                $all = $stmt->fetchAll(PDO::FETCH_ASSOC);
                $columns = $all ? array_keys($all[0]) : [];
                $results = $all;
                $affected = count($all);
            } else {
                $affected = $stmt->rowCount();
            }

            
            if ($action === 'download') {
                if (!$isSelect) {
                    header('Content-Type: text/plain; charset=utf-8');
                    echo "Download only supported for SELECT queries. This query affected {$affected} rows.";
                    exit;
                }
                
                $filename = 'query_result_' . date('Ymd_His') . '.csv';
                header('Content-Type: text/csv; charset=utf-8');
                header('Content-Disposition: attachment; filename="'.$filename.'"');
                $out = fopen('php://output', 'w');
                
                echo "\xEF\xBB\xBF";
                if ($columns) fputcsv($out, $columns);
                foreach ($results as $row) {
                    
                    $r = [];
                    foreach ($columns as $c) $r[] = is_null($row[$c]) ? '' : $row[$c];
                    fputcsv($out, $r);
                }
                fclose($out);
                exit;
            }

        } catch (PDOException $e) {
            $error = "Query error: " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Mini DB Client</title>
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
  body{font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial;margin:18px;background:#f7f8fb;color:#111}
  .card{background:#fff;padding:14px;border-radius:8px;box-shadow:0 6px 18px rgba(18,38,63,.06);max-width:1100px;margin:0 auto}
  label{display:block;font-size:13px;margin:8px 0 4px;color:#333}
  input[type=text], input[type=password], textarea, select{width:100%;padding:10px;border:1px solid #d7dbe6;border-radius:6px;font-size:14px}
  textarea{min-height:160px; font-family:monospace; white-space:pre; overflow:auto}
  .row{display:flex;gap:10px}
  .col{flex:1}
  .btn{display:inline-block;padding:10px 14px;background:#2563eb;color:#fff;border-radius:6px;border:0;cursor:pointer}
  .btn.secondary{background:#64748b}
  .meta{font-size:13px;color:#555;margin-top:8px}
  table{border-collapse:collapse;width:100%;margin-top:12px}
  th,td{border:1px solid #e6eef8;padding:8px;text-align:left;font-size:13px}
  th{background:#f1f6fb}
  .error{color:#b91c1c}
  .ok{color:#065f46}
  .small{font-size:12px;color:#666}
  .actions{display:flex;gap:8px;align-items:center;margin-top:8px}
</style>
</head>
<body>
<div class="card">
  <h2>Mini DB Client (MySQL)</h2>
  <p class="small">For local/dev use only. Executes raw SQL. Do not expose publicly.</p>

  <form method="post" style="margin-bottom:12px">
    <div class="row">
      <div class="col">
        <label>Host</label>
        <input name="host" type="text" value="<?=h($host)?>">
      </div>
      <div style="width:110px">
        <label>Port</label>
        <input name="port" type="text" value="<?=h($port)?>">
      </div>
      <div class="col">
        <label>Database</label>
        <input name="dbname" type="text" value="<?=h($dbname)?>">
      </div>
    </div>

    <div class="row" style="margin-top:8px">
      <div class="col">
        <label>DB Username</label>
        <input name="user" type="text" value="<?=h($user)?>">
      </div>
      <div class="col">
        <label>DB Password</label>
        <input name="pass" type="password" value="<?=h($pass)?>">
      </div>
    </div>

    <div class="actions">
      <button class="btn" type="submit" name="action" value="connect">Test / Save Connection</button>
      <button class="btn secondary" type="button" onclick="document.getElementById('sqlarea').scrollIntoView()">Run SQL ↓</button>
      <div style="flex:1"></div>
      <?php if ($feedback): ?>
        <div class="<?= $pdo ? 'ok' : 'error' ?>"><?= h($feedback) ?></div>
      <?php endif;?>
    </div>
  </form>

  <hr>

  <form method="post">
    
    <input type="hidden" name="host" value="<?=h($host)?>">
    <input type="hidden" name="port" value="<?=h($port)?>">
    <input type="hidden" name="dbname" value="<?=h($dbname)?>">
    <input type="hidden" name="user" value="<?=h($user)?>">
    <input type="hidden" name="pass" value="<?=h($pass)?>">

    <label for="sqlarea">SQL (raw)</label>
    <textarea id="sqlarea" name="sql" placeholder="Write SELECT/INSERT/UPDATE/DELETE..."><?=h($sql)?></textarea>

    <div class="actions">
      <button class="btn" type="submit" name="action" value="query">Execute</button>
      <button class="btn secondary" type="submit" name="action" value="download">Download CSV (SELECT only)</button>
      <div style="flex:1"></div>
      <?php if ($error): ?><div class="error"><?=h($error)?></div><?php endif;?>
      <?php if (isset($affected) && $action === 'query' && !$error): ?>
        <div class="meta">Rows: <?=h((string)$affected)?></div>
      <?php endif; ?>
    </div>
  </form>

  <?php if ($results && is_array($results)): ?>
    <h3 style="margin-top:18px">Results (showing <?=count($results)?> rows)</h3>
    <table>
      <thead>
        <tr>
          <?php foreach ($columns as $c): ?><th><?=h($c)?></th><?php endforeach;?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($results as $row): ?>
          <tr>
            <?php foreach ($columns as $c): ?>
              <td><?= h(is_null($row[$c]) ? 'NULL' : (string)$row[$c]) ?></td>
            <?php endforeach; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  <?php elseif ($action === 'query' && !$error && $affected !== null && !$results): ?>
    <div class="meta">Query executed. Affected rows: <?=h((string)$affected)?></div>
  <?php endif; ?>

  <hr style="margin-top:18px">

  <div class="small">Quick tips:
    <ul>
      <li>Use SELECT for result tables. Use INSERT/UPDATE/DELETE for changes.</li>
      <li>CSV download will export the full SELECT result.</li>
      <li>This tool stores the DB credentials in PHP session for convenience only.</li>
    </ul>
  </div>
</div>
</body>
</html>

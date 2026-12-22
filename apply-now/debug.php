<?php
// apply-now/debug.php - Database & Server Environment Diagnostics
header('Content-Type: text/html; charset=utf-8');

$configFile = __DIR__ . '/config.php';
$schemaFile = __DIR__ . '/schema.sql';
$uploadsDir = __DIR__ . '/uploads';

// Read credentials from config.php without executing die() on failure
$dbHost = '127.0.0.1';
$dbName = 'webs_db';
$dbUser = 'root';
$dbPass = '';

if (file_exists($configFile)) {
    $cfgSource = file_get_contents($configFile);
    if (preg_match("/\\\$dbHost\s*=\s*'([^']*)'/", $cfgSource, $m)) $dbHost = $m[1];
    if (preg_match("/\\\$dbName\s*=\s*'([^']*)'/", $cfgSource, $m)) $dbName = $m[1];
    if (preg_match("/\\\$dbUser\s*=\s*'([^']*)'/", $cfgSource, $m)) $dbUser = $m[1];
    if (preg_match("/\\\$dbPass\s*=\s*'([^']*)'/", $cfgSource, $m)) $dbPass = $m[1];
}

function testConnection(string $host, string $db, string $user, string $pass): array
{
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ];
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, $options);
        $version = $pdo->query("SELECT VERSION() AS v")->fetch()['v'] ?? 'Unknown';
        $tableExists = (bool) $pdo->query("SHOW TABLES LIKE 'applications'")->fetch();
        $rowCount = $tableExists ? (int) $pdo->query("SELECT COUNT(*) AS c FROM applications")->fetch()['c'] : null;

        return [
            'ok' => true,
            'message' => "Connected successfully (MySQL $version)",
            'tableExists' => $tableExists,
            'rowCount' => $rowCount,
        ];
    } catch (PDOException $e) {
        return [
            'ok' => false,
            'message' => $e->getMessage(),
            'code' => $e->getCode(),
        ];
    }
}

$primaryTest = testConnection($dbHost, $dbName, $dbUser, $dbPass);
$localhostTest = ($dbHost !== 'localhost')
    ? testConnection('localhost', $dbName, $dbUser, $dbPass)
    : null;
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Apply Now — DB Debug</title>
    <style>
      body { font-family: system-ui, -apple-system, sans-serif; background: #f4f7f4; color: #132018; margin: 0; padding: 28px; }
      .wrap { max-width: 780px; margin: 0 auto; background: #fff; border: 1px solid #dfe9dc; border-radius: 14px; padding: 26px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
      h1 { margin: 0 0 6px; font-size: 22px; }
      p.sub { margin: 0 0 22px; color: #627068; font-size: 14px; }
      table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
      th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #edf2eb; font-size: 14px; }
      th { width: 220px; color: #435047; background: #f8fbf6; }
      .ok { color: #176a18; font-weight: 700; }
      .err { color: #b91c1c; font-weight: 700; }
      .note { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; padding: 14px 16px; border-radius: 10px; font-size: 13.5px; line-height: 1.55; }
      code { background: #f1f5f9; padding: 2px 6px; border-radius: 5px; font-size: 13px; }
    </style>
  </head>
  <body>
    <div class="wrap">
      <h1>Apply Now — Database &amp; Server Debug</h1>
      <p class="sub">Delete <code>debug.php</code> after fixing the database connection.</p>

      <table>
        <tr><th>PHP Version</th><td><?= htmlspecialchars(PHP_VERSION) ?></td></tr>
        <tr><th>PDO MySQL Extension</th><td><?= extension_loaded('pdo_mysql') ? '<span class="ok">Enabled</span>' : '<span class="err">Missing</span>' ?></td></tr>
        <tr><th>Fileinfo Extension</th><td><?= extension_loaded('fileinfo') ? '<span class="ok">Enabled</span>' : '<span class="err">Missing</span>' ?></td></tr>
        <tr><th>uploads/ Writable</th><td><?= (is_dir($uploadsDir) && is_writable($uploadsDir)) ? '<span class="ok">Yes</span>' : '<span class="err">No (check folder permissions 755/775)</span>' ?></td></tr>
        <tr><th>schema.sql Present</th><td><?= file_exists($schemaFile) ? '<span class="ok">Yes</span>' : '<span class="err">Missing</span>' ?></td></tr>
      </table>

      <table>
        <tr><th>Configured Host</th><td><code><?= htmlspecialchars($dbHost) ?></code></td></tr>
        <tr><th>Configured DB Name</th><td><code><?= htmlspecialchars($dbName) ?></code></td></tr>
        <tr><th>Configured DB User</th><td><code><?= htmlspecialchars($dbUser) ?></code></td></tr>
        <tr><th>Configured Password</th><td><?= $dbPass === '' ? '<em>(empty)</em>' : '<em>(set)</em>' ?></td></tr>
        <tr>
          <th>Connection Test (<?= htmlspecialchars($dbHost) ?>)</th>
          <td>
            <?php if ($primaryTest['ok']): ?>
              <span class="ok"><?= htmlspecialchars($primaryTest['message']) ?></span><br />
              Table <code>applications</code>: <?= $primaryTest['tableExists'] ? '<span class="ok">Exists (' . $primaryTest['rowCount'] . ' rows)</span>' : '<span class="err">Not created yet</span>' ?>
            <?php else: ?>
              <span class="err">FAILED: <?= htmlspecialchars($primaryTest['message']) ?></span>
            <?php endif; ?>
          </td>
        </tr>
        <?php if ($localhostTest !== null): ?>
        <tr>
          <th>Socket Test (<code>localhost</code>)</th>
          <td>
            <?php if ($localhostTest['ok']): ?>
              <span class="ok"><?= htmlspecialchars($localhostTest['message']) ?></span> — Change <code>$dbHost</code> to <code>'localhost'</code> in <code>config.php</code>!
            <?php else: ?>
              <span class="err">FAILED: <?= htmlspecialchars($localhostTest['message']) ?></span>
            <?php endif; ?>
          </td>
        </tr>
        <?php endif; ?>
      </table>

      <?php if (!$primaryTest['ok']): ?>
        <div class="note">
          <strong>Why "Connection refused" happens on live hosting:</strong><br />
          1. In <code>apply-now/config.php</code>, <code>$dbHost</code> is currently <code>127.0.0.1</code> with XAMPP defaults (<code>webs_db</code> / <code>root</code> / empty password).<br />
          2. On cPanel / Hostinger / live Linux servers, MySQL often requires <code>$dbHost = 'localhost'</code> (or the hosting's MySQL hostname) and your actual cPanel database name, username, and password.
        </div>
      <?php endif; ?>
    </div>
  </body>
</html>

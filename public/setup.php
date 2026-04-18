<?php
/**
 * OTT - One-time server setup script (no Laravel bootstrap required)
 * Visit: https://yourdomain.com/setup.php?token=ott-setup-2025
 * DELETE this file immediately after running it.
 */

$secret = 'ott-setup-2025';

if (($_GET['token'] ?? '') !== $secret) {
    http_response_code(403);
    die('<h2 style="font-family:sans-serif;color:#c00">Access denied. Add <code>?token=' . htmlspecialchars($secret) . '</code> to the URL.</h2>');
}

$base    = dirname(__DIR__);   // project root  (one level above public/)
$results = [];

// ── 1. Storage symlink ────────────────────────────────────────────────────────
$link   = __DIR__ . '/storage';
$target = $base . '/storage/app/public';

if (is_link($link)) {
    $results[] = ['ok', 'Storage symlink already exists - skipped'];
} elseif (file_exists($link)) {
    $results[] = ['warn', 'public/storage exists but is NOT a symlink. Remove it via File Manager then re-run this script.'];
} else {
    if (@symlink($target, $link)) {
        $results[] = ['ok', 'Storage symlink created: public/storage -> storage/app/public'];
    } else {
        $results[] = ['fail', 'Could not create storage symlink. In cPanel File Manager create a symlink at public/storage pointing to ../storage/app/public'];
    }
}

// ── 2. Ensure storage directories exist ───────────────────────────────────────
$dirs = [
    'storage/app/public',
    'storage/app/public/products',
    'storage/app/public/stores/logos',
    'storage/app/public/stores/banners',
    'storage/app/public/payment_proofs',
    'storage/framework/cache/data',
    'storage/framework/sessions',
    'storage/framework/views',
    'storage/logs',
    'bootstrap/cache',
];
foreach ($dirs as $d) {
    $full = $base . '/' . $d;
    if (is_dir($full)) {
        // already exists
    } elseif (@mkdir($full, 0775, true)) {
        $results[] = ['ok', "Created: $d"];
    } else {
        $results[] = ['warn', "Could not create: $d (may already exist or permissions issue)"];
    }
}

// ── 3. Clear cached config files directly (no Artisan needed) ────────────────
$cacheFiles = [
    'bootstrap/cache/config.php'    => 'Config cache',
    'bootstrap/cache/routes-v7.php' => 'Routes cache',
    'bootstrap/cache/services.php'  => 'Services cache',
    'bootstrap/cache/packages.php'  => 'Packages cache',
    'bootstrap/cache/events.php'    => 'Events cache',
];
foreach ($cacheFiles as $path => $label) {
    $full = $base . '/' . $path;
    if (file_exists($full)) {
        if (@unlink($full)) {
            $results[] = ['ok', "$label cleared"];
        } else {
            $results[] = ['warn', "Could not delete $path - check permissions"];
        }
    }
}

// ── 4. Clear compiled view cache ──────────────────────────────────────────────
$viewCache = $base . '/storage/framework/views';
if (is_dir($viewCache)) {
    $cleared = 0;
    foreach (glob($viewCache . '/*.php') as $file) {
        if (@unlink($file)) $cleared++;
    }
    if ($cleared > 0) {
        $results[] = ['ok', "Cleared $cleared compiled view file(s)"];
    } else {
        $results[] = ['ok', 'View cache already empty'];
    }
}

// ── 5. Verify .env exists and has APP_KEY ────────────────────────────────────
$envPath = $base . '/.env';
if (!file_exists($envPath)) {
    $results[] = ['fail', '.env file not found! Copy .env.example to .env and fill in your credentials.'];
} else {
    $envContent = file_get_contents($envPath);
    if (strpos($envContent, 'APP_KEY=base64:') === false) {
        $results[] = ['warn', 'APP_KEY is not set in .env - run: php artisan key:generate'];
    } else {
        $results[] = ['ok', '.env file found with APP_KEY set'];
    }
    if (strpos($envContent, 'SESSION_DRIVER=file') !== false) {
        $results[] = ['ok', 'SESSION_DRIVER=file (correct for cPanel)'];
    } elseif (strpos($envContent, 'SESSION_DRIVER=database') !== false) {
        $results[] = ['warn', 'SESSION_DRIVER=database - change to SESSION_DRIVER=file in .env to avoid session table errors'];
    }
}

// ── 6. Check storage & bootstrap/cache are writable ──────────────────────────
$writableChecks = [
    'storage/logs'              => 'Logs directory',
    'storage/framework/sessions'=> 'Sessions directory',
    'storage/framework/views'   => 'Views cache directory',
    'bootstrap/cache'           => 'Bootstrap cache directory',
];
foreach ($writableChecks as $path => $label) {
    $full = $base . '/' . $path;
    if (is_writable($full)) {
        $results[] = ['ok', "$label is writable"];
    } else {
        $results[] = ['warn', "$label is NOT writable ($path) - chmod to 775"];
    }
}

// ── Render ────────────────────────────────────────────────────────────────────
$hasFail = (bool) array_filter($results, fn($r) => $r[0] === 'fail');
$hasWarn = (bool) array_filter($results, fn($r) => $r[0] === 'warn');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>OTT Setup</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0}
  body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;background:#f9fafb;padding:40px 20px}
  .card{max-width:640px;margin:0 auto;background:#fff;border-radius:16px;border:1px solid #e5e7eb;overflow:hidden}
  .header{background:#111827;padding:24px 28px}
  .header h1{color:#fff;font-size:18px;font-weight:700}
  .header p{color:#9ca3af;font-size:13px;margin-top:4px}
  .body{padding:20px 28px}
  .row{display:flex;align-items:flex-start;gap:12px;padding:9px 0;border-bottom:1px solid #f3f4f6;font-size:13px}
  .row:last-child{border-bottom:none}
  .icon{width:20px;height:20px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:700;margin-top:1px}
  .ok   .icon{background:#d1fae5;color:#065f46}
  .warn .icon{background:#fef3c7;color:#92400e}
  .fail .icon{background:#fee2e2;color:#991b1b}
  .msg{color:#374151;line-height:1.5}
  .footer-warn{padding:16px 28px;background:#fffbeb;border-top:1px solid #fde68a;font-size:13px;color:#78350f}
  .footer-fail{padding:16px 28px;background:#fef2f2;border-top:1px solid #fecaca;font-size:13px;color:#991b1b;font-weight:600}
  .delete-note{padding:16px 28px;background:#fef2f2;border-top:1px solid #fecaca;font-size:12px;color:#991b1b;font-weight:700}
</style>
</head>
<body>
<div class="card">
  <div class="header">
    <h1>OTT &mdash; Server Setup</h1>
    <p>One-time configuration &mdash; no Laravel bootstrap required</p>
  </div>
  <div class="body">
    <?php foreach ($results as [$status, $msg]): ?>
    <div class="row <?= $status ?>">
      <div class="icon"><?= $status === 'ok' ? '&#10003;' : ($status === 'warn' ? '!' : '&#10007;') ?></div>
      <div class="msg"><?= htmlspecialchars($msg) ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <?php if ($hasFail): ?>
  <div class="footer-fail">
    Some steps failed. Check that storage/ and bootstrap/cache/ directories are chmod 775 and owned by the web server user.
  </div>
  <?php elseif ($hasWarn): ?>
  <div class="footer-warn">
    Setup completed with warnings. Review items marked with ! above.
  </div>
  <?php else: ?>
  <div class="footer-warn" style="background:#d1fae5;border-color:#6ee7b7;color:#065f46">
    All steps completed successfully!
  </div>
  <?php endif; ?>

  <div class="delete-note">
    &#9888; DELETE THIS FILE NOW via cPanel File Manager &rarr; public_html/public/setup.php &rarr; Delete.
    Never leave setup.php on a live server.
  </div>
</div>
</body>
</html>

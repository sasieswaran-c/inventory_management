<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>PHP Error</title>
    <style>
        body { font-family: sans-serif; background: #f8f9fa; color: #333; padding: 20px; }
        h1 { color: #dc3545; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        code { background: #f1f3f5; padding: 2px 6px; border-radius: 4px; font-family: monospace; }
    </style>
</head>
<body>
    <div class="container">
        <h1>A PHP Error was encountered</h1>
        <p><strong>Severity:</strong> <?php echo $severity; ?></p>
        <p><strong>Message:</strong> <?php echo $message; ?></p>
        <p><strong>Filename:</strong> <?php echo $filepath; ?></p>
        <p><strong>Line Number:</strong> <?php echo $line; ?></p>
        <?php if (isset($backtrace)): ?>
        <p><strong>Backtrace:</strong></p>
        <pre><?php echo $backtrace; ?></pre>
        <?php endif; ?>
    </div>
</body>
</html>
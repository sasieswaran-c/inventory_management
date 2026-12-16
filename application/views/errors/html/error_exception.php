<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Error</title>
    <style>
        body { font-family: sans-serif; background: #f8f9fa; color: #333; padding: 20px; }
        h1 { color: #dc3545; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        code { background: #f1f3f5; padding: 2px 6px; border-radius: 4px; font-family: monospace; }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo isset($heading) ? $heading : 'Error'; ?></h1>
        <?php echo isset($message) ? $message : 'An error occurred.'; ?>
    </div>
</body>
</html>
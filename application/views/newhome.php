<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo isset($title) ? $title : 'Test Homepage'; ?></title>
  <style>
    body{font-family:Arial,Helvetica,sans-serif;background:#f6f7fb;color:#222;margin:0;padding:40px}
    .container{max-width:960px;margin:0 auto}
    .card{background:#fff;border:1px solid #e1e4ea;border-radius:6px;padding:20px}
    .btn{display:inline-block;padding:8px 12px;background:#007bff;color:#fff;text-decoration:none;border-radius:4px}
  </style>
</head>
<body>
  <div class="container">
    <h1><?php echo isset($title) ? $title : 'Test Homepage'; ?></h1>
    <p>This is a test page for building the new homepage. Edit <strong>application/views/newhome.php</strong> to design your page.</p>

    <div class="card">
      <h2>Sample section</h2>
      <p>Replace this placeholder with your homepage content.</p>
      <p><a class="btn" href="index.php">Back to site</a></p>
    </div>
  </div>
</body>
</html>

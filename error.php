<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Error Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
  <div class="text-center p-4 shadow-sm rounded bg-white">
    <img src="images/logo.png" alt="Company Logo" width="100" class="mb-3">
    <h3 class="mb-0"></h3>
    <div class="mt-3">
      <i class="fas fa-exclamation-triangle fa-3x text-warning mb-3"></i>
      <h4>Error</h4>
      <p class="text-danger">
        <?php echo htmlspecialchars(isset($_GET['msg']) ? $_GET['msg'] : 'Something went wrong!'); ?>
      </p>
      <a href="index" class="btn btn-primary mt-2">
        <i class="fas fa-home"></i> Go Back Home
      </a>
    </div>
  </div>
</body>
</html>

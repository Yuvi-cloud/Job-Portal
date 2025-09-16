<?php include 'db.php'; ?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Job Portal</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body{background:#f6f7fb}
    .hero{background:linear-gradient(90deg,#111827,#0b1220);color:#fff;padding:40px;border-radius:8px;margin-top:20px}
    .card-job{transition:transform .15s}
    .card-job:hover{transform:translateY(-6px);box-shadow:0 8px 30px rgba(2,6,23,0.12)}
  </style>
</head>
<body>
<div class="container">
  <header class="d-flex justify-content-between align-items-center py-3">
    <h2 class="h4">Job Portal</h2>
    <div>
      <a class="btn btn-outline-primary btn-sm" href="post_job.php">Post a Job</a>
      <a class="btn btn-outline-secondary btn-sm" href="admin_applications.php">View Applications</a>
    </div>
  </header>

  <div class="hero p-4">
    <h1 class="h3">Find your next opportunity</h1>
    <p class="mb-0">Browse latest jobs posted by employers. Apply with your resume — quick and easy.</p>
  </div>

  <section class="mt-4">
    <h5>Latest Jobs</h5>
    <div class="row">
    <?php
      $res = $conn->query("SELECT * FROM jobs ORDER BY created_at DESC LIMIT 12");
      while($job = $res->fetch_assoc()):
    ?>
      <div class="col-md-4 mt-3">
        <div class="card card-job">
          <div class="card-body">
            <h5 class="card-title"><?=htmlspecialchars($job['title'])?></h5>
            <p class="text-muted small mb-1"><?=htmlspecialchars($job['company'])?> • <?=htmlspecialchars($job['location'])?></p>
            <p class="mb-2"><?=htmlspecialchars(substr($job['description'],0,120))?>...</p>
            <a href="job.php?id=<?=$job['id']?>" class="btn btn-sm btn-primary">View & Apply</a>
          </div>
        </div>
      </div>
    <?php endwhile; ?>
    </div>
  </section>
</div>
</body>
</html>

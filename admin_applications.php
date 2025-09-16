<?php include 'db.php'; ?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Applications</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4">
  <a href="index.php" class="btn btn-link">&larr; Back</a>
  <h3>Applications</h3>
  <table class="table table-striped">
    <thead><tr><th>#</th><th>Job</th><th>Name</th><th>Email</th><th>Resume</th><th>Applied At</th></tr></thead>
    <tbody>
    <?php
      $res = $conn->query("SELECT a.*, j.title FROM applications a LEFT JOIN jobs j ON j.id=a.job_id ORDER BY a.applied_at DESC");
      while($r = $res->fetch_assoc()):
    ?>
      <tr>
        <td><?=$r['id']?></td>
        <td><?=htmlspecialchars($r['title'])?></td>
        <td><?=htmlspecialchars($r['name'])?></td>
        <td><?=htmlspecialchars($r['email'])?></td>
        <td><?php if($r['resume_path']): ?><a href="uploads/<?=htmlspecialchars($r['resume_path'])?>" target="_blank">Download</a><?php endif; ?></td>
        <td><?=$r['applied_at']?></td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div></body></html>

<?php include 'db.php';
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $title = $conn->real_escape_string($_POST['title']);
  $company = $conn->real_escape_string($_POST['company']);
  $location = $conn->real_escape_string($_POST['location']);
  $desc = $conn->real_escape_string($_POST['description']);
  $stmt = $conn->prepare("INSERT INTO jobs (title,company,location,description,created_at) VALUES (?, ?, ?, ?, NOW())");
  $stmt->bind_param('ssss',$title,$company,$location,$desc);
  if($stmt->execute()) $msg='Job posted successfully';
  else $msg='Failed to post';
}
?>
<!doctype html>
<html><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Post Job</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head><body>
<div class="container py-4">
  <a href="index.php" class="btn btn-link">&larr; Back</a>
  <h3>Post a Job</h3>
  <?php if($msg): ?><div class="alert alert-info"><?=$msg?></div><?php endif; ?>
  <form method="post">
    <div class="mb-3"><label class="form-label">Job Title</label><input name="title" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Company</label><input name="company" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Location</label><input name="location" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Description</label><textarea name="description" class="form-control" rows="6" required></textarea></div>
    <button class="btn btn-primary">Post Job</button>
  </form>
</div>
</body></html>

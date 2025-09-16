<?php include 'db.php';
$id = intval($_GET['id'] ?? 0);
$res = $conn->query("SELECT * FROM jobs WHERE id={$id}");
$job = $res->fetch_assoc();
if(!$job) { header('Location: index.php'); exit;}
$msg='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  // handle resume upload
  if(isset($_FILES['resume']) && $_FILES['resume']['error']===0){
    $u = $_FILES['resume'];
    $ext = pathinfo($u['name'], PATHINFO_EXTENSION);
    $destDir = 'uploads';
    if(!is_dir($destDir)) mkdir($destDir,0755,true);
    $fn = uniqid('resume_').'.'.($ext?:'pdf');
    move_uploaded_file($u['tmp_name'], $destDir.'/'.$fn);
    $stmt = $conn->prepare("INSERT INTO applications (job_id,name,email,resume_path,applied_at) VALUES (?,?,?,?,NOW())");
    $stmt->bind_param('isss',$id,$_POST['name'],$_POST['email'],$fn);
    $stmt->execute();
    $msg='Application submitted successfully';
  } else { $msg='Please upload resume (PDF/DOC)'; }
}
?>
<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?=htmlspecialchars($job['title'])?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4">
  <a href="index.php" class="btn btn-link">&larr; Back</a>
  <h2><?=htmlspecialchars($job['title'])?></h2>
  <p class="text-muted"><?=$job['company']?> • <?=$job['location']?></p>
  <p><?=$job['description']?></p>
  <?php if($msg): ?><div class="alert alert-success"><?=$msg?></div><?php endif; ?>
  <hr>
  <h5>Apply for this job</h5>
  <form method="post" enctype="multipart/form-data">
    <div class="mb-3"><label class="form-label">Full name</label><input name="name" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Resume (PDF/DOC)</label><input name="resume" type="file" class="form-control" accept=".pdf,.doc,.docx" required></div>
    <button class="btn btn-success">Submit Application</button>
  </form>
</div></body></html>

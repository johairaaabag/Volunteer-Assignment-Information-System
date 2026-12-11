<?php
require_once 'config.php';
$id=valid_id($_GET['id'] ?? $_POST['id'] ?? null); if($id===null){http_response_code(400);exit('Invalid assignment ID.');}
$assignment=find_assignment($pdo,$id); if(!$assignment){http_response_code(404);exit('Assignment not found.');}
if($_SERVER['REQUEST_METHOD']==='POST') { if(($_POST['confirm'] ?? '')!=='yes'){redirect('index.php');} $stmt=$pdo->prepare('DELETE FROM assignments WHERE id=:id');$stmt->execute(['id'=>$id]);set_flash('Assignment deleted successfully.');redirect('index.php'); }
render_header($pdo);
?>
<section class="panel-card"><div class="panel-header"><h2 class="panel-title">Confirm Assignment Deletion</h2></div><div class="confirm-panel"><p class="confirm-lead">Are you sure you want to delete this assignment? This action cannot be undone.</p><div class="confirm-summary"><div class="confirm-box-item"><span class="detail-key">Volunteer</span><strong><?= h($assignment['volunteer_name']) ?></strong></div><div class="confirm-box-item"><span class="detail-key">Assignment</span><strong><?= h($assignment['assignment_name']) ?></strong></div></div><form method="post" action="delete.php" class="form-footer"><input type="hidden" name="id" value="<?= h($id) ?>"><input type="hidden" name="confirm" value="yes"><button class="btn btn-danger-glow" type="submit">Yes, Delete Assignment</button><a class="btn" href="view.php?id=<?= h($id) ?>">Cancel</a></form></div></section>
<?php render_footer(); ?>

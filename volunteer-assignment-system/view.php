<?php
require_once 'config.php';
$id=valid_id($_GET['id'] ?? null); if($id===null){http_response_code(400);exit('Invalid assignment ID.');}
$assignment=find_assignment($pdo,$id); if(!$assignment){http_response_code(404);exit('Assignment not found.');}
render_header($pdo);
?>
<section class="panel-card"><div class="panel-header"><h2 class="panel-title">Assignment Details</h2><span class="id-pill">Record #<?= h($assignment['id']) ?></span></div><div class="detail-grid">
<div class="detail-item"><span class="detail-key">Volunteer Number</span><span class="detail-val"><?= h($assignment['volunteer_number']) ?></span></div>
<div class="detail-item"><span class="detail-key">Volunteer Name</span><span class="detail-val"><?= h($assignment['volunteer_name']) ?></span></div>
<div class="detail-item"><span class="detail-key">Assignment Name</span><span class="detail-val"><?= h($assignment['assignment_name']) ?></span></div>
<div class="detail-item"><span class="detail-key">Service Period</span><span class="detail-val"><?= h($assignment['service_period']) ?></span></div>
<div class="detail-item full-span"><span class="detail-key">Status</span><span class="status-chip <?= $assignment['status']==='Assigned'?'status-assigned':'status-released' ?>"><?= h($assignment['status']) ?></span></div></div>
<div class="form-footer"><a class="btn" href="index.php">Back to Assignments</a><a class="btn btn-primary" href="edit.php?id=<?= h($id) ?>">Edit Assignment</a></div></section>
<?php render_footer(); ?>

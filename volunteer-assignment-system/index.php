<?php
require_once 'config.php';
$stmt = $pdo->query('SELECT id, volunteer_number, volunteer_name, assignment_name, service_period, status FROM assignments ORDER BY id DESC');
$assignments = $stmt->fetchAll();
render_header($pdo, 'list');
?>
<section class="panel-card"><div class="panel-header"><h2 class="panel-title">Volunteer Assignment Records</h2></div>
<?php if (!$assignments): ?><div class="empty-state">No assignment records yet. Select “Add Assignment” to create the first record.</div><?php else: ?>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Volunteer Number</th><th>Volunteer Name</th><th>Assignment</th><th>Service Period</th><th>Status</th><th>Actions</th></tr></thead><tbody>
<?php foreach ($assignments as $row): ?><tr><td><span class="id-pill">#<?= h($row['id']) ?></span></td><td><?= h($row['volunteer_number']) ?></td><td><?= h($row['volunteer_name']) ?></td><td><?= h($row['assignment_name']) ?></td><td><?= h($row['service_period']) ?></td><td><span class="status-chip <?= $row['status']==='Assigned'?'status-assigned':'status-released' ?>"><?= h($row['status']) ?></span></td><td class="actions-cell"><a class="btn btn-sm" href="view.php?id=<?= h($row['id']) ?>">View</a><a class="btn btn-sm" href="edit.php?id=<?= h($row['id']) ?>">Edit</a><a class="btn btn-sm btn-danger-glow" href="delete.php?id=<?= h($row['id']) ?>">Delete</a></td></tr><?php endforeach; ?>
</tbody></table></div><?php endif; ?></section>
<?php render_footer(); ?>

<?php
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/db.php';
require_role('builder');
$uid = current_user()['id'];
$projects = $pdo->prepare('SELECT * FROM projects WHERE builder_id = ? ORDER BY id DESC');
$projects->execute([$uid]);
$projects = $projects->fetchAll();
$proj_count = count($projects);
?>
<?php require_once __DIR__.'/../inc/header.php'; ?>

<div class="container dashboard">
  <div class="dashboard-header">
    <h1>👷 Builder Dashboard</h1>
    <p>Welcome back, <?php echo esc(current_user()['name']); ?>!</p>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="label">Assigned Projects</div>
      <div class="value"><?php echo $proj_count; ?></div>
    </div>
    <div class="stat-card">
      <div class="label">Average Progress</div>
      <div class="value"><?php 
        if($proj_count > 0) {
          $avg = $pdo->prepare('SELECT AVG(progress) as avg_progress FROM projects WHERE builder_id = ?');
          $avg->execute([$uid]);
          $result = $avg->fetch();
          echo round($result['avg_progress']) . '%';
        } else {
          echo '—';
        }
      ?></div>
    </div>
  </div>

  <!-- ASSIGNED PROJECTS -->
  <div class="section">
    <h2>🏗️ Your Assigned Projects</h2>
    <?php if(empty($projects)): ?>
      <p style="color:var(--muted);text-align:center;padding:32px">No projects assigned yet. Contact your admin.</p>
    <?php else: ?>
      <div class="projects-grid">
        <?php foreach($projects as $p): ?>
          <div class="project-card">
            <h3><?php echo esc($p['name']); ?></h3>
            <p>📍 <?php echo esc($p['location']); ?></p>
            
            <div class="progress-container">
              <div class="progress-label">
                <strong>Progress</strong>
                <span class="value"><?php echo (int)$p['progress']; ?>%</span>
              </div>
              <div class="progress"><div style="width:<?php echo (int)$p['progress']; ?>%"></div></div>
            </div>

            <div style="margin-top:12px;padding-top:12px;border-top:1px solid var(--border);font-size:13px">
              <p style="margin:6px 0"><strong>Status:</strong> <span class="badge badge-<?php echo strtolower($p['status']); ?>"><?php echo esc($p['status']); ?></span></p>
              <p style="margin:6px 0"><strong>Timeline:</strong> <?php echo $p['start_date'] ? date('M d', strtotime($p['start_date'])) : '—'; ?> to <?php echo $p['end_date'] ? date('M d, Y', strtotime($p['end_date'])) : '—'; ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- QUICK INFO -->
  <div class="section">
    <h2>ℹ️ Quick Tips</h2>
    <ul style="color:var(--muted)">
      <li>Update project progress regularly</li>
      <li>Upload site images and documents</li>
      <li>Keep team members informed of changes</li>
      <li>Report any delays or concerns immediately</li>
    </ul>
  </div>
</div>

<?php require_once __DIR__.'/../inc/footer.php'; ?>

<?php
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/db.php';
require_role('contractor');
$uid = current_user()['id'];
// contractors see all projects, could be extended to show only assigned ones
$projects = $pdo->query('SELECT * FROM projects WHERE status != "deleted" ORDER BY progress DESC LIMIT 20')->fetchAll();
$proj_count = count($projects);
?>
<?php require_once __DIR__.'/../inc/header.php'; ?>

<div class="container dashboard">
  <div class="dashboard-header">
    <h1>🔧 Contractor Dashboard</h1>
    <p>Welcome back, <?php echo esc(current_user()['name']); ?>!</p>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="label">Active Sites</div>
      <div class="value"><?php 
        $count = $pdo->query('SELECT COUNT(*) as cnt FROM projects WHERE status = "Ongoing"')->fetch();
        echo $count['cnt'] ?? 0;
      ?></div>
    </div>
    <div class="stat-card">
      <div class="label">Completed Works</div>
      <div class="value"><?php 
        $count = $pdo->query('SELECT COUNT(*) as cnt FROM projects WHERE status = "Completed"')->fetch();
        echo $count['cnt'] ?? 0;
      ?></div>
    </div>
  </div>

  <!-- AVAILABLE WORKS -->
  <div class="section">
    <h2>🏗️ Available Projects & Works</h2>
    <?php if(empty($projects)): ?>
      <p style="color:var(--muted);text-align:center;padding:32px">No projects available at the moment.</p>
    <?php else: ?>
      <div class="projects-grid">
        <?php foreach($projects as $p): ?>
          <div class="project-card">
            <h3><?php echo esc($p['name']); ?></h3>
            <p>📍 <?php echo esc($p['location']); ?></p>
            
            <div class="progress-container">
              <div class="progress-label">
                <strong>Site Progress</strong>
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
    <h2>📋 Your Responsibilities</h2>
    <div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(200px,1fr))">
      <div class="card">
        <h3>✅ Complete Tasks</h3>
        <p>Work on assigned sections with quality and precision</p>
      </div>
      <div class="card">
        <h3>📸 Document Work</h3>
        <p>Upload photos and progress updates regularly</p>
      </div>
      <div class="card">
        <h3>⏰ Meet Deadlines</h3>
        <p>Complete work on schedule and notify team</p>
      </div>
      <div class="card">
        <h3>💬 Communicate</h3>
        <p>Report issues and coordinate with team members</p>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__.'/../inc/footer.php'; ?>

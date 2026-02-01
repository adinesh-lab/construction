<?php
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/db.php';
require_role('admin');
// fetch enquiries and projects
$enq = $pdo->query('SELECT * FROM enquiries ORDER BY created_at DESC LIMIT 50')->fetchAll();
$projects = $pdo->query('SELECT p.*, u.name as builder_name FROM projects p LEFT JOIN users u ON p.builder_id=u.id ORDER BY p.id DESC')->fetchAll();
$enq_count = count($enq);
$proj_count = count($projects);
?>
<?php require_once __DIR__.'/../inc/header.php'; ?>

<div class="container dashboard">
  <div class="dashboard-header">
    <h1>📊 Admin Dashboard</h1>
    <p>Manage projects, enquiries, and team members</p>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="label">Total Enquiries</div>
      <div class="value"><?php echo $enq_count; ?></div>
    </div>
    <div class="stat-card">
      <div class="label">Total Projects</div>
      <div class="value"><?php echo $proj_count; ?></div>
    </div>
    <div class="stat-card">
      <div class="label">Quick Action</div>
      <a class="btn btn-small" href="/construction/admin/projects.php">Manage Projects →</a>
    </div>
  </div>

  <!-- ENQUIRIES SECTION -->
  <div class="section">
    <h2>📨 Latest Enquiries</h2>
    <?php if(empty($enq)): ?>
      <p style="color:var(--muted);text-align:center">No enquiries yet</p>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Message</th>
              <th>Status</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($enq as $e): ?>
              <tr>
                <td><strong>#<?php echo (int)$e['id']; ?></strong></td>
                <td><?php echo esc($e['name']); ?></td>
                <td><?php echo esc($e['email']); ?></td>
                <td><?php echo esc($e['phone'] ?? '—'); ?></td>
                <td><?php echo substr(esc($e['message']), 0, 40) . '...'; ?></td>
                <td><span class="badge badge-new"><?php echo esc($e['status']); ?></span></td>
                <td><?php echo date('M d, Y', strtotime($e['created_at'])); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- PROJECTS SECTION -->
  <div class="section">
    <div class="section-header">
      <h2>🏗️ Active Projects</h2>
      <a class="btn" href="/construction/admin/projects.php">+ Add Project</a>
    </div>
    <?php if(empty($projects)): ?>
      <p style="color:var(--muted);text-align:center">No projects yet. <a href="/construction/admin/projects.php">Create one</a></p>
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
            <small style="color:var(--muted)">
              Builder: <strong><?php echo esc($p['builder_name'] ?? '—'); ?></strong><br>
              Status: <span class="badge badge-<?php echo strtolower($p['status']); ?>"><?php echo esc($p['status']); ?></span>
            </small>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__.'/../inc/footer.php'; ?>


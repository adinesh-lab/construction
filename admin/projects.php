<?php
require_once __DIR__.'/../inc/auth.php';
require_once __DIR__.'/../inc/db.php';
require_role('admin');

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action']) && $_POST['action']==='add'){
    $name = $_POST['name']; $location = $_POST['location']; $start_date = $_POST['start_date']; $end_date = $_POST['end_date']; $builder = $_POST['builder']?:null;
    $stmt = $pdo->prepare('INSERT INTO projects (name,location,start_date,end_date,builder_id,progress,status,created_at) VALUES (?,?,?,?,?,?,?,NOW())');
    $stmt->execute([$name,$location,$start_date,$end_date,$builder,0,'Ongoing']);
    $success = 'Project created successfully!';
}

$builders = $pdo->query("SELECT id,name FROM users WHERE role='builder'")->fetchAll();
$projects = $pdo->query('SELECT p.*, u.name as builder_name FROM projects p LEFT JOIN users u ON p.builder_id=u.id ORDER BY p.id DESC')->fetchAll();
?>
<?php require_once __DIR__.'/../inc/header.php'; ?>

<div class="container dashboard">
  <div class="dashboard-header">
    <h1>🏗️ Manage Projects</h1>
    <p>Create and manage construction projects</p>
  </div>

  <?php if(!empty($success)): ?>
    <div class="alert alert.success"><?php echo $success; ?></div>
  <?php endif; ?>

  <!-- ADD PROJECT FORM -->
  <div class="section">
    <h2>➕ Add New Project</h2>
    <form method="post" style="max-width:500px">
      <input type="hidden" name="action" value="add">
      
      <label>Project Name *</label>
      <input type="text" name="name" required>
      
      <label>Location *</label>
      <input type="text" name="location" required>
      
      <label>Start Date</label>
      <input type="date" name="start_date">
      
      <label>Expected End Date</label>
      <input type="date" name="end_date">
      
      <label>Assign Builder</label>
      <select name="builder">
        <option value="">-- No Assignment --</option>
        <?php foreach($builders as $b): ?>
        <option value="<?php echo (int)$b['id']; ?>"><?php echo esc($b['name']); ?></option>
        <?php endforeach; ?>
      </select>
      
      <button class="btn btn-block" type="submit">Create Project</button>
    </form>
  </div>

  <!-- PROJECTS LIST -->
  <div class="section">
    <h2>📋 Existing Projects (<?php echo count($projects); ?>)</h2>
    <?php if(empty($projects)): ?>
      <p style="color:var(--muted);text-align:center;padding:32px">No projects yet. Create one using the form above.</p>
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
              <p style="margin:6px 0"><strong>Builder:</strong> <?php echo esc($p['builder_name'] ?? 'Not assigned'); ?></p>
              <p style="margin:6px 0"><strong>Status:</strong> <span class="badge badge-<?php echo strtolower($p['status']); ?>"><?php echo esc($p['status']); ?></span></p>
              <p style="margin:6px 0"><strong>Dates:</strong> <?php echo $p['start_date'] ? date('M d, Y', strtotime($p['start_date'])) : '—'; ?> to <?php echo $p['end_date'] ? date('M d, Y', strtotime($p['end_date'])) : '—'; ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require_once __DIR__.'/../inc/footer.php'; ?>


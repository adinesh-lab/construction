<?php
/**
 * Sample Data Insertion Script
 * Run once to populate database with more realistic sample content
 * Access: http://localhost/construction/populate-data.php
 */

require_once __DIR__.'/inc/db.php';

$message = '';
$error = '';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    try {
        // Clear existing sample data
        $pdo->query('DELETE FROM project_updates');
        $pdo->query('DELETE FROM consultations');
        $pdo->query('DELETE FROM enquiries');
        $pdo->query('DELETE FROM projects');
        
        // Insert projects
        $projects = [
            ['Sunrise Residency Complex', 'Karamadai, Coimbatore', '2025-01-10', '2025-12-31', 35, 'Ongoing'],
            ['Lakeview Luxury Villas', 'Near Coimbatore Lake', '2024-05-01', '2025-06-30', 78, 'Ongoing'],
            ['Green Homes Apartments', 'Nehru Nagar, Karamadai', '2023-03-01', '2024-09-30', 100, 'Completed'],
            ['AK Premier Tower - Phase 1', 'IT Park, Coimbatore', '2024-09-15', '2026-03-15', 42, 'Ongoing'],
            ['Aranya Residential Plot', 'Saravanampatty, Coimbatore', '2024-11-01', '2025-08-31', 18, 'Ongoing'],
            ['Royal Villas Gated Community', 'Karamadai Highway', '2023-07-20', '2024-12-15', 95, 'Completed'],
            ['AK Square Shopping Mall', 'City Center, Coimbatore', '2024-08-01', '2025-11-30', 55, 'Ongoing'],
            ['Heritage Bungalows', 'Sulur, Coimbatore', '2025-02-01', '2026-01-31', 8, 'Ongoing'],
        ];
        
        foreach($projects as $p){
            $stmt = $pdo->prepare('INSERT INTO projects (name,location,start_date,end_date,progress,status,created_at) VALUES (?,?,?,?,?,?,NOW())');
            $stmt->execute($p);
        }
        
        // Insert enquiries
        $enquiries = [
            ['Rajesh Kumar', 'rajesh.kumar@email.com', '9876543210', 'Looking for a 3BHK apartment in Coimbatore. Need premium finishing.', 'new'],
            ['Priya Sharma', 'priya.sharma@email.com', '9765432109', 'Interested in luxury villas with landscaping. Need consultation.', 'new'],
            ['Vikram Reddy', 'vikram.reddy@email.com', '9654321098', 'Commercial space needed for office. What are available options?', 'pending'],
            ['Anita Singh', 'anita.singh@email.com', '9543210987', 'Need interior design consultation for my new home.', 'new'],
            ['Arjun Patel', 'arjun.patel@email.com', '9432109876', 'Plot purchase inquiry. Looking for investment property.', 'new'],
            ['Sneha Gupta', 'sneha.gupta@email.com', '9321098765', 'Interested in booking a villa. Can you send details?', 'pending'],
            ['Rohan Tiwari', 'rohan.tiwari@email.com', '9210987654', 'Civil work needed for renovation. Need quote.', 'new'],
            ['Deepa Desai', 'deepa.desai@email.com', '9109876543', 'Looking for consultation on construction timeline and budget.', 'new'),
        ];
        
        foreach($enquiries as $e){
            $stmt = $pdo->prepare('INSERT INTO enquiries (name,email,phone,message,status,created_at) VALUES (?,?,?,?,?,NOW())');
            $stmt->execute($e);
        }
        
        $message = '✅ Sample data inserted successfully! ' . count($projects) . ' projects and ' . count($enquiries) . ' enquiries added.';
    } catch(Exception $e){
        $error = '❌ Error: ' . $e->getMessage();
    }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Populate Sample Data - AK Builders</title>
  <link rel="stylesheet" href="/construction/assets/css/style.css">
</head>
<body style="background:var(--light-bg)">
<div class="container" style="max-width:500px;margin-top:60px">
  <div class="section" style="text-align:center">
    <h1>📊 Populate Sample Data</h1>
    <p style="color:var(--muted)">Add realistic sample projects and enquiries to the database</p>
    
    <?php if($message): ?>
      <div class="alert" style="background:#d4edda;border-left-color:var(--success);color:#155724">
        <?php echo $message; ?>
      </div>
    <?php endif; ?>
    
    <?php if($error): ?>
      <div class="alert" style="background:#f8d7da;border-left-color:var(--danger);color:#721c24">
        <?php echo $error; ?>
      </div>
    <?php endif; ?>
    
    <form method="post">
      <button class="btn btn-block" type="submit">Insert Sample Data</button>
    </form>
    
    <p style="margin-top:24px;color:var(--muted);font-size:14px">
      This will:<br>
      ✓ Clear existing sample data<br>
      ✓ Add 8 realistic projects<br>
      ✓ Add 8 customer enquiries<br>
      ✓ Ready for testing
    </p>
    
    <a href="/construction" style="display:block;margin-top:24px;color:var(--accent);text-decoration:none">← Back to Home</a>
  </div>
</div>
</body>
</html>

<?php require_once __DIR__.'/inc/header.php';
require_once __DIR__.'/inc/db.php';
// fetch projects
$stmt = $pdo->query("SELECT id,name,location,progress,status FROM projects WHERE status!='deleted' ORDER BY id DESC LIMIT 6");
$projects = $stmt->fetchAll();
?>

<section class="hero">
  <div class="container hero-inner">
    <div class="hero-text">
      <div class="company-logo">
        <span class="logo-text">AK</span>
      </div>
      <h1>AK Builders — Building Better Lives in Coimbatore</h1>
      <p class="tag">Smart Construction Site Information & Monitoring System</p>
      <p class="hero-description">Delivering premium residential and commercial construction with transparency and quality since 1994</p>
      <p style="margin-top:24px"><a class="btn" href="contact.php">📞 Enquire Now</a></p>
    </div>
    <div class="hero-graphic">
      <div class="hero-stat">
        <div class="stat-number">8+</div>
        <div class="stat-label">Active Projects</div>
      </div>
      <div class="hero-stat">
        <div class="stat-number">500+</div>
        <div class="stat-label">Happy Families</div>
      </div>
      <div class="hero-stat">
        <div class="stat-number">30+</div>
        <div class="stat-label">Years Experience</div>
      </div>
    </div>
  </div>
</section>

<section class="container intro">
  <h2>About AK Builders</h2>
  <p>AK Builders is a premium construction company in Karamadai, Coimbatore with decades of experience delivering quality residential and commercial projects. We specialize in modern design, robust construction, and transparent project monitoring.</p>
  <div class="features-grid">
    <div class="feature-box">
      <span class="feature-icon">🏗️</span>
      <h3>Quality Construction</h3>
      <p>Durable, safe, and modern building standards</p>
    </div>
    <div class="feature-box">
      <span class="feature-icon">🎨</span>
      <h3>Expert Design</h3>
      <p>Creative interiors and functional layouts</p>
    </div>
    <div class="feature-box">
      <span class="feature-icon">📊</span>
      <h3>Transparent Monitoring</h3>
      <p>Real-time project progress tracking</p>
    </div>
    <div class="feature-box">
      <span class="feature-icon">👥</span>
      <h3>Professional Team</h3>
      <p>Experienced builders and contractors</p>
    </div>
  </div>
</section>

<section class="container services">
  <h2>Our Services</h2>
  <div class="grid">
    <div class="card service-card">
      <div class="service-icon">🏢</div>
      <h3>Builders</h3>
      <p>Residential & commercial construction with premium quality</p>
    </div>
    <div class="card service-card">
      <div class="service-icon">🔧</div>
      <h3>Civil Contractors</h3>
      <p>Structural work, foundations & infrastructure</p>
    </div>
    <div class="card service-card">
      <div class="service-icon">🎨</div>
      <h3>Interior Designers</h3>
      <p>Modern interior design & space optimization</p>
    </div>
    <div class="card service-card">
      <div class="service-icon">💼</div>
      <h3>Consultation</h3>
      <p>Expert advice on construction & design</p>
    </div>
  </div>
</section>

<section class="container projects">
  <h2>Ongoing & Recent Projects</h2>
  <div class="projects-grid">
    <?php foreach($projects as $p): ?>
      <div class="project-card">
        <div class="project-header">
          <h3><?php echo esc($p['name']); ?></h3>
          <span class="badge badge-<?php echo strtolower($p['status']); ?>"><?php echo esc($p['status']); ?></span>
        </div>
        <p class="project-location">📍 <?php echo esc($p['location']); ?></p>
        <div class="progress-container">
          <div class="progress-label">
            <small>Progress</small>
            <strong><?php echo (int)$p['progress']; ?>%</strong>
          </div>
          <div class="progress"><div style="width:<?php echo (int)$p['progress']; ?>%"></div></div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <div style="text-align:center;margin-top:32px">
    <p><a class="btn" href="contact.php">View All Projects & Enquire</a></p>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <h2>Ready to Start Your Project?</h2>
    <p>Contact AK Builders today for consultation and project planning</p>
    <a class="btn btn-large" href="contact.php">Get in Touch</a>
  </div>
</section>

<?php require_once __DIR__.'/inc/footer.php'; ?>

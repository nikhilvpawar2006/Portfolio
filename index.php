<?php
require_once __DIR__ . '/db.php';

// Load all data from DB
$hero    = $pdo->query('SELECT * FROM hero_info LIMIT 1')->fetch();
$about   = $pdo->query('SELECT * FROM about_info LIMIT 1')->fetch();
$contact = $pdo->query('SELECT * FROM contact_info LIMIT 1')->fetch();
$social  = $pdo->query('SELECT * FROM social_links ORDER BY sort_order')->fetchAll();
$edu     = $pdo->query('SELECT * FROM education ORDER BY sort_order')->fetchAll();
$exp     = $pdo->query('SELECT * FROM experience ORDER BY sort_order')->fetchAll();
$projs   = $pdo->query('SELECT * FROM projects ORDER BY sort_order')->fetchAll();
$skillCats = $pdo->query('SELECT * FROM skill_categories ORDER BY sort_order')->fetchAll();
$skills  = $pdo->query('SELECT * FROM skills ORDER BY category_id, sort_order')->fetchAll();
$tools   = $pdo->query('SELECT * FROM tools ORDER BY sort_order')->fetchAll();
$certs   = $pdo->query('SELECT * FROM certifications ORDER BY sort_order')->fetchAll();

function h($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function tags(string $tagStr): string {
    $tags = array_filter(array_map('trim', explode(',', $tagStr)));
    return implode('', array_map(fn($t) => '<span>' . h($t) . '</span>', $tags));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= h($hero['first_name']) ?> <?= h($hero['last_name']) ?> — <?= h($hero['tagline']) ?></title>
<meta name="description" content="<?= h(substr(strip_tags($about['description'] ?? ''), 0, 160)) ?>">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<!-- Top Navigation -->
<nav class="top-nav" id="navbar">
  <a class="nav-brand" href="#home">
    <img src="images/image.png" alt="NP logo" class="nav-logo">
    <span class="nav-name"><?= h($hero['first_name']) ?> <?= h($hero['last_name']) ?></span>
  </a>
  <ul>
    <li><a class="active" href="#home">Home</a></li>
    <li><a href="#about">About</a></li>
    <li><a href="#education">Education</a></li>
    <li><a href="#skills">Skills</a></li>
    <li><a href="#projects">Projects</a></li>
    <li><a href="#experience">Experience</a></li>
    <li><a href="#contact">Contact</a></li>
  </ul>
  <div class="nav-actions">
    <a class="icon-btn admin-link" href="admin/login.php" title="Admin login">
      <i class="fas fa-user-secret"></i>
    </a>
    <button class="icon-btn mode-toggle" title="Toggle light / dark mode">
      <i class="fas fa-moon"></i>
    </button>
  </div>
</nav>

<main class="main-content">
  <div class="fullscreen-icon" onclick="toggleFullScreen()" style="position:fixed;right:20px;bottom:20px;z-index:10;">⛶</div>

  <!-- HOME SECTION -->
  <section id="home" class="hero section">
    <div class="overlay"></div>
    <div class="content">
      <h2><?= h($hero['first_name']) ?></h2>
      <h1><?= h($hero['last_name']) ?></h1>
      <p><?= h($hero['tagline']) ?></p>
      <div class="btns">
        <a href="<?= h($hero['resume_link'] ?: '#') ?>" class="btn">Resume</a>
        <a href="#projects" class="btn">Portfolio</a>
      </div>
    </div>
    <div class="social">
      <?php foreach ($social as $s): ?>
        <a href="<?= h($s['url'] ?: '#') ?>" title="<?= h($s['platform']) ?>">
          <i class="<?= h($s['icon_class']) ?>"></i>
        </a>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ABOUT SECTION -->
  <section id="about" class="about-page section">
    <div class="about-left">
      <h1>ABOUT</h1>
      <span class="about-email"><?= h($about['email']) ?></span>
      <p class="about-description">
        <?= nl2br(h($about['description'])) ?>
      </p>
      <div class="about-address">
        <span><?= h($about['location']) ?></span>
        <p><?= h($about['availability']) ?></p>
      </div>
    </div>
    <div class="about-right">
      <img src="<?= h($about['image_path'] ?: 'images/self.png') ?>" alt="<?= h($hero['first_name'] . ' ' . $hero['last_name']) ?>">
    </div>
  </section>

  <!-- EDUCATION SECTION -->
  <section id="education" class="inner-section section">
    <div class="section-header">
      <h1>EDUCATION</h1>
      <p>My academic background</p>
    </div>
    <div class="timeline">
      <?php foreach ($edu as $e): ?>
      <div class="timeline-item">
        <div class="timeline-dot"></div>
        <div class="timeline-content">
          <div class="timeline-date"><?= h($e['date_range']) ?></div>
          <h3><?= h($e['title']) ?></h3>
          <span class="company"><i class="<?= h($e['icon_class']) ?>"></i> <?= h($e['institution']) ?></span>
          <p><?= h($e['description']) ?></p>
          <div class="tl-tags"><?= tags($e['tags'] ?? '') ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- SKILLS SECTION -->
  <section id="skills" class="inner-section section">
    <div class="section-header">
      <h1>SKILLS</h1>
      <p>Technologies &amp; tools I work with</p>
    </div>
    <div class="skills-grid">
      <?php foreach ($skillCats as $cat):
        $catSkills = array_filter($skills, fn($s) => $s['category_id'] == $cat['id']);
        $catName = strtolower($cat['name']);
      ?>
      <div class="skill-category">
        <h3><i class="<?= h($cat['icon_class']) ?>"></i> <?= h($cat['name']) ?></h3>

        <?php if (stripos($catName, 'tool') !== false): ?>
          <!-- Tools as tag cloud -->
          <div class="tools-tags">
            <?php foreach ($tools as $t): ?><span><?= h($t['name']) ?></span><?php endforeach; ?>
          </div>

        <?php elseif (stripos($catName, 'certif') !== false): ?>
          <!-- Certifications as list -->
          <div class="cert-list">
            <?php foreach ($certs as $c): ?>
              <div class="cert-item"><i class="fas fa-check-circle"></i> <?= h($c['name']) ?></div>
            <?php endforeach; ?>
          </div>

        <?php else: ?>
          <!-- Skill bars -->
          <div class="skill-bars">
            <?php foreach ($catSkills as $sk): ?>
            <div class="skill-item">
              <span><?= h($sk['name']) ?></span>
              <div class="bar"><div class="bar-fill" data-width="<?= (int)$sk['percentage'] ?>%"></div></div>
            </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- PROJECTS SECTION -->
  <section id="projects" class="inner-section section">
    <div class="section-header">
      <h1>PROJECTS</h1>
      <p>Things I've built &amp; broken</p>
    </div>
    <div class="projects-grid">
      <?php foreach ($projs as $p): ?>
      <div class="project-card">
        <div class="project-icon"><i class="<?= h($p['icon_class']) ?>"></i></div>
        <h3><?= h($p['title']) ?></h3>
        <p><?= h($p['description']) ?></p>
        <div class="project-tags"><?= tags($p['tags'] ?? '') ?></div>
        <div class="project-links">
          <?php if (!empty($p['github_url'])): ?>
            <a href="<?= h($p['github_url']) ?>"><i class="fab fa-github"></i> GitHub</a>
          <?php endif; ?>
          <?php if (!empty($p['demo_url'])): ?>
            <a href="<?= h($p['demo_url']) ?>"><i class="fas fa-external-link-alt"></i> Demo</a>
          <?php endif; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- EXPERIENCE SECTION -->
  <section id="experience" class="inner-section section">
    <div class="section-header">
      <h1>EXPERIENCE</h1>
      <p>My professional journey</p>
    </div>
    <div class="timeline">
      <?php foreach ($exp as $e): ?>
      <div class="timeline-item">
        <div class="timeline-dot"></div>
        <div class="timeline-content">
          <div class="timeline-date"><?= h($e['date_range']) ?></div>
          <h3><?= h($e['title']) ?></h3>
          <span class="company"><i class="<?= h($e['icon_class']) ?>"></i> <?= h($e['company']) ?></span>
          <p><?= h($e['description']) ?></p>
          <div class="tl-tags"><?= tags($e['tags'] ?? '') ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- CONTACT SECTION -->
  <section id="contact" class="inner-section section">
    <div class="section-header">
      <h1>CONTACT</h1>
      <p>Get in touch</p>
    </div>
    <div class="contact-wrapper">
      <div class="contact-container-custom">
        <!-- Left Info Box -->
        <div class="contact-info-box">
          <h2>Contact Us</h2>
          <div class="contact-details-list">
            <div class="contact-detail-item">
              <i class="fas fa-location-dot"></i>
              <span><?= $contact['location'] /* allowed HTML like <br> */ ?></span>
            </div>
            <div class="contact-detail-item">
              <i class="fas fa-envelope"></i>
              <span><?= h($contact['email']) ?></span>
            </div>
            <div class="contact-detail-item">
              <i class="fas fa-phone"></i>
              <span><?= h($contact['phone']) ?></span>
            </div>
          </div>
        </div>

        <!-- Right Form Box -->
        <div class="contact-form-box">
          <h2>Get in Touch</h2>
          <p>Feel free to drop me a line below!</p>
          <form class="custom-form" id="contactForm" action="contact_submit.php" method="POST">
            <div class="form-input">
              <input type="text" name="name" placeholder="Your Name" required>
            </div>
            <div class="form-input">
              <input type="email" name="email" placeholder="Your Email" required>
            </div>
            <div class="form-input">
              <textarea name="message" placeholder="Typing your message here....." rows="4" required></textarea>
            </div>
            <button type="submit" class="btn-send" id="contactSubmit">SEND</button>
            <div id="formMsg" style="margin-top:12px;font-size:14px;display:none;"></div>
          </form>
        </div>
      </div>
    </div>
  </section>

  <footer class="footer">
    <p>&copy; 2025 <?= h($hero['first_name'] . ' ' . $hero['last_name']) ?> &nbsp;·&nbsp; <?= h($hero['tagline']) ?></p>
    <div class="footer-social">
      <?php foreach ($social as $s): ?>
        <a href="<?= h($s['url'] ?: '#') ?>"><i class="<?= h($s['icon_class']) ?>"></i></a>
      <?php endforeach; ?>
    </div>
  </footer>
</main>

<script src="javascript/script.js"></script>
<script>
// Contact form AJAX
document.getElementById('contactForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = document.getElementById('contactSubmit');
  const msg = document.getElementById('formMsg');
  btn.disabled = true; btn.textContent = 'Sending...';
  const fd = new FormData(this);
  try {
    const r = await fetch('contact_submit.php', { method:'POST', body: fd });
    const d = await r.json();
    msg.style.display = 'block';
    if (d.success) {
      msg.style.color = '#6dffb0';
      msg.textContent = '✓ Message sent! I\'ll get back to you soon.';
      this.reset();
    } else {
      msg.style.color = '#ff8a8a';
      msg.textContent = '✗ ' + (d.error || 'Something went wrong.');
    }
  } catch(err) {
    msg.style.display = 'block'; msg.style.color = '#ff8a8a';
    msg.textContent = '✗ Network error. Please try again.';
  }
  btn.disabled = false; btn.textContent = 'SEND';
});
</script>
</body>
</html>

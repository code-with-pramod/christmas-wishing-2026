<?php
declare(strict_types=1);
$defaultType = in_array($_GET['type'] ?? 'general', ['general', 'data_deletion', 'report_greeting', 'partnership'], true) ? ($_GET['type'] ?? 'general') : 'general';
$refToken = isset($_GET['ref']) ? preg_replace('/[^A-Za-z0-9]/', '', (string)$_GET['ref']) : '';
$breadcrumbs = [
    ['label' => 'Home', 'url' => site_url('/')],
    ['label' => 'Contact Us', 'url' => site_url('contact-us')],
];
$seoMeta = [
    'title'       => 'Contact Us & Privacy Data Deletion – ' . get_setting('site_name'),
    'description' => 'Contact our team for support, feedback, content reports, or GDPR/DPDP personal data deletion requests.',
    'canonical'   => site_url('contact-us'),
    'breadcrumbs' => $breadcrumbs,
];
require INCLUDES_PATH . '/header.php';
?>
<section class="page-banner">
  <div class="container">
    <?= render_breadcrumbs($breadcrumbs) ?>
    <h1>Contact Us</h1>
    <p>Send us a message, report inappropriate content, or submit a personal data deletion request.</p>
  </div>
</section>

<section class="section">
  <div class="container prose-container">
    <form id="contactForm" action="/api/contact.php" method="post" class="card-form">
      <?= csrf_field() ?>
      <div class="form-row-2">
        <div class="form-group">
          <label for="cName">Your Name *</label>
          <input type="text" id="cName" name="name" required maxlength="120">
        </div>
        <div class="form-group">
          <label for="cEmail">Email Address *</label>
          <input type="email" id="cEmail" name="email" required maxlength="180">
        </div>
      </div>
      <div class="form-group">
        <label for="cType">Request Type</label>
        <select id="cType" name="request_type">
          <option value="general" <?= $defaultType === 'general' ? 'selected' : '' ?>>General Inquiry / Feedback</option>
          <option value="data_deletion" <?= $defaultType === 'data_deletion' ? 'selected' : '' ?>>Privacy / Personal Data Deletion Request</option>
          <option value="report_greeting" <?= $defaultType === 'report_greeting' ? 'selected' : '' ?>>Report Inappropriate Greeting</option>
          <option value="partnership" <?= $defaultType === 'partnership' ? 'selected' : '' ?>>Partnership / Advertising</option>
        </select>
      </div>
      <div class="form-group">
        <label for="cSubject">Subject *</label>
        <input type="text" id="cSubject" name="subject" required maxlength="200" value="<?= $refToken ? 'Report Greeting #' . e($refToken) : '' ?>">
      </div>
      <div class="form-group">
        <label for="cMessage">Message *</label>
        <textarea id="cMessage" name="message" rows="5" required maxlength="3000"></textarea>
      </div>
      <button type="submit" class="btn btn-primary btn-lg">Send Message</button>
      <div id="contactFeedback" class="form-feedback" aria-live="polite"></div>
    </form>
  </div>
</section>
<?php require INCLUDES_PATH . '/footer.php'; ?>

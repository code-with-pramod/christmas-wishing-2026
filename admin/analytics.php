<?php
declare(strict_types=1);
$adminTitle = 'Analytics & Traffic Reports';
require __DIR__ . '/includes/header.php';

$daily = db()->query('SELECT * FROM analytics ORDER BY stat_date DESC LIMIT 30')->fetchAll();
$referrers = db()->query('SELECT referrer_host, COUNT(*) AS visits FROM page_views GROUP BY referrer_host ORDER BY visits DESC LIMIT 15')->fetchAll();
$sharePlatforms = db()->query('SELECT platform, COUNT(*) AS total FROM share_events GROUP BY platform ORDER BY total DESC')->fetchAll();
$slotStats = db()->query('SELECT slot_name, slot_key, impressions_count, is_active FROM ad_slots ORDER BY impressions_count DESC')->fetchAll();
?>
<div class="alert alert-success">
  <strong>Website Analytics vs. Verified Adsterra Earnings:</strong> The metrics below track on-site visitors, page views, greeting shares, and server-side ad slot renders. Verified advertising revenue and CPM earnings must always be checked directly inside your official Adsterra Publisher Dashboard.
</div>

<div class="grid-2">
  <div class="panel">
    <h3>Ad Slot Render Counts</h3>
    <table><thead><tr><th>Slot</th><th>Status</th><th>Slot Renders</th></tr></thead><tbody>
      <?php foreach ($slotStats as $s): ?>
      <tr><td><?= e($s['slot_name']) ?></td><td><span class="badge <?= $s['is_active'] ? 'badge-green' : 'badge-amber' ?>"><?= $s['is_active'] ? 'Active' : 'Off' ?></span></td><td><?= number_format((int)$s['impressions_count']) ?></td></tr>
      <?php endforeach; ?>
    </tbody></table>
  </div>

  <div class="panel">
    <h3>Share Events by Platform</h3>
    <table><thead><tr><th>Platform</th><th>Shares</th></tr></thead><tbody>
      <?php foreach ($sharePlatforms as $sp): ?>
      <tr><td><?= e(ucfirst($sp['platform'])) ?></td><td><?= number_format((int)$sp['total']) ?></td></tr>
      <?php endforeach; if (!$sharePlatforms): ?><tr><td colspan="2">No share events recorded yet.</td></tr><?php endif; ?>
    </tbody></table>
    <h4 style="margin-top:18px;">Top Referral Sources</h4>
    <table><thead><tr><th>Referrer</th><th>Visits</th></tr></thead><tbody>
      <?php foreach ($referrers as $rf): ?>
      <tr><td><?= e((string)$rf['referrer_host']) ?></td><td><?= number_format((int)$rf['visits']) ?></td></tr>
      <?php endforeach; ?>
    </tbody></table>
  </div>
</div>

<div class="panel">
  <h3>Daily Traffic Log (Last 30 Days)</h3>
  <table><thead><tr><th>Date</th><th>Unique Visitors</th><th>Page Views</th><th>Greetings Created</th><th>Shares</th><th>Ad Slot Renders</th></tr></thead><tbody>
    <?php foreach ($daily as $d): ?>
    <tr><td><?= e($d['stat_date']) ?></td><td><?= (int)$d['unique_visitors'] ?></td><td><?= (int)$d['page_views'] ?></td><td><?= (int)$d['greetings_created'] ?></td><td><?= (int)$d['shares_total'] ?></td><td><?= (int)$d['ad_impressions'] ?></td></tr>
    <?php endforeach; if (!$daily): ?><tr><td colspan="6">No daily analytics yet.</td></tr><?php endif; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

<?php
declare(strict_types=1);
$adminTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';

$totals = [
    'visitors'        => (int)db()->query('SELECT COALESCE(SUM(unique_visitors),0) FROM analytics')->fetchColumn(),
    'today_visitors'  => (int)db()->query("SELECT COALESCE(unique_visitors,0) FROM analytics WHERE stat_date = CURDATE()")->fetchColumn(),
    'page_views'      => (int)db()->query('SELECT COALESCE(SUM(page_views),0) FROM analytics')->fetchColumn(),
    'wishes'          => (int)db()->query('SELECT COUNT(*) FROM wishes')->fetchColumn(),
    'images'          => (int)db()->query('SELECT COUNT(*) FROM images')->fetchColumn(),
    'greetings'       => (int)db()->query('SELECT COUNT(*) FROM greetings')->fetchColumn(),
    'greeting_visits' => (int)db()->query('SELECT COALESCE(SUM(views_count),0) FROM greetings')->fetchColumn(),
    'shares'          => (int)db()->query('SELECT COUNT(*) FROM share_events')->fetchColumn(),
];

$dailyChart = db()->query('SELECT stat_date, page_views, unique_visitors FROM analytics ORDER BY stat_date DESC LIMIT 14')->fetchAll();
$dailyChart = array_reverse($dailyChart);
$topPages = db()->query('SELECT page_path, COUNT(*) AS views FROM page_views GROUP BY page_path ORDER BY views DESC LIMIT 10')->fetchAll();
$countries = db()->query('SELECT country_code, COUNT(*) AS views FROM page_views GROUP BY country_code ORDER BY views DESC LIMIT 10')->fetchAll();
$devices = db()->query('SELECT device_type, COUNT(*) AS views FROM page_views GROUP BY device_type ORDER BY views DESC')->fetchAll();
$activities = db()->query('SELECT a.*, u.name AS admin_name FROM activity_logs a LEFT JOIN admin_users u ON u.id = a.admin_id ORDER BY a.id DESC LIMIT 10')->fetchAll();
?>
<div class="kpi-grid">
  <div class="kpi-card"><small>Total Visitors</small><strong><?= number_format($totals['visitors']) ?></strong></div>
  <div class="kpi-card"><small>Today's Visitors</small><strong><?= number_format($totals['today_visitors']) ?></strong></div>
  <div class="kpi-card"><small>Total Page Views</small><strong><?= number_format($totals['page_views']) ?></strong></div>
  <div class="kpi-card"><small>Tracked Shares</small><strong><?= number_format($totals['shares']) ?></strong></div>
  <div class="kpi-card"><small>Wishes &amp; Quotes</small><strong><?= number_format($totals['wishes']) ?></strong></div>
  <div class="kpi-card"><small>Gallery Images</small><strong><?= number_format($totals['images']) ?></strong></div>
  <div class="kpi-card"><small>Generated Greetings</small><strong><?= number_format($totals['greetings']) ?></strong></div>
  <div class="kpi-card"><small>Greeting Page Visits</small><strong><?= number_format($totals['greeting_visits']) ?></strong></div>
</div>

<div class="panel">
  <h2>Traffic Trend (Last 14 Days)</h2>
  <canvas id="trafficChart" width="960" height="220" style="width:100%;max-height:220px;"></canvas>
  <script>
    (function(){
      const data = <?= json_encode($dailyChart) ?>;
      const c = document.getElementById('trafficChart');
      if (!c || !data.length) return;
      const ctx = c.getContext('2d');
      const W = c.width, H = c.height, pad = 34;
      const maxV = Math.max(1, ...data.map(d => Number(d.page_views)));
      ctx.fillStyle = '#F8FAFC'; ctx.fillRect(0, 0, W, H);
      const bw = Math.max(18, (W - pad * 2) / data.length - 10);
      data.forEach((d, i) => {
        const val = Number(d.page_views);
        const h = ((H - pad * 2) * val) / maxV;
        const x = pad + i * ((W - pad * 2) / data.length) + 4;
        const y = H - pad - h;
        ctx.fillStyle = '#C62828';
        ctx.fillRect(x, y, bw, h);
        ctx.fillStyle = '#334155';
        ctx.font = '11px sans-serif';
        ctx.fillText(String(d.stat_date).slice(5), x, H - 12);
        ctx.fillText(String(val), x + 2, y - 5);
      });
    })();
  </script>
</div>

<div class="grid-2">
  <div class="panel">
    <h3>Top 10 Popular Pages</h3>
    <table><thead><tr><th>Page Path</th><th>Views</th></tr></thead><tbody>
      <?php foreach ($topPages as $p): ?>
        <tr><td><?= e($p['page_path']) ?></td><td><?= number_format((int)$p['views']) ?></td></tr>
      <?php endforeach; if (!$topPages): ?><tr><td colspan="2">No traffic recorded yet.</td></tr><?php endif; ?>
    </tbody></table>
  </div>

  <div class="panel">
    <h3>Country &amp; Device Breakdown</h3>
    <table><thead><tr><th>Country</th><th>Views</th></tr></thead><tbody>
      <?php foreach ($countries as $c): ?>
        <tr><td><?= e($c['country_code']) ?></td><td><?= number_format((int)$c['views']) ?></td></tr>
      <?php endforeach; if (!$countries): ?><tr><td colspan="2">No country data yet.</td></tr><?php endif; ?>
    </tbody></table>
    <h4 style="margin-top:16px;">Devices</h4>
    <table><thead><tr><th>Device</th><th>Views</th></tr></thead><tbody>
      <?php foreach ($devices as $dv): ?>
        <tr><td><?= e(ucfirst($dv['device_type'])) ?></td><td><?= number_format((int)$dv['views']) ?></td></tr>
      <?php endforeach; ?>
    </tbody></table>
  </div>
</div>

<div class="panel">
  <h3>Latest Admin Activities</h3>
  <table><thead><tr><th>Time</th><th>Admin</th><th>Action</th><th>Details</th></tr></thead><tbody>
    <?php foreach ($activities as $a): ?>
      <tr><td><?= e($a['created_at']) ?></td><td><?= e($a['admin_name'] ?? 'System') ?></td><td><span class="badge"><?= e($a['action']) ?></span></td><td><?= e($a['details']) ?></td></tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

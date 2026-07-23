<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_once(__DIR__ . '/../lib/pricing.php');
require_login();
if (($_SESSION['role'] ?? '') !== 'admin') {
  http_response_code(403);
  exit('Administrator access is required.');
}
ensure_pricing_schema($pdo);
$rows = $pdo->query("
  SELECT h.*, p.product_name, s.supplier_name, u.username
  FROM supplier_price_history h
  JOIN products p ON p.id=h.product_id
  LEFT JOIN suppliers s ON s.id=h.supplier_id
  LEFT JOIN users u ON u.id=h.changed_by
  ORDER BY h.changed_at DESC, h.id DESC
  LIMIT 500
")->fetchAll();
include '_header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3"><h4 class="mb-0">Supplier Price History</h4><span class="text-muted small">Latest 500 changes</span></div>
<div class="card shadow-sm"><div class="table-responsive"><table class="table table-sm table-striped mb-0">
<thead><tr><th>Date</th><th>Product</th><th>Supplier</th><th class="text-end">Old Cost</th><th class="text-end">New Cost</th><th>Source</th><th>Changed By</th></tr></thead>
<tbody>
<?php if (!$rows): ?><tr><td colspan="7" class="text-muted p-3">No supplier price changes recorded yet.</td></tr><?php endif; ?>
<?php foreach ($rows as $row): ?><tr>
<td><?= htmlspecialchars($row['changed_at']) ?></td><td><?= htmlspecialchars($row['product_name']) ?></td><td><?= htmlspecialchars($row['supplier_name'] ?? '-') ?></td>
<td class="text-end"><?= $row['old_cost'] === null ? '-' : number_format((float)$row['old_cost'], 2) ?></td><td class="text-end"><?= number_format((float)$row['new_cost'], 2) ?></td>
<td><?= htmlspecialchars($row['source']) ?></td><td><?= htmlspecialchars($row['username'] ?? '-') ?></td>
</tr><?php endforeach; ?>
</tbody></table></div></div>
<?php include '_footer.php'; ?>
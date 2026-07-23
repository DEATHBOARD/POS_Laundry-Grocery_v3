<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/auth.php');
require_login();

$invoice = trim((string)($_GET['invoice'] ?? ''));
$auto_print = isset($_GET['auto']) && $_GET['auto'] === '1';
$embed = isset($_GET['embed']) && $_GET['embed'] === '1';
$thermal = !isset($_GET['thermal']) || $_GET['thermal'] === '1';

if ($invoice === '') {
  http_response_code(400);
  echo "Missing invoice.";
  exit;
}

$receipt_cfg = [
  'app_name' => 'DAILY DOSE PHARMACY',
  'receipt_branch' => 'Branch 1',
  'receipt_address_1' => 'SSS Bldg., Veterans Ave., Camino',
  'receipt_address_2' => 'Nuevo, Zamboanga City',
  'receipt_tin' => '0123-863-672-004',
  'receipt_os_prefix' => 'L',
  'receipt_clerk_name' => '',
  'receipt_supplier_title' => 'POS SUPPLIER INFO',
  'receipt_supplier_name' => 'eMergence Systems and Solutions',
  'receipt_supplier_details_1' => 'ACC #: 93A11664898400039925742 | TIN: 116-648-984-0000',
  'receipt_supplier_details_2' => '2/F RGS Copra, Marmoleno Drive',
  'receipt_supplier_details_3' => 'San Jose St., Baliwasan, Zamboanga City',
  'receipt_supplier_contact' => 'Tel#: (062)955-4487',
  'receipt_supplier_email' => 'sales@emergencesystems.com',
];

try {
  $keys = array_keys($receipt_cfg);
  $in = implode(',', array_fill(0, count($keys), '?'));
  $stmt = $pdo->prepare("SELECT name, value FROM app_settings WHERE name IN ($in)");
  $stmt->execute($keys);
  foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $k = (string)($row['name'] ?? '');
    $v = (string)($row['value'] ?? '');
    if (array_key_exists($k, $receipt_cfg) && $v !== '') {
      $receipt_cfg[$k] = $v;
    }
  }
} catch (Throwable $e) {
  // Keep defaults.
}

try {
  $stmt = $pdo->prepare("
    SELECT s.*, u.full_name AS cashier_name, c.full_name AS customer_name
    FROM sales s
    LEFT JOIN users u ON u.id = s.cashier_id
    LEFT JOIN customers c ON c.id = s.customer_id
    WHERE s.invoice_no = ?
    LIMIT 1
  ");
  $stmt->execute([$invoice]);
  $sale = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
  if ((int)($e->errorInfo[1] ?? 0) === 1054) {
    $stmt = $pdo->prepare("
      SELECT s.*, u.full_name AS cashier_name
      FROM sales s
      LEFT JOIN users u ON u.id = s.cashier_id
      WHERE s.invoice_no = ?
      LIMIT 1
    ");
    $stmt->execute([$invoice]);
    $sale = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!empty($sale['customer_id'])) {
      $cstmt = $pdo->prepare("SELECT full_name FROM customers WHERE id=? LIMIT 1");
      $cstmt->execute([(int)$sale['customer_id']]);
      $sale['customer_name'] = (string)($cstmt->fetchColumn() ?: '');
    } else {
      $sale['customer_name'] = '';
    }
  } else {
    throw $e;
  }
}

if (!$sale) {
  http_response_code(404);
  echo "Sale not found for invoice " . htmlspecialchars($invoice);
  exit;
}

$stmt = $pdo->prepare("
  SELECT si.qty, si.sale_unit, si.unit_multiplier, si.pricing_tier, si.unit_price, si.discount, si.line_total, si.vat_amount, p.product_name
  FROM sale_items si
  LEFT JOIN products p ON p.id = si.product_id
  WHERE si.sale_id = ?
  ORDER BY si.id ASC
");
$stmt->execute([(int)$sale['id']]);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$printed_at = date('Y-m-d h:i:sa');

$item_qty_total = 0.0;
foreach ($items as $it) {
  $item_qty_total += (float)$it['qty'];
}
$line_count = count($items);
$vat_amount = (float)$sale['vat_total'];
$total_amount = (float)$sale['grand_total'];
$vatable_sales = max($total_amount - $vat_amount, 0);
$cashier = trim((string)($sale['cashier_name'] ?? ''));
$clerk = trim((string)$receipt_cfg['receipt_clerk_name']);
if ($clerk === '') {
  $clerk = $cashier;
}
function peso($amount): string {
  return '&#8369;' . number_format((float)$amount, 2);
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Receipt <?= htmlspecialchars((string)$sale['invoice_no']) ?></title>
  <style>
    @page { size: 80mm auto; margin: 3mm; }
    body {
      font-family: "Arial Narrow", Arial, sans-serif;
      margin: 0;
      background: <?= $embed ? '#ffffff' : '#f3f4f6' ?>;
      color: #111;
    }
    .receipt-wrap {
      width: <?= $thermal ? '72mm' : '760px' ?>;
      max-width: 100%;
      margin: <?= $embed ? '0 auto' : '10px auto' ?>;
      background: #fff;
      border: <?= $embed ? '0' : '1px solid #d6dbe3' ?>;
      border-radius: <?= $embed ? '0' : '10px' ?>;
      padding: 8px 8px 10px;
      box-sizing: border-box;
    }
    .actions { display: <?= $embed ? 'none' : 'flex' ?>; gap: 10px; margin-bottom: 10px; }
    .btn {
      border: 1px solid #a0a8b7;
      background: #fff;
      border-radius: 6px;
      padding: 7px 11px;
      font-size: 13px;
      cursor: pointer;
    }
    .btn.primary { border-color: #1f8f5a; color: #1f8f5a; font-weight: 700; }
    .center { text-align: center; }
    .title { font-size: 16px; font-weight: 700; letter-spacing: .2px; }
    .sub { font-size: 11px; line-height: 1.35; }
    .line { border-top: 1px solid #222; margin: 8px 0; }
    .row2 {
      display: flex;
      justify-content: space-between;
      font-size: 11px;
      margin: 2px 0;
      gap: 12px;
    }
    .sec-head {
      font-size: 13px;
      font-weight: 700;
      text-align: center;
      margin: 6px 0 5px;
      letter-spacing: .2px;
    }
    .item-name {
      font-size: 12px;
      text-transform: uppercase;
      margin-bottom: 2px;
    }
    .item-line {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      font-size: 12px;
      margin-bottom: 4px;
    }
    .item-head {
      display: grid;
      grid-template-columns: 1fr 1fr 1fr;
      font-size: 10px;
      font-weight: 700;
      margin-bottom: 4px;
      letter-spacing: .3px;
    }
    .item-head > div:nth-child(2) { text-align: center; }
    .item-head > div:nth-child(3) { text-align: right; }
    .item-line > div:nth-child(2) { text-align: center; }
    .item-line > div:nth-child(3) { text-align: right; }
    .item-line > div:nth-child(2), .item-line > div:nth-child(3), .tot-row span:last-child, .tax-row span:last-child { white-space: nowrap; }
    .tot-row, .tax-row, .info-row {
      display: flex;
      justify-content: space-between;
      font-size: 11px;
      margin: 1px 0;
      gap: 10px;
    }
    .tot-row strong { font-size: 13px; }
    .label-strong { font-weight: 700; }
    .dashed { border-top: 1px dashed #666; margin: 7px 0; }
    .thanks { text-align: center; font-size: 12px; margin: 8px 0; }
    .print-datetime { text-align: center; font-size: 10px; margin: 4px 0 0; }
    .small { font-size: 10px; line-height: 1.35; }
    @media print {
      body { background: #fff; }
      .receipt-wrap {
        margin: 0;
        border: 0;
        border-radius: 0;
        padding: 0;
      }
      .actions { display: none !important; }
    }
  </style>
</head>
<body>
  <div class="receipt-wrap">
    <div class="actions">
      <button class="btn primary" onclick="window.print()">Print</button>
      <button class="btn" onclick="window.close()">Close</button>
    </div>

    <div class="center">
      <div class="title">
        <?= htmlspecialchars($receipt_cfg['app_name']) ?>
        <?php if (trim((string)$receipt_cfg['receipt_branch']) !== ''): ?>
          (<?= htmlspecialchars($receipt_cfg['receipt_branch']) ?>)
        <?php endif; ?>
      </div>
      <div class="sub"><?= htmlspecialchars($receipt_cfg['receipt_address_1']) ?></div>
      <div class="sub"><?= htmlspecialchars($receipt_cfg['receipt_address_2']) ?></div>
      <div class="sub">TIN: <?= htmlspecialchars($receipt_cfg['receipt_tin']) ?></div>
    </div>

    <div class="line"></div>
    <div class="sec-head">SALES INVOICE</div>
    <div class="line"></div>
    <div class="item-head">
      <div>QTY</div>
      <div>PRICE</div>
      <div>AMOUNT</div>
    </div>

    <?php foreach ($items as $it): ?>
      <div class="item-name"><?= htmlspecialchars((string)($it['product_name'] ?? 'ITEM')) ?></div>
      <div class="item-line">
        <div><?= number_format((float)$it['qty'] / max(1,(float)($it['unit_multiplier'] ?? 1)), 2) ?> <?= htmlspecialchars(strtolower((string)($it['sale_unit'] ?? 'PIECE'))) ?></div>
        <div>@ <?php echo peso((float)$it['unit_price'] * max(1,(float)($it['unit_multiplier'] ?? 1))); ?><div class="small"><?= htmlspecialchars((string)($it['pricing_tier'] ?? 'RETAIL')) ?></div></div>
        <div><?php echo peso((float)$it['line_total']); ?></div>
      </div>
    <?php endforeach; ?>

    <div class="line"></div>

    <div class="tot-row"><span>TOTAL DISCOUNT:</span><span><?php echo peso($sale['discount_total']); ?></span></div>
    <div class="tot-row"><span class="label-strong">TOTAL AMOUNT:</span><span><strong><?php echo peso($total_amount); ?></strong></span></div>
    <div class="tot-row"><span>CASH TENDERED:</span><span><?php echo peso($sale['amount_paid']); ?></span></div>
    <div class="tot-row"><span class="label-strong">CHANGE:</span><span class="label-strong"><?php echo peso($sale['change_amount']); ?></span></div>

    <div class="line"></div>
    <div class="sec-head">TAX BREAKDOWN</div>
    <div class="line"></div>

    <div class="tax-row"><span>VATABLE SALES:</span><span><?php echo peso($vatable_sales); ?></span></div>
    <div class="tax-row"><span>VAT AMOUNT:</span><span><?php echo peso($vat_amount); ?></span></div>
    <div class="tax-row"><span>NON VATABLE AMT:</span><span>&#8369;0.00</span></div>
    <div class="tax-row"><span>VAT EXEMPT SALE:</span><span>&#8369;0.00</span></div>
    <div class="tax-row"><span>ZERO RATED:</span><span>&#8369;0.00</span></div>

    <div class="line"></div>

    <div class="info-row"><span>No.of items/QTY:</span><span><?= number_format($item_qty_total, 2) ?> item(s)/<?= $line_count ?> line(s)</span></div>
    <div class="info-row"><span>Cashier:</span><span><?= htmlspecialchars($cashier) ?></span></div>
    <?php if (trim((string)($sale['customer_name'] ?? '')) !== ''): ?>
      <div class="info-row"><span>Customer Name:</span><span><?= htmlspecialchars((string)$sale['customer_name']) ?></span></div>
    <?php endif; ?>
    <div class="info-row"><span>Clerk/Sales Person:</span><span><?= htmlspecialchars($clerk) ?></span></div>

    <div class="line"></div>

    <div class="thanks">Thank you. Please Come Again.</div>
    <div class="print-datetime">Printed: <?= htmlspecialchars($printed_at) ?></div>

  </div>

  <?php if ($auto_print): ?>
  <script>
    window.addEventListener("load", function () {
      window.print();
    });
  </script>
  <?php endif; ?>
</body>
</html>

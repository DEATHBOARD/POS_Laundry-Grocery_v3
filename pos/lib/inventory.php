<?php
// FEFO batch selection: earliest expiry first (non-null), then purchase_date, then id
function fefo_pick_batches(PDO $pdo, int $product_id, float $qty_needed): array {
  $stmt = $pdo->prepare("
    SELECT id, qty_on_hand, expiry_date, purchase_date
    FROM inventory_batches
    WHERE product_id = ? AND qty_on_hand > 0
    ORDER BY
      (expiry_date IS NULL) ASC,
      expiry_date ASC,
      (purchase_date IS NULL) ASC,
      purchase_date ASC,
      id ASC
    FOR UPDATE
  ");
  $stmt->execute([$product_id]);
  $rows = $stmt->fetchAll();
  $picked = [];
  $remain = $qty_needed;

  foreach ($rows as $r) {
    if ($remain <= 0) break;
    $take = min($remain, (float)$r['qty_on_hand']);
    if ($take > 0) {
      $picked[] = ['batch_id'=>(int)$r['id'], 'qty'=>$take];
      $remain -= $take;
    }
  }
  if ($remain > 0) {
    $available = max(0.0, $qty_needed - $remain);
    throw new Exception("Insufficient stock for product_id=$product_id required=$qty_needed available=$available");
  }
  return $picked;
}

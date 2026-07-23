<?php

function ensure_pricing_schema(PDO $pdo): void {
  $pdo->exec("
    CREATE TABLE IF NOT EXISTS supplier_price_history (
      id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
      product_id INT(10) UNSIGNED NOT NULL,
      supplier_id INT(10) UNSIGNED DEFAULT NULL,
      old_cost DECIMAL(12,2) DEFAULT NULL,
      new_cost DECIMAL(12,2) NOT NULL,
      source VARCHAR(40) NOT NULL DEFAULT 'PRODUCT',
      reference_id BIGINT UNSIGNED DEFAULT NULL,
      changed_by INT(10) UNSIGNED DEFAULT NULL,
      changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (id),
      KEY idx_price_history_product (product_id),
      KEY idx_price_history_supplier (supplier_id),
      KEY idx_price_history_changed (changed_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
  ");
  $column = $pdo->query("SHOW COLUMNS FROM sale_items LIKE 'cost_price'")->fetch();
  if (!$column) {
    $pdo->exec("ALTER TABLE sale_items ADD COLUMN cost_price DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER unit_price");
  }
}

function record_supplier_price_change(
  PDO $pdo,
  int $productId,
  ?int $supplierId,
  ?float $oldCost,
  float $newCost,
  string $source,
  ?int $referenceId,
  ?int $changedBy
): void {
  if ($oldCost !== null && abs($oldCost - $newCost) < 0.005) return;
  $stmt = $pdo->prepare("
    INSERT INTO supplier_price_history
      (product_id, supplier_id, old_cost, new_cost, source, reference_id, changed_by)
    VALUES (?,?,?,?,?,?,?)
  ");
  $stmt->execute([$productId, $supplierId, $oldCost, $newCost, $source, $referenceId, $changedBy]);
}

function suggested_selling_price(float $cost, float $markupPercent): float {
  return round($cost * (1 + ($markupPercent / 100)), 2);
}
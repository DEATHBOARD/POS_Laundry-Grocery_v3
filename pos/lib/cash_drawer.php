<?php

function drawer_add_column(PDO $pdo, string $column, string $definition): void {
  $stmt = $pdo->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='cashier_shifts' AND column_name=?");
  $stmt->execute([$column]);
  if (!(int)$stmt->fetchColumn()) {
    $pdo->exec("ALTER TABLE cashier_shifts ADD COLUMN " . $column . " " . $definition);
  }
}

function ensure_cash_drawer_schema(PDO $pdo): void {
  $pdo->exec("CREATE TABLE IF NOT EXISTS cash_movements (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    shift_id BIGINT UNSIGNED NOT NULL,
    cashier_id INT UNSIGNED NOT NULL,
    movement_type ENUM('IN','OUT') NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    reason VARCHAR(200) NOT NULL,
    reference_no VARCHAR(100) NULL,
    notes VARCHAR(500) NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY(id),
    KEY idx_cash_movements_shift(shift_id),
    KEY idx_cash_movements_cashier_date(cashier_id,created_at),
    CONSTRAINT fk_cash_movements_shift FOREIGN KEY(shift_id) REFERENCES cashier_shifts(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_cash_movements_cashier FOREIGN KEY(cashier_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT
  ) ENGINE=InnoDB");
  drawer_add_column($pdo, 'cash_sales', 'DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER total_sales');
  drawer_add_column($pdo, 'cash_in_total', 'DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER cash_sales');
  drawer_add_column($pdo, 'cash_out_total', 'DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER cash_in_total');
  drawer_add_column($pdo, 'expected_cash', 'DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER cash_out_total');
  drawer_add_column($pdo, 'variance', 'DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER expected_cash');
}

function drawer_summary(PDO $pdo, array $shift, ?string $endAt = null): array {
  $cashierId = (int)$shift['cashier_id'];
  $openedAt = (string)$shift['opened_at'];
  $endAt = $endAt ?: date('Y-m-d H:i:s');

  $sales = $pdo->prepare("
    SELECT
      COALESCE(SUM(grand_total),0) AS total_sales,
      COALESCE(SUM(CASE
        WHEN payment_method='CASH' THEN grand_total
        WHEN payment_method='MIXED' THEN GREATEST(COALESCE(cash_amount,0)-COALESCE(change_amount,0),0)
        ELSE 0 END),0) AS cash_sales
    FROM sales
    WHERE cashier_id=? AND status='PAID' AND sale_datetime BETWEEN ? AND ?
  ");
  $sales->execute([$cashierId, $openedAt, $endAt]);
  $saleRow = $sales->fetch() ?: [];

  $movements = $pdo->prepare("
    SELECT
      COALESCE(SUM(CASE WHEN movement_type='IN' THEN amount ELSE 0 END),0) AS cash_in,
      COALESCE(SUM(CASE WHEN movement_type='OUT' THEN amount ELSE 0 END),0) AS cash_out
    FROM cash_movements WHERE shift_id=?
  ");
  $movements->execute([(int)$shift['id']]);
  $movementRow = $movements->fetch() ?: [];

  $opening = (float)$shift['opening_cash'];
  $cashSales = (float)($saleRow['cash_sales'] ?? 0);
  $cashIn = (float)($movementRow['cash_in'] ?? 0);
  $cashOut = (float)($movementRow['cash_out'] ?? 0);

  return [
    'total_sales'=>(float)($saleRow['total_sales'] ?? 0),
    'cash_sales'=>$cashSales,
    'cash_in'=>$cashIn,
    'cash_out'=>$cashOut,
    'expected_cash'=>$opening + $cashSales + $cashIn - $cashOut,
  ];
}
<?php
function commerce_add_column(PDO $pdo, string $table, string $column, string $definition): void {
  $stmt=$pdo->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name=? AND column_name=?");
  $stmt->execute([$table,$column]);
  if(!(int)$stmt->fetchColumn())$pdo->exec("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
}
function ensure_commerce_schema(PDO $pdo): void {
  commerce_add_column($pdo,'products','brand','VARCHAR(120) NULL AFTER product_name');
  commerce_add_column($pdo,'products','default_supplier_id','INT UNSIGNED NULL AFTER brand');
  commerce_add_column($pdo,'products','piece_barcode','VARCHAR(60) NULL AFTER barcode');
  commerce_add_column($pdo,'products','pack_barcode','VARCHAR(60) NULL AFTER piece_barcode');
  commerce_add_column($pdo,'products','case_barcode','VARCHAR(60) NULL AFTER pack_barcode');
  $pdo->exec("UPDATE products SET piece_barcode=barcode WHERE piece_barcode IS NULL AND barcode IS NOT NULL");
  commerce_add_column($pdo,'products','piece_price','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER sell_price');
  commerce_add_column($pdo,'products','retail_markup','DECIMAL(8,2) NOT NULL DEFAULT 25.00 AFTER cost_price');
  commerce_add_column($pdo,'products','wholesale_markup','DECIMAL(8,2) NOT NULL DEFAULT 10.00 AFTER wholesale_price');
  commerce_add_column($pdo,'products','discounted_retail_price','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER sell_price');
  commerce_add_column($pdo,'products','case_price','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER wholesale_markup');
  commerce_add_column($pdo,'products','pack_price','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER case_price');
  commerce_add_column($pdo,'products','pieces_per_pack','DECIMAL(12,2) NOT NULL DEFAULT 1.00 AFTER pack_price');
  commerce_add_column($pdo,'products','pieces_per_case','DECIMAL(12,2) NOT NULL DEFAULT 1.00 AFTER pieces_per_pack');
  commerce_add_column($pdo,'products','min_wholesale_qty','DECIMAL(12,2) NOT NULL DEFAULT 12.00 AFTER pieces_per_case');
  commerce_add_column($pdo,'customers','customer_type',"ENUM('WALK_IN','WHOLESALE','RESELLER','SARI_SARI','RESTAURANT','SPECIAL') NOT NULL DEFAULT 'WALK_IN' AFTER full_name");
  commerce_add_column($pdo,'customers','credit_limit','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER birthdate');
  commerce_add_column($pdo,'customers','outstanding_balance','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER credit_limit');
  commerce_add_column($pdo,'customers','price_level',"ENUM('AUTO','RETAIL','WHOLESALE','SPECIAL') NOT NULL DEFAULT 'AUTO' AFTER outstanding_balance");
  commerce_add_column($pdo,'customers','loyalty_points','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER price_level');
  commerce_add_column($pdo,'sales','transaction_type',"ENUM('RETAIL','WHOLESALE','CREDIT') NOT NULL DEFAULT 'RETAIL' AFTER customer_id");
  commerce_add_column($pdo,'sales','due_date','DATE NULL AFTER transaction_type');
  commerce_add_column($pdo,'sales','balance_due','DECIMAL(12,2) NOT NULL DEFAULT 0.00 AFTER amount_paid');
  commerce_add_column($pdo,'sale_items','sale_unit',"ENUM('PIECE','PACK','BOX','CASE') NOT NULL DEFAULT 'PIECE' AFTER qty");
  commerce_add_column($pdo,'sale_items','unit_multiplier','DECIMAL(12,2) NOT NULL DEFAULT 1.00 AFTER sale_unit');
  commerce_add_column($pdo,'sale_items','pricing_tier',"ENUM('RETAIL','DISCOUNTED','WHOLESALE','CASE','MANUAL') NOT NULL DEFAULT 'RETAIL' AFTER unit_multiplier");
  $pdo->exec("CREATE TABLE IF NOT EXISTS customer_payments(id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,customer_id BIGINT UNSIGNED NOT NULL,sale_id BIGINT UNSIGNED NULL,amount DECIMAL(12,2) NOT NULL,payment_method VARCHAR(20) NOT NULL DEFAULT 'CASH',reference_no VARCHAR(100) NULL,notes VARCHAR(255) NULL,paid_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,received_by INT UNSIGNED NULL,PRIMARY KEY(id),KEY idx_cp_customer(customer_id),KEY idx_cp_sale(sale_id),CONSTRAINT fk_cp_customer FOREIGN KEY(customer_id) REFERENCES customers(id) ON DELETE CASCADE,CONSTRAINT fk_cp_sale FOREIGN KEY(sale_id) REFERENCES sales(id) ON DELETE SET NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
}
function commerce_multiplier(array $p,string $unit): float {
  if($unit==='CASE')return max(1,(float)($p['pieces_per_case']??1));
  if($unit==='PACK'||$unit==='BOX')return max(1,(float)($p['pieces_per_pack']??1));
  return 1.0;
}
function commerce_auto_price(array $p,float $pieceQty,string $unit='PIECE',string $priceLevel='AUTO'): array {
  $retail=(float)(($p['piece_price']??0)>0?$p['piece_price']:($p['sell_price']??0));$discounted=(float)($p['discounted_retail_price']??0);$wholesale=(float)($p['wholesale_price']??0);$pack=(float)($p['pack_price']??0);$packQty=max(1,(float)($p['pieces_per_pack']??1));$case=(float)($p['case_price']??0);$caseQty=max(1,(float)($p['pieces_per_case']??1));$minimum=max(1,(float)($p['min_wholesale_qty']??12));
  if($unit==='CASE'&&$case>0)return ['price'=>round($case/$caseQty,2),'tier'=>'CASE'];
  if(($unit==='PACK'||$unit==='BOX')&&$pack>0)return ['price'=>round($pack/$packQty,2),'tier'=>'RETAIL'];
  if($priceLevel==='WHOLESALE'||$pieceQty>=$minimum)return ['price'=>$wholesale>0?$wholesale:$retail,'tier'=>'WHOLESALE'];
  if($priceLevel==='SPECIAL'&&$wholesale>0)return ['price'=>$wholesale,'tier'=>'WHOLESALE'];
  if($pieceQty>=6&&$discounted>0)return ['price'=>$discounted,'tier'=>'DISCOUNTED'];
  return ['price'=>$retail,'tier'=>'RETAIL'];
}
function commerce_find_by_code(PDO $pdo, string $code): ?array {
  $code = trim($code);
  if ($code === '') return null;
  $stmt = $pdo->prepare("
    SELECT p.*,
      CASE
        WHEN p.pack_barcode = ? THEN 'PACK'
        WHEN p.case_barcode = ? THEN 'CASE'
        ELSE 'PIECE'
      END AS _scan_unit
    FROM products p
    WHERE p.is_active=1
      AND (p.sku=? OR p.barcode=? OR p.piece_barcode=? OR p.pack_barcode=? OR p.case_barcode=?)
    LIMIT 1
  ");
  $stmt->execute([$code,$code,$code,$code,$code,$code,$code]);
  $row = $stmt->fetch();
  return $row ?: null;
}

function commerce_validate_barcodes(PDO $pdo, int $productId, array $codes): void {
  $submitted = array_values(array_filter(array_map('trim', $codes), fn($v) => $v !== ''));
  if (!$submitted) return;
  $codes = array_values(array_unique($submitted));
  if (count($codes) !== count($submitted)) {
    throw new Exception('Piece, pack, and carton barcodes must be different.');
  }
  $placeholders = implode(',', array_fill(0, count($codes), '?'));
  $params = array_merge([$productId], $codes, $codes, $codes, $codes);
  $stmt = $pdo->prepare("SELECT id,product_name FROM products WHERE id<>? AND (barcode IN ($placeholders) OR piece_barcode IN ($placeholders) OR pack_barcode IN ($placeholders) OR case_barcode IN ($placeholders)) LIMIT 1");
  $stmt->execute($params);
  if ($row=$stmt->fetch()) throw new Exception("Barcode already belongs to {$row['product_name']} (product #{$row['id']}).");
}

-- Minimal POS schema for products, inventory, and sales
CREATE TABLE IF NOT EXISTS products (
  id int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  sku varchar(60) NOT NULL,
  barcode varchar(60) DEFAULT NULL,
  product_name varchar(200) NOT NULL,
  category_id int(10) UNSIGNED DEFAULT NULL,
  unit_id smallint(5) UNSIGNED NOT NULL,
  cost_price decimal(12,2) NOT NULL DEFAULT 0.00,
  sell_price decimal(12,2) NOT NULL DEFAULT 0.00,
  vat_rate decimal(5,2) NOT NULL DEFAULT 0.00,
  is_medicine tinyint(1) NOT NULL DEFAULT 0,
  is_rx tinyint(1) NOT NULL DEFAULT 0,
  is_regulated tinyint(1) NOT NULL DEFAULT 0,
  requires_batch tinyint(1) NOT NULL DEFAULT 1,
  track_expiry tinyint(1) NOT NULL DEFAULT 1,
  min_stock decimal(12,2) NOT NULL DEFAULT 0.00,
  reorder_level decimal(12,2) NOT NULL DEFAULT 0.00,
  is_active tinyint(1) NOT NULL DEFAULT 1,
  created_at datetime NOT NULL DEFAULT current_timestamp(),
  updated_at datetime DEFAULT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uniq_products_sku (sku),
  UNIQUE KEY uniq_products_barcode (barcode),
  KEY idx_products_name (product_name),
  KEY fk_products_cat (category_id),
  KEY fk_products_unit (unit_id),
  CONSTRAINT fk_products_cat FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_products_unit FOREIGN KEY (unit_id) REFERENCES units(id) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS inventory_batches (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id int(10) UNSIGNED NOT NULL,
  supplier_id int(10) UNSIGNED DEFAULT NULL,
  batch_no varchar(80) DEFAULT NULL,
  expiry_date date DEFAULT NULL,
  purchase_date date DEFAULT NULL,
  qty_received decimal(12,2) NOT NULL DEFAULT 0.00,
  qty_on_hand decimal(12,2) NOT NULL DEFAULT 0.00,
  unit_cost decimal(12,2) NOT NULL DEFAULT 0.00,
  selling_price_override decimal(12,2) DEFAULT NULL,
  created_at datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_batches_product (product_id),
  CONSTRAINT fk_batch_product FOREIGN KEY (product_id) REFERENCES products(id) ON UPDATE CASCADE,
  CONSTRAINT fk_batch_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS stock_movements (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id int(10) UNSIGNED NOT NULL,
  batch_id bigint(20) UNSIGNED DEFAULT NULL,
  movement_type varchar(30) NOT NULL,
  qty_change decimal(12,2) NOT NULL DEFAULT 0.00,
  ref_table varchar(40) DEFAULT NULL,
  ref_id bigint(20) UNSIGNED DEFAULT NULL,
  notes varchar(200) DEFAULT NULL,
  performed_by int(10) UNSIGNED DEFAULT NULL,
  created_at datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_move_product (product_id),
  KEY idx_move_batch (batch_id),
  CONSTRAINT fk_move_product FOREIGN KEY (product_id) REFERENCES products(id) ON UPDATE CASCADE,
  CONSTRAINT fk_move_batch FOREIGN KEY (batch_id) REFERENCES inventory_batches(id) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT fk_move_user FOREIGN KEY (performed_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS sales (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  invoice_no varchar(40) NOT NULL,
  cashier_id int(10) UNSIGNED DEFAULT NULL,
  status enum('OPEN','PAID','VOID','REFUNDED') NOT NULL DEFAULT 'PAID',
  payment_method enum('CASH','GCASH','MAYA','CARD','MIXED') NOT NULL DEFAULT 'CASH',
  subtotal decimal(12,2) NOT NULL DEFAULT 0.00,
  discount_total decimal(12,2) NOT NULL DEFAULT 0.00,
  vat_total decimal(12,2) NOT NULL DEFAULT 0.00,
  grand_total decimal(12,2) NOT NULL DEFAULT 0.00,
  amount_paid decimal(12,2) NOT NULL DEFAULT 0.00,
  change_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  payment_provider varchar(20) DEFAULT NULL,
  payment_ref varchar(80) DEFAULT NULL,
  cash_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  cashless_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  sale_datetime datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  UNIQUE KEY uniq_sales_invoice (invoice_no),
  KEY idx_sales_cashier (cashier_id),
  KEY idx_sales_date (sale_datetime),
  CONSTRAINT fk_sales_cashier FOREIGN KEY (cashier_id) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS sale_items (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  sale_id bigint(20) UNSIGNED NOT NULL,
  product_id int(10) UNSIGNED NOT NULL,
  batch_id bigint(20) UNSIGNED DEFAULT NULL,
  qty decimal(12,2) NOT NULL DEFAULT 0.00,
  unit_price decimal(12,2) NOT NULL DEFAULT 0.00,
  discount decimal(12,2) NOT NULL DEFAULT 0.00,
  line_total decimal(12,2) NOT NULL DEFAULT 0.00,
  vat_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id),
  KEY idx_sale_items_sale (sale_id),
  KEY idx_sale_items_product (product_id),
  CONSTRAINT fk_sale_item_sale FOREIGN KEY (sale_id) REFERENCES sales(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_sale_item_product FOREIGN KEY (product_id) REFERENCES products(id) ON UPDATE CASCADE,
  CONSTRAINT fk_sale_item_batch FOREIGN KEY (batch_id) REFERENCES inventory_batches(id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS cashier_shifts (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  cashier_id int(10) UNSIGNED NOT NULL,
  opened_at datetime NOT NULL DEFAULT current_timestamp(),
  closed_at datetime DEFAULT NULL,
  opening_cash decimal(12,2) NOT NULL DEFAULT 0.00,
  closing_cash decimal(12,2) DEFAULT NULL,
  total_sales decimal(12,2) DEFAULT NULL,
  notes varchar(200) DEFAULT NULL,
  PRIMARY KEY (id),
  KEY idx_shift_cashier (cashier_id),
  CONSTRAINT fk_shift_cashier FOREIGN KEY (cashier_id) REFERENCES users(id) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- ---------- CASH DRAWER MOVEMENTS ----------
CREATE TABLE IF NOT EXISTS cash_movements (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  shift_id BIGINT UNSIGNED NOT NULL,
  cashier_id INT UNSIGNED NOT NULL,
  movement_type ENUM('IN','OUT') NOT NULL,
  amount DECIMAL(12,2) NOT NULL,
  reason VARCHAR(200) NOT NULL,
  reference_no VARCHAR(100) NULL,
  notes VARCHAR(500) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_cash_movements_shift (shift_id),
  KEY idx_cash_movements_cashier_date (cashier_id, created_at),
  CONSTRAINT fk_cash_movements_shift FOREIGN KEY (shift_id) REFERENCES cashier_shifts(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_cash_movements_cashier FOREIGN KEY (cashier_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE OR REPLACE VIEW v_stock_per_product AS
SELECT
  p.id AS product_id,
  p.sku AS sku,
  p.product_name AS product_name,
  COALESCE(SUM(b.qty_on_hand),0) AS stock_on_hand
FROM products p
LEFT JOIN inventory_batches b ON b.product_id = p.id
GROUP BY p.id;

DROP TRIGGER IF EXISTS trg_batch_no_negative;
DELIMITER $$
CREATE TRIGGER trg_batch_no_negative BEFORE UPDATE ON inventory_batches
FOR EACH ROW
BEGIN
  IF NEW.qty_on_hand < 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock cannot go negative (inventory_batches.qty_on_hand)';
  END IF;
END$$
DELIMITER ;

-- Minimal starter products (Pharmacy + Grocery), each with 10 stock
-- Requires existing categories: Pharmacy, Grocery and a valid unit in units table.
INSERT INTO products (
  sku, barcode, product_name, category_id, unit_id, cost_price, sell_price,
  vat_rate, is_medicine, is_rx, is_regulated, requires_batch, track_expiry,
  min_stock, reorder_level, is_active
)
SELECT
  'PHARM-001',
  '100000000001',
  'Paracetamol 500mg (10 tabs)',
  c.id,
  u.id,
  5.00,
  8.00,
  0.00,
  1, 0, 0, 1, 1,
  2.00, 5.00, 1
FROM categories c
JOIN units u ON u.id = (
  SELECT id FROM units
  ORDER BY CASE WHEN LOWER(unit_name)='pcs' THEN 0 ELSE 1 END, id
  LIMIT 1
)
WHERE LOWER(c.category_name)='pharmacy'
  AND NOT EXISTS (SELECT 1 FROM products p WHERE p.sku='PHARM-001');

-- Additional pharmacy products
INSERT INTO products (
  sku, barcode, product_name, category_id, unit_id, cost_price, sell_price,
  vat_rate, is_medicine, is_rx, is_regulated, requires_batch, track_expiry,
  min_stock, reorder_level, is_active
)
SELECT
  s.sku,
  s.barcode,
  s.product_name,
  c.id,
  u.id,
  s.cost_price,
  s.sell_price,
  0.00,
  1, s.is_rx, s.is_regulated, 1, 1,
  2.00, 5.00, 1
FROM (
  SELECT 'PHARM-002' AS sku, '100000000011' AS barcode, 'Amoxicillin 500mg (10 caps)' AS product_name, 12.00 AS cost_price, 17.00 AS sell_price, 1 AS is_rx, 0 AS is_regulated
  UNION ALL SELECT 'PHARM-003', '100000000012', 'Cetirizine 10mg (10 tabs)', 6.00, 9.00, 0, 0
  UNION ALL SELECT 'PHARM-004', '100000000013', 'Loperamide 2mg (6 caps)', 7.00, 10.00, 0, 0
  UNION ALL SELECT 'PHARM-005', '100000000014', 'Omeprazole 20mg (14 caps)', 15.00, 21.00, 0, 0
  UNION ALL SELECT 'PHARM-006', '100000000015', 'Losartan 50mg (10 tabs)', 18.00, 25.00, 1, 0
) s
JOIN categories c ON LOWER(c.category_name)='pharmacy'
JOIN units u ON u.id = (
  SELECT id FROM units
  ORDER BY CASE WHEN LOWER(unit_name)='pcs' THEN 0 ELSE 1 END, id
  LIMIT 1
)
WHERE NOT EXISTS (SELECT 1 FROM products p WHERE p.sku = s.sku);

INSERT INTO inventory_batches (
  product_id, supplier_id, batch_no, expiry_date, purchase_date,
  qty_received, qty_on_hand, unit_cost, selling_price_override
)
SELECT
  p.id,
  NULL,
  'PHARM-001-B1',
  DATE_ADD(CURDATE(), INTERVAL 365 DAY),
  CURDATE(),
  10.00,
  10.00,
  p.cost_price,
  NULL
FROM products p
WHERE p.sku='PHARM-001'
  AND NOT EXISTS (SELECT 1 FROM inventory_batches b WHERE b.product_id=p.id AND b.batch_no='PHARM-001-B1');

INSERT INTO inventory_batches (
  product_id, supplier_id, batch_no, expiry_date, purchase_date,
  qty_received, qty_on_hand, unit_cost, selling_price_override
)
SELECT
  p.id,
  NULL,
  CONCAT(p.sku, '-B1'),
  DATE_ADD(CURDATE(), INTERVAL 365 DAY),
  CURDATE(),
  10.00,
  10.00,
  p.cost_price,
  NULL
FROM products p
WHERE p.sku IN ('PHARM-002','PHARM-003','PHARM-004','PHARM-005','PHARM-006')
  AND NOT EXISTS (
    SELECT 1
    FROM inventory_batches b
    WHERE b.product_id = p.id
      AND b.batch_no = CONCAT(p.sku, '-B1')
  );

-- Specific grocery products (named items), 10 stock each
INSERT INTO products (
  sku, barcode, product_name, category_id, unit_id, cost_price, sell_price,
  vat_rate, is_medicine, is_rx, is_regulated, requires_batch, track_expiry,
  min_stock, reorder_level, is_active
)
SELECT
  s.sku,
  s.barcode,
  s.product_name,
  c.id,
  u.id,
  s.cost_price,
  s.sell_price,
  0.00,
  0, 0, 0, 0, 0,
  2.00, 5.00, 1
FROM (
  SELECT 'GROC-SP-001' AS sku, '230000000001' AS barcode, 'Rice Premium 1kg' AS product_name, 42.00 AS cost_price, 52.00 AS sell_price
  UNION ALL SELECT 'GROC-SP-002', '230000000002', 'Sugar White 1kg', 58.00, 69.00
  UNION ALL SELECT 'GROC-SP-003', '230000000003', 'Cooking Oil 1L', 72.00, 85.00
  UNION ALL SELECT 'GROC-SP-004', '230000000004', 'Soy Sauce 1L', 44.00, 55.00
  UNION ALL SELECT 'GROC-SP-005', '230000000005', 'Vinegar 1L', 31.00, 39.00
  UNION ALL SELECT 'GROC-SP-006', '230000000006', 'Fish Sauce 350ml', 18.00, 25.00
  UNION ALL SELECT 'GROC-SP-007', '230000000007', 'Salt Iodized 500g', 12.00, 18.00
  UNION ALL SELECT 'GROC-SP-008', '230000000008', 'Coffee 3-in-1 10s', 44.00, 56.00
  UNION ALL SELECT 'GROC-SP-009', '230000000009', 'Powdered Milk 300g', 118.00, 138.00
  UNION ALL SELECT 'GROC-SP-010', '230000000010', 'Canned Sardines 155g', 18.00, 24.00
  UNION ALL SELECT 'GROC-SP-011', '230000000011', 'Corned Beef 150g', 35.00, 45.00
  UNION ALL SELECT 'GROC-SP-012', '230000000012', 'Tuna Flakes 155g', 33.00, 43.00
  UNION ALL SELECT 'GROC-SP-013', '230000000013', 'Instant Noodles Chicken 80g', 10.00, 15.00
  UNION ALL SELECT 'GROC-SP-014', '230000000014', 'Spaghetti Pasta 400g', 42.00, 55.00
  UNION ALL SELECT 'GROC-SP-015', '230000000015', 'Tomato Sauce 250g', 21.00, 29.00
  UNION ALL SELECT 'GROC-SP-016', '230000000016', 'Peanut Butter 340g', 68.00, 82.00
  UNION ALL SELECT 'GROC-SP-017', '230000000017', 'Mayonnaise 470ml', 74.00, 88.00
  UNION ALL SELECT 'GROC-SP-018', '230000000018', 'Ketchup 550g', 46.00, 58.00
  UNION ALL SELECT 'GROC-SP-019', '230000000019', 'Biscuits Assorted 10s', 27.00, 36.00
  UNION ALL SELECT 'GROC-SP-020', '230000000020', 'Bottled Water 500ml', 7.00, 12.00
  UNION ALL SELECT 'GROC-SP-021', '230000000021', 'Softdrinks Cola 1.5L', 49.00, 62.00
  UNION ALL SELECT 'GROC-SP-022', '230000000022', 'Fruit Juice Orange 1L', 52.00, 66.00
  UNION ALL SELECT 'GROC-SP-023', '230000000023', 'Bread Loaf 600g', 52.00, 64.00
  UNION ALL SELECT 'GROC-SP-024', '230000000024', 'Eggs Tray 30s', 198.00, 225.00
  UNION ALL SELECT 'GROC-SP-025', '230000000025', 'Laundry Detergent 1kg', 79.00, 95.00
  UNION ALL SELECT 'GROC-SP-026', '230000000026', 'Fabric Conditioner 800ml', 72.00, 88.00
  UNION ALL SELECT 'GROC-SP-027', '230000000027', 'Dishwashing Liquid 500ml', 45.00, 58.00
  UNION ALL SELECT 'GROC-SP-028', '230000000028', 'Bath Soap 3s', 39.00, 52.00
  UNION ALL SELECT 'GROC-SP-029', '230000000029', 'Shampoo Sachet 12s', 52.00, 65.00
  UNION ALL SELECT 'GROC-SP-030', '230000000030', 'Toothpaste 120g', 54.00, 68.00
) s
JOIN categories c ON LOWER(c.category_name)='grocery'
JOIN units u ON u.id = (
  SELECT id FROM units
  ORDER BY CASE WHEN LOWER(unit_name) IN ('pcs','pack') THEN 0 ELSE 1 END, id
  LIMIT 1
)
WHERE NOT EXISTS (SELECT 1 FROM products p WHERE p.sku = s.sku);

INSERT INTO inventory_batches (
  product_id, supplier_id, batch_no, expiry_date, purchase_date,
  qty_received, qty_on_hand, unit_cost, selling_price_override
)
SELECT
  p.id,
  NULL,
  CONCAT(p.sku, '-B1'),
  NULL,
  CURDATE(),
  10.00,
  10.00,
  p.cost_price,
  NULL
FROM products p
WHERE p.sku LIKE 'GROC-SP-%'
  AND NOT EXISTS (
    SELECT 1 FROM inventory_batches b
    WHERE b.product_id = p.id
      AND b.batch_no = CONCAT(p.sku, '-B1')
  );

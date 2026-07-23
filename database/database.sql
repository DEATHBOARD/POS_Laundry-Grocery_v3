-- =========================================================
-- POS PHARMACY + GROCERY (STRICT MODE) - FULL SCHEMA
-- Offline-first, Single PC, Windows + XAMPP ready
-- Timezone: Asia/Manila (+08:00)
-- =========================================================

SET sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION';
SET time_zone = '+08:00';

CREATE DATABASE IF NOT EXISTS pos_pharmacy_grocery
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE pos_pharmacy_grocery;

-- ---------- ROLES / USERS ----------
CREATE TABLE IF NOT EXISTS roles (
  id TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  role_name VARCHAR(30) NOT NULL UNIQUE,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

INSERT IGNORE INTO roles(role_name) VALUES ('admin'),('cashier'),('pharmacist'),('inventory');

CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  full_name VARCHAR(120) NOT NULL,
  contact_number VARCHAR(50) NULL,
  address TEXT NULL,
  password_hash VARCHAR(255) NOT NULL,
  role_id TINYINT UNSIGNED NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  last_login DATETIME NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- Seed accounts (passwords will be set by /install/seed.php)
INSERT IGNORE INTO users(id,username,full_name,password_hash,role_id,is_active)
VALUES
(1,'admin','Administrator','', (SELECT id FROM roles WHERE role_name='admin'),1),
(2,'cashier','Cashier','', (SELECT id FROM roles WHERE role_name='cashier'),1),
(3,'pharma','Pharmacist','', (SELECT id FROM roles WHERE role_name='pharmacist'),1),
(4,'inventory','Inventory Staff','', (SELECT id FROM roles WHERE role_name='inventory'),1);

-- ---------- MASTER DATA ----------
CREATE TABLE IF NOT EXISTS suppliers (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  supplier_name VARCHAR(150) NOT NULL,
  contact_person VARCHAR(120) NULL,
  phone VARCHAR(50) NULL,
  email VARCHAR(120) NULL,
  address TEXT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_supplier_name (supplier_name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  category_name VARCHAR(120) NOT NULL UNIQUE,
  parent_id INT UNSIGNED NULL,
  PRIMARY KEY (id),
  CONSTRAINT fk_cat_parent FOREIGN KEY (parent_id) REFERENCES categories(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS units (
  id SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  unit_name VARCHAR(40) NOT NULL UNIQUE,
  PRIMARY KEY (id)
) ENGINE=InnoDB;

INSERT IGNORE INTO units(unit_name) VALUES ('pcs'),('box'),('bottle'),('sachet'),('kg'),('g'),('ml'),('pack');

-- ---------- SAMPLE DATA ----------
INSERT IGNORE INTO categories(category_name) VALUES ('Grocery');
INSERT IGNORE INTO products (
  sku, barcode, product_name, category_id, unit_id,
  cost_price, sell_price, vat_rate,
  is_medicine, is_rx, is_regulated, requires_batch, track_expiry,
  min_stock, reorder_level
) VALUES (
  'SAMPLE-001', '4800000000001', 'Sample Rice 1kg',
  (SELECT id FROM categories WHERE category_name='Grocery'),
  (SELECT id FROM units WHERE unit_name='kg'),
  45.00, 55.00, 12.00,
  0, 0, 0, 0, 0,
  5.00, 10.00
);


CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  sku VARCHAR(60) NOT NULL UNIQUE,
  barcode VARCHAR(60) NULL UNIQUE,
  product_name VARCHAR(200) NOT NULL,
  brand VARCHAR(200) NULL,
  product_size VARCHAR(100) NULL,
  image_url VARCHAR(1000) NULL,
  category_id INT UNSIGNED NULL,
  unit_id SMALLINT UNSIGNED NOT NULL,
  cost_price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  sell_price DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  vat_rate DECIMAL(5,2) NOT NULL DEFAULT 0.00,
  is_medicine TINYINT(1) NOT NULL DEFAULT 0,
  is_rx TINYINT(1) NOT NULL DEFAULT 0,
  is_regulated TINYINT(1) NOT NULL DEFAULT 0,
  requires_batch TINYINT(1) NOT NULL DEFAULT 1,
  track_expiry TINYINT(1) NOT NULL DEFAULT 1,
  min_stock DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  reorder_level DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NULL,
  PRIMARY KEY (id),
  KEY idx_products_name (product_name),
  CONSTRAINT fk_products_cat FOREIGN KEY (category_id) REFERENCES categories(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_products_unit FOREIGN KEY (unit_id) REFERENCES units(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS medicine_details (
  product_id INT UNSIGNED NOT NULL,
  generic_name VARCHAR(200) NULL,
  brand_name VARCHAR(200) NULL,
  dosage_form VARCHAR(80) NULL,
  strength VARCHAR(80) NULL,
  manufacturer VARCHAR(150) NULL,
  PRIMARY KEY (product_id),
  CONSTRAINT fk_med_prod FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- BATCHES / EXPIRY ----------
CREATE TABLE IF NOT EXISTS inventory_batches (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id INT UNSIGNED NOT NULL,
  supplier_id INT UNSIGNED NULL,
  purchase_order_id INT NULL,
  batch_no VARCHAR(80) NULL,
  expiry_date DATE NULL,
  purchase_date DATE NULL,
  qty_received DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  qty_on_hand DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  unit_cost DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  selling_price_override DECIMAL(12,2) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_batch_product (product_id),
  KEY idx_batch_expiry (expiry_date),
  KEY idx_batch_onhand (qty_on_hand),
  CONSTRAINT fk_batch_product FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_batch_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- STOCK LEDGER ----------
CREATE TABLE IF NOT EXISTS stock_movements (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  product_id INT UNSIGNED NOT NULL,
  batch_id BIGINT UNSIGNED NULL,
  movement_type ENUM('PURCHASE','SALE','RETURN','ADJUSTMENT','WASTAGE','BO_HOLD','SUPPLIER_RETURN','REPLACEMENT_RECEIPT','MANUAL_STOCK_OUT','TRANSFER_IN','TRANSFER_OUT') NOT NULL,
  qty_change DECIMAL(12,2) NOT NULL,
  ref_table VARCHAR(30) NULL,
  ref_id BIGINT UNSIGNED NULL,
  notes VARCHAR(255) NULL,
  performed_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_move_product_date (product_id, created_at),
  CONSTRAINT fk_move_product FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_move_batch FOREIGN KEY (batch_id) REFERENCES inventory_batches(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_move_user FOREIGN KEY (performed_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- CUSTOMERS / RX ----------
CREATE TABLE IF NOT EXISTS customers (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  full_name VARCHAR(150) NOT NULL,
  phone VARCHAR(50) NULL,
  address TEXT NULL,
  birthdate DATE NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_customer_name (full_name)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS prescriptions (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  rx_number VARCHAR(80) NOT NULL,
  customer_id BIGINT UNSIGNED NULL,
  patient_name VARCHAR(150) NULL,
  doctor_name VARCHAR(150) NULL,
  clinic VARCHAR(200) NULL,
  rx_date DATE NULL,
  remarks TEXT NULL,
  attachment_path VARCHAR(255) NULL,
  created_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uk_rx_number (rx_number),
  CONSTRAINT fk_rx_customer FOREIGN KEY (customer_id) REFERENCES customers(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_rx_user FOREIGN KEY (created_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- SALES ----------
CREATE TABLE IF NOT EXISTS sales (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  invoice_no VARCHAR(40) NOT NULL UNIQUE,
  sale_datetime DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  customer_id BIGINT UNSIGNED NULL,
  prescription_id BIGINT UNSIGNED NULL,
  subtotal DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  discount_total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  vat_total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  grand_total DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  payment_method ENUM('CASH','GCASH','MAYA','CARD','MIXED') NOT NULL DEFAULT 'CASH',
  payment_provider VARCHAR(20) NULL,
  payment_ref VARCHAR(100) NULL,
  cash_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  cashless_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  amount_paid DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  change_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  status ENUM('OPEN','PAID','VOID','REFUNDED') NOT NULL DEFAULT 'PAID',
  cashier_id INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_sales_date (sale_datetime),
  CONSTRAINT fk_sales_customer FOREIGN KEY (customer_id) REFERENCES customers(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_sales_rx FOREIGN KEY (prescription_id) REFERENCES prescriptions(id)
    ON UPDATE CASCADE ON DELETE SET NULL,
  CONSTRAINT fk_sales_cashier FOREIGN KEY (cashier_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sale_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sale_id BIGINT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  batch_id BIGINT UNSIGNED NULL,
  qty DECIMAL(12,2) NOT NULL,
  unit_price DECIMAL(12,2) NOT NULL,
  discount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  line_total DECIMAL(12,2) NOT NULL,
  vat_amount DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (id),
  KEY idx_sale_items_sale (sale_id),
  KEY idx_sale_items_product (product_id),
  CONSTRAINT fk_si_sale FOREIGN KEY (sale_id) REFERENCES sales(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_si_product FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_si_batch FOREIGN KEY (batch_id) REFERENCES inventory_batches(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS sale_approvals (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  sale_id BIGINT UNSIGNED NOT NULL,
  approval_type ENUM('RX_REQUIRED','REGULATED_ITEM','PRICE_OVERRIDE','VOID','REFUND') NOT NULL,
  approved_by INT UNSIGNED NOT NULL,
  approval_note VARCHAR(255) NULL,
  approved_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_approval_sale (sale_id),
  CONSTRAINT fk_approval_sale FOREIGN KEY (sale_id) REFERENCES sales(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_approval_user FOREIGN KEY (approved_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------- PURCHASES ----------
CREATE TABLE IF NOT EXISTS purchases (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  po_no VARCHAR(40) NULL,
  supplier_id INT UNSIGNED NOT NULL,
  purchase_date DATE NOT NULL,
  total_cost DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  status ENUM('DRAFT','RECEIVED','CANCELLED') NOT NULL DEFAULT 'RECEIVED',
  received_by INT UNSIGNED NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_purchases_date (purchase_date),
  CONSTRAINT fk_purchase_supplier FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_purchase_user FOREIGN KEY (received_by) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS purchase_items (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  purchase_id BIGINT UNSIGNED NOT NULL,
  product_id INT UNSIGNED NOT NULL,
  batch_no VARCHAR(80) NULL,
  expiry_date DATE NULL,
  qty DECIMAL(12,2) NOT NULL,
  unit_cost DECIMAL(12,2) NOT NULL,
  line_total DECIMAL(12,2) NOT NULL,
  PRIMARY KEY (id),
  KEY idx_pi_purchase (purchase_id),
  CONSTRAINT fk_pi_purchase FOREIGN KEY (purchase_id) REFERENCES purchases(id)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT fk_pi_product FOREIGN KEY (product_id) REFERENCES products(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

-- ---------- SHIFTS ----------
CREATE TABLE IF NOT EXISTS cashier_shifts (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  cashier_id INT UNSIGNED NOT NULL,
  opened_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  closed_at DATETIME NULL,
  opening_cash DECIMAL(12,2) NOT NULL DEFAULT 0.00,
  closing_cash DECIMAL(12,2) NULL,
  total_sales DECIMAL(12,2) NULL,
  notes VARCHAR(255) NULL,
  PRIMARY KEY (id),
  KEY idx_shift_cashier (cashier_id, opened_at),
  CONSTRAINT fk_shift_user FOREIGN KEY (cashier_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;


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
) ENGINE=InnoDB;

-- ---------- AUDIT ----------
CREATE TABLE IF NOT EXISTS audit_logs (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NULL,
  action VARCHAR(50) NOT NULL,
  entity VARCHAR(50) NULL,
  entity_id BIGINT UNSIGNED NULL,
  details TEXT NULL,
  ip_address VARCHAR(45) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_audit_user_date (user_id, created_at),
  CONSTRAINT fk_audit_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------- VIEWS ----------
CREATE OR REPLACE VIEW v_stock_per_product AS
SELECT
  p.id AS product_id,
  p.sku,
  p.product_name,
  COALESCE(SUM(b.qty_on_hand),0) AS stock_on_hand
FROM products p
LEFT JOIN inventory_batches b ON b.product_id = p.id
GROUP BY p.id;

-- =========================================================
-- STRICT MODE: TRIGGERS (prevent negative stock)
-- =========================================================
DELIMITER $$

CREATE TRIGGER trg_batch_no_negative
BEFORE UPDATE ON inventory_batches
FOR EACH ROW
BEGIN
  IF NEW.qty_on_hand < 0 THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock cannot go negative (inventory_batches.qty_on_hand)';
  END IF;
END$$

CREATE TRIGGER trg_sale_items_validate_batch
BEFORE INSERT ON sale_items
FOR EACH ROW
BEGIN
  DECLARE req_batch TINYINT(1);
  DECLARE track_exp TINYINT(1);
  DECLARE exp DATE;

  SELECT requires_batch, track_expiry INTO req_batch, track_exp
  FROM products WHERE id = NEW.product_id LIMIT 1;

  IF req_batch = 1 AND NEW.batch_id IS NULL THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Batch is required for this product.';
  END IF;

  IF track_exp = 1 AND NEW.batch_id IS NOT NULL THEN
    SELECT expiry_date INTO exp FROM inventory_batches WHERE id=NEW.batch_id LIMIT 1;
    IF exp IS NOT NULL AND exp < CURDATE() THEN
      SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cannot sell expired batch.';
    END IF;
  END IF;
END$$

DELIMITER ;

-- ------------------------------ Payroll Module ------------------------------
CREATE TABLE IF NOT EXISTS payroll_employee_rates (
  user_id int(10) UNSIGNED NOT NULL,
  base_rate decimal(12,2) NOT NULL DEFAULT 0.00,
  rate_type enum('MONTHLY','DAILY','HOURLY') NOT NULL DEFAULT 'MONTHLY',
  updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (user_id),
  CONSTRAINT fk_payroll_rate_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS payroll_periods (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  period_name varchar(80) NOT NULL,
  start_date date NOT NULL,
  end_date date NOT NULL,
  status enum('OPEN','CLOSED','PAID') NOT NULL DEFAULT 'OPEN',
  created_at datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS payroll_time_entries (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id int(10) UNSIGNED NOT NULL,
  work_date date NOT NULL,
  hours_worked decimal(6,2) NOT NULL DEFAULT 0.00,
  ot_hours decimal(6,2) NOT NULL DEFAULT 0.00,
  notes varchar(200) DEFAULT NULL,
  created_at datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_time_user_date (user_id, work_date),
  CONSTRAINT fk_payroll_time_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS payroll_allowances (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id int(10) UNSIGNED NOT NULL,
  allowance_name varchar(80) NOT NULL,
  amount decimal(12,2) NOT NULL DEFAULT 0.00,
  is_taxable tinyint(1) NOT NULL DEFAULT 1,
  is_active tinyint(1) NOT NULL DEFAULT 1,
  created_at datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_allow_user (user_id),
  CONSTRAINT fk_payroll_allow_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS payroll_deductions (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id int(10) UNSIGNED NOT NULL,
  deduction_name varchar(80) NOT NULL,
  amount decimal(12,2) NOT NULL DEFAULT 0.00,
  is_statutory tinyint(1) NOT NULL DEFAULT 0,
  is_active tinyint(1) NOT NULL DEFAULT 1,
  created_at datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_deduct_user (user_id),
  CONSTRAINT fk_payroll_deduct_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS payroll_runs (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  period_id bigint(20) UNSIGNED NOT NULL,
  status enum('DRAFT','POSTED') NOT NULL DEFAULT 'DRAFT',
  created_at datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_run_period (period_id),
  CONSTRAINT fk_payroll_run_period FOREIGN KEY (period_id) REFERENCES payroll_periods(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS payroll_payslips (
  id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  run_id bigint(20) UNSIGNED NOT NULL,
  user_id int(10) UNSIGNED NOT NULL,
  gross_pay decimal(12,2) NOT NULL DEFAULT 0.00,
  total_allowances decimal(12,2) NOT NULL DEFAULT 0.00,
  total_deductions decimal(12,2) NOT NULL DEFAULT 0.00,
  tax_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  sss_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  philhealth_amount decimal(12,2) NOT NULL DEFAULT 0.00,
  net_pay decimal(12,2) NOT NULL DEFAULT 0.00,
  created_at datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (id),
  KEY idx_payslip_user (user_id),
  KEY idx_payslip_run (run_id),
  CONSTRAINT fk_payslip_run FOREIGN KEY (run_id) REFERENCES payroll_runs(id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_payslip_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS payroll_settings (
  id tinyint(3) UNSIGNED NOT NULL,
  tax_rate decimal(5,2) NOT NULL DEFAULT 10.00,
  sss_rate decimal(5,2) NOT NULL DEFAULT 4.50,
  philhealth_rate decimal(5,2) NOT NULL DEFAULT 3.00,
  updated_at datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO payroll_settings (id, tax_rate, sss_rate, philhealth_rate)
VALUES (1, 10.00, 4.50, 3.00)
ON DUPLICATE KEY UPDATE id = id;

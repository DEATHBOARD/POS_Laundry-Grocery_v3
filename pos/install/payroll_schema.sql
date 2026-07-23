-- Payroll module schema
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

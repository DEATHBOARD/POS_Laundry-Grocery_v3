<?php
function payroll_is_admin(): bool {
  return ($_SESSION['role'] ?? '') === 'admin';
}

function payroll_missing_tables(PDO $pdo, array $tables): array {
  if (!$tables) {
    return [];
  }
  $placeholders = implode(',', array_fill(0, count($tables), '?'));
  $stmt = $pdo->prepare("
    SELECT table_name
    FROM information_schema.tables
    WHERE table_schema = DATABASE()
      AND table_name IN ($placeholders)
  ");
  $stmt->execute(array_values($tables));
  $found = $stmt->fetchAll(PDO::FETCH_COLUMN);
  $missing = array_diff($tables, $found);
  return array_values($missing);
}

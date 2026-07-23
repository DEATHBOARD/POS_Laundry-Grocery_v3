<?php
require_once(__DIR__ . '/../config/db.php');
require_once(__DIR__ . '/../lib/audit.php');

// Set default passwords securely using password_hash (bcrypt).
$defaults = [
  'admin'     => 'admin123',
  'cashier'   => 'cashier123',
  'pharma'    => 'pharma123',
  'inventory' => 'inventory123',
];

$updated=0;
foreach($defaults as $user=>$pass){
  $hash = password_hash($pass, PASSWORD_DEFAULT);
  $stmt = $pdo->prepare("UPDATE users SET password_hash=? WHERE username=?");
  $stmt->execute([$hash, $user]);
  $updated += $stmt->rowCount();
}

echo "<h3>Seed complete</h3>";
echo "<p>Updated password hashes for $updated users.</p>";
echo "<p><a href='../public/login.php'>Go to Login</a></p>";

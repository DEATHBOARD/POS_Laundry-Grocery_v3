<?php
function audit(PDO $pdo, ?int $user_id, string $action, ?string $entity=null, $entity_id=null, ?string $details=null): void {
  $ip = $_SERVER['REMOTE_ADDR'] ?? null;
  try {
    $stmt = $pdo->prepare("INSERT INTO audit_logs(user_id, action, entity, entity_id, details, ip_address) VALUES (?,?,?,?,?,?)");
    $stmt->execute([$user_id, $action, $entity, $entity_id, $details, $ip]);
  } catch (PDOException $e) {
    // If audit_logs isn't present yet, skip auditing to avoid fatal errors.
    if ((int)($e->errorInfo[1] ?? 0) !== 1146) {
      throw $e;
    }
  }
}

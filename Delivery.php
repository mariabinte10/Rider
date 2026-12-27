<?php
class Delivery
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function findDeliveryman(int $deliverymanId): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM deliverymen WHERE id = ?");
        $stmt->bind_param("i", $deliverymanId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function allForRider(int $deliverymanId): array
    {
        $stmt = $this->conn->prepare("SELECT * FROM deliveries WHERE deliveryman_id = ? ORDER BY status DESC, id ASC");
        $stmt->bind_param("i", $deliverymanId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function find(int $deliveryId, int $deliverymanId): ?array
    {
        $stmt = $this->conn->prepare("SELECT * FROM deliveries WHERE id = ? AND deliveryman_id = ?");
        $stmt->bind_param("ii", $deliveryId, $deliverymanId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function summary(int $deliverymanId): array
    {
        $stmt = $this->conn->prepare("SELECT COUNT(*) AS total, SUM(status = 'Shipping') AS shipping, SUM(status = 'Delivered') AS delivered FROM deliveries WHERE deliveryman_id = ?");
        $stmt->bind_param("i", $deliverymanId);
        $stmt->execute();
        $summary = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return [
            'total' => (int)($summary['total'] ?? 0),
            'shipping' => (int)($summary['shipping'] ?? 0),
            'delivered' => (int)($summary['delivered'] ?? 0)
        ];
    }

    public function createOtp(int $deliveryId, int $deliverymanId): ?int
    {
        $otp = random_int(1000, 9999);
        $stmt = $this->conn->prepare("UPDATE deliveries SET otp_code = ? WHERE id = ? AND deliveryman_id = ? AND status = 'Shipping'");
        $stmt->bind_param("iii", $otp, $deliveryId, $deliverymanId);
        $ok = $stmt->execute();
        $changed = $stmt->affected_rows;
        $stmt->close();
        return ($ok && $changed >= 0) ? $otp : null;
    }

    public function confirmOtp(int $deliveryId, int $deliverymanId, string $otp): bool
    {
        $stmt = $this->conn->prepare("UPDATE deliveries SET status = 'Delivered', otp_code = NULL, delivered_at = NOW() WHERE id = ? AND deliveryman_id = ? AND status = 'Shipping' AND otp_code = ?");
        $stmt->bind_param("iis", $deliveryId, $deliverymanId, $otp);
        $ok = $stmt->execute() && $stmt->affected_rows === 1;
        $stmt->close();
        return $ok;
    }
}
?>

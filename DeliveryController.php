<?php
require_once __DIR__ . '/../models/Delivery.php';

class DeliveryController
{
    private Delivery $model;
    private int $deliverymanId;

    public function __construct(mysqli $conn)
    {
        $this->model = new Delivery($conn);
        // Keep the original project's session-based rider selection.
        $this->deliverymanId = isset($_SESSION['deliveryman_id']) ? (int)$_SESSION['deliveryman_id'] : 1;
    }

    public function index(): void
    {
        $deliveryman = $this->model->findDeliveryman($this->deliverymanId);
        $deliveries = $this->model->allForRider($this->deliverymanId);
        $summary = $this->model->summary($this->deliverymanId);
        $lastDeliveryId = isset($_COOKIE['last_delivery_id']) ? (int)$_COOKIE['last_delivery_id'] : 0;
        require __DIR__ . '/../views/queue.php';
    }

    public function details(int $id): void
    {
        $delivery = $this->model->find($id, $this->deliverymanId);
        if ($delivery) {
            setcookie('last_delivery_id', (string)$id, time() + (30 * 24 * 60 * 60), '/');
        }
        require __DIR__ . '/../views/details.php';
    }

    public function confirm(int $id): void
    {
        $delivery = $this->model->find($id, $this->deliverymanId);
        $message = '';
        $error = '';

        if ($delivery && $delivery['status'] === 'Shipping') {
            if (empty($delivery['otp_code'])) {
                $newOtp = $this->model->createOtp($id, $this->deliverymanId);
                if ($newOtp !== null) {
                    $delivery['otp_code'] = $newOtp;
                }
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resend_otp'])) {
                $newOtp = $this->model->createOtp($id, $this->deliverymanId);
                if ($newOtp !== null) {
                    $delivery['otp_code'] = $newOtp;
                    $message = 'A new 4-digit OTP has been generated!';
                } else {
                    $error = 'Could not resend OTP. Please try again.';
                }
            }

            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_otp'])) {
                $enteredOtp = trim(($_POST['d1'] ?? '') . ($_POST['d2'] ?? '') . ($_POST['d3'] ?? '') . ($_POST['d4'] ?? ''));
                if (!ctype_digit($enteredOtp) || strlen($enteredOtp) !== 4) {
                    $error = 'OTP must be a 4-digit number only.';
                } elseif ($this->model->confirmOtp($id, $this->deliverymanId, $enteredOtp)) {
                    $message = 'Delivery confirmed successfully!';
                    $delivery = $this->model->find($id, $this->deliverymanId);
                } else {
                    $error = 'Wrong OTP! Please check the 4-digit number and try again.';
                }
            }
        }
        require __DIR__ . '/../views/confirm.php';
    }

    // AJAX endpoint: return queue counts as JSON.
    public function queueSummaryJson(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->model->summary($this->deliverymanId));
        exit;
    }
}
?>

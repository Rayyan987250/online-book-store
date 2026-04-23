<?php
/**
 * OrderController
 * Handles checkout form display and order submission.
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';
require_once __DIR__ . '/../helpers/session.php';
require_once __DIR__ . '/../helpers/validator.php';
require_once __DIR__ . '/../helpers/sanitizer.php';

class OrderController
{
    private Cart  $cart;
    private Order $orderModel;

    public function __construct()
    {
        session_boot();
        $this->cart       = new Cart();
        $this->orderModel = new Order();
    }

    // ─── Actions ──────────────────────────────────────────────────────────────

    /**
     * GET — display the checkout form.
     * Returns data for rendering.
     *
     * @return array
     */
    public function checkout(): array
    {
        if ($this->cart->isEmpty()) {
            return ['error' => 'Your cart is empty. Add some books first.', 'items' => [], 'total' => 0, 'flash' => flash_get()];
        }

        $items = $this->cart->getItems();
        $total = $this->cart->total();
        $flash = flash_get();

        return [
            'items' => $items,
            'total' => $total,
            'flash' => $flash
        ];
    }

    /**
     * POST — validate the checkout form and place the order.
     *
     * @return void
     */
    public function placeOrder(): void
    {
        csrf_verify();

        if ($this->cart->isEmpty()) {
            flash_set('error', 'Your cart is empty.');
            redirect(APP_URL . '?page=cart');
        }

        // ── Validate input ───────────────────────────────────────────────────
        $v = new Validator();

        $customerName = Sanitizer::sanitizeString($_POST['customer_name'] ?? '');
        $address      = Sanitizer::sanitizeString($_POST['address']       ?? '');

        $v->required('customer_name', $customerName, 'Full name')
          ->length('customer_name', $customerName, 2, 150, 'Full name');

        $v->required('address', $address, 'Delivery address')
          ->length('address', $address, 5, 500, 'Delivery address');

        if ($v->fails()) {
            foreach ($v->getErrors() as $errorMsg) {
                flash_set('error', $errorMsg);
            }
            $_SESSION['form_values'] = compact('customerName', 'address');
            redirect(APP_URL . '?page=checkout');
        }

        // ── Persist order ────────────────────────────────────────────────────
        $cartItems = $this->cart->getItems();
        $total     = $this->cart->total();

        try {
            $orderId = $this->orderModel->create($customerName, $address, $total, $cartItems);
        } catch (RuntimeException $e) {
            flash_set('error', $e->getMessage());
            error_log('[OrderController] Order creation failed: ' . $e->getMessage());
            redirect(APP_URL . '?page=checkout');
        }

        // Clear cart only after successful DB write.
        $this->cart->clear();

        // Pass order ID to confirmation page via session (avoids exposing it in the URL).
        $_SESSION['last_order_id'] = $orderId;
        redirect(APP_URL . '?page=confirmation');
    }

    /**
     * GET — show the order confirmation page.
     * Returns data for rendering.
     *
     * @return array
     */
    public function confirmation(): array
    {
        $orderId = $_SESSION['last_order_id'] ?? null;
        unset($_SESSION['last_order_id']);     // consume — can only view once via this route

        if (!$orderId) {
            return ['error' => 'No order found', 'orderId' => null, 'order' => null, 'items' => [], 'flash' => flash_get()];
        }

        $order = $this->orderModel->findById((int)$orderId);
        $items = $this->orderModel->getItems((int)$orderId);
        $flash = flash_get();

        return [
            'orderId' => $orderId,
            'order' => $order,
            'items' => $items,
            'flash' => $flash
        ];
    }
}
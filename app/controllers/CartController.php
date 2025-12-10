<?php
require_once __DIR__ . '/../../app/services/CartService.php';
class CartController {
    protected $cartService;
    public function __construct() {
        $this->cartService = new CartService();
    }
    public function view() {
        $cart = $this->cartService->getCart();
        require __DIR__ . '/../../views/customer/cart.php';
    }
    public function add($itemId, $qty = 1) {
        $this->cartService->add($itemId, $qty);
        header('Location: /cart');
        exit;
    }
    public function remove($itemId) {
        $this->cartService->remove($itemId);
        header('Location: /cart');
        exit;
    }
}

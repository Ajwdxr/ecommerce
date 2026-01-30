<?php

namespace App\Controllers\Api;

require_once APP_PATH . '/Controllers/Controller.php';
require_once APP_PATH . '/Models/Cart.php';
require_once APP_PATH . '/Helpers/Auth.php';

use App\Controllers\Controller;
use App\Models\Cart;
use App\Helpers\Auth;

/**
 * Cart API Controller
 */
class CartController extends Controller
{

    /**
     * Get cart item count
     */
    public function count(): void
    {
        $userId = Auth::id();
        $sessionId = session_id();

        $cart = Cart::getOrCreate($userId, $sessionId);
        $count = Cart::itemCount($cart['id']);

        $this->json(['count' => $count]);
    }
}

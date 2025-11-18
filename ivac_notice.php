<?php

use WHMCS\Database\Capsule;

if (!defined('WHMCS')) {
    die('This file cannot be accessed directly');
}

/**
 * Show IVAC notice popup on cart when any product from selected groups is in cart
 */
add_hook('ClientAreaFooterOutput', 1, function ($vars) {

    // Only run on the cart page
    if (!isset($vars['filename']) || $vars['filename'] !== 'cart') {
        return '';
    }

    // >>> Your target product group IDs (add as many as you want) <<<
    $targetGroupIds = [48, 52, 60]; // example: Cheap BDIX VPS, another group, etc.

    // Check products in session cart
    if (empty($_SESSION['cart']['products']) || !is_array($_SESSION['cart']['products'])) {
        return '';
    }

    $pids = [];
    foreach ($_SESSION['cart']['products'] as $product) {
        if (!empty($product['pid'])) {
            $pids[] = (int) $product['pid'];
        }
    }

    if (empty($pids)) {
        return '';
    }

    // Check if any product in cart belongs to any of the target groups
    $count = Capsule::table('tblproducts')
        ->whereIn('id', $pids)
        ->whereIn('gid', $targetGroupIds)
        ->count();

    if ($count == 0) {
        // No matching products in cart
        return '';
    }

    // HTML + JS for popup (Bootstrap modal)
    return <<<HTML
<!-- IVAC Notice Modal -->
<div class="modal fade" id="ivacNoticeModal" tabindex="-1" role="dialog" aria-labelledby="ivacNoticeLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ivacNoticeLabel">Important Notice for IVAC / Indian Visa Website</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <!-- English -->
        <p>
          To access the IVAC website, you must add the
          <strong>"Indian Visa Website Whitelist"</strong> Add-ons Service to your order.
        </p>
        <p>
          If you do not add this service, your VPS will <strong>not</strong> work with the IVAC website.
        </p>
        <p class="text-danger font-weight-bold">
          Additionally, please note that if you mistakenly place an order without adding the service,
          <u>there will be no refunds.</u>
        </p>

        <hr>

        <!-- Bangla (Short) -->
        <p><strong>বাংলা নোটিস:</strong></p>
        <p>
          IVAC (Indian Visa) ওয়েবসাইট ব্যবহার করতে চাইলে অবশ্যই
          <strong>"Indian Visa Website Whitelist"</strong> অ্যাডঅনটি অর্ডারে যোগ করতে হবে।
        </p>
        <p>
          এই অ্যাডঅন ছাড়া আপনার VPS দিয়ে IVAC ওয়েবসাইট কাজ করবে না।
        </p>
        <p class="text-danger font-weight-bold">
          ভুল করে অ্যাডঅন ছাড়া অর্ডার করলে <u>কোনো রিফান্ড দেওয়া হবে না</u>।
        </p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-primary" data-dismiss="modal">I Understand / বুঝেছি</button>
      </div>
    </div>
  </div>
</div>
<script>
jQuery(function() {
    // Show the modal automatically when the cart page loads
    jQuery('#ivacNoticeModal').modal('show');
});
</script>
HTML;
});

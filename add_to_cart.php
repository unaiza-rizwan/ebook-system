<?php
session_start();
header('Content-Type: application/json');

// ✅ Check if AJAX
$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

// ✅ Get book data from POST
$title     = trim($_POST['title'] ?? '');
$format    = trim($_POST['format'] ?? 'pdf');
$format_lc = strtolower($format); // For logic/validation
$price     = floatval($_POST['price'] ?? 0);
$quantity  = intval($_POST['quantity'] ?? 1);
$shipping  = isset($_POST['shipping']) ? floatval($_POST['shipping']) : null;
$weight    = isset($_POST['weight']) ? floatval($_POST['weight']) : null; // ✅ Accept weight from frontend

// ✅ Validation
if ($title === '' || $price <= 0 || $quantity <= 0 || !in_array($format_lc, ['pdf', 'cd', 'hard copy'])) {
  $response = ['success' => false, 'message' => '❌ Invalid book data.'];
  if ($isAjax) {
    echo json_encode($response);
    exit;
  } else {
    $_SESSION['message'] = $response['message'];
    header("Location: books.php");
    exit;
  }
}

// ✅ Auto weight if not passed
if ($weight === null) {
  switch ($format_lc) {
    case 'pdf':       $weight = 0;   break;
    case 'cd':        $weight = 0.2; break;
    case 'hard copy': $weight = 0.8; break;
    default:          $weight = 0.5;
  }
}

// ✅ Shipping calculator (fallback if not passed)
function calculateShipping($totalWeightKg) {
  if ($totalWeightKg <= 0.2) return 50;
  if ($totalWeightKg <= 0.5) return 80;
  if ($totalWeightKg <= 1.0) return 120;
  return 200;
}

// ✅ Init cart
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}

// ✅ Add or update cart
$found = false;
foreach ($_SESSION['cart'] as &$item) {
  if ($item['title'] === $title && strtolower($item['format']) === $format_lc) {
    $item['quantity'] += $quantity;
    $item['weight'] = $weight;
    $total_weight = $item['quantity'] * $item['weight'];

    // ✅ Use passed shipping if available, else calculate
    $item['shipping'] = $shipping ?? calculateShipping($total_weight);

    $found = true;
    break;
  }
}
unset($item);

// ✅ Add new item if not found
if (!$found) {
  $total_weight = $weight * $quantity;
  $_SESSION['cart'][] = [
    'title'    => $title,
    'format'   => ucwords($format), // ✅ For better display
    'price'    => $price,
    'quantity' => $quantity,
    'weight'   => $weight,
    'shipping' => $shipping ?? calculateShipping($total_weight)
  ];
}

// ✅ Total cart quantity
$totalQty = 0;
foreach ($_SESSION['cart'] as $item) {
  $totalQty += $item['quantity'];
}

// ✅ Response
$response = [
  'success'        => true,
  'message'        => '✅ Book added to cart!',
  'cart_quantity'  => $totalQty,
  'added_title'    => $title,
  'added_format'   => ucwords($format),
  'added_price'    => $price,
  'added_quantity' => $quantity
];

if ($isAjax) {
  echo json_encode($response);
  exit;
} else {
  $_SESSION['message'] = $response['message'];
  header("Location: cart.php");
  exit;
}
?>

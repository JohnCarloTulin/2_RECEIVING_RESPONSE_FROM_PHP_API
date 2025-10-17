<?php
// Set the content type to JSON for API response
header('Content-Type: application/json');

// Get the action parameter from the query string
$action = $_GET['action'] ?? '';

// Decode the JSON input from the request body
$input = json_decode(file_get_contents('php://input'), true);

// Validate that JSON input exists and is valid
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid or missing JSON input']);
    exit;
}

// Handle different API actions
switch ($action) {
    case 'buySnack':
        // Extract and validate input fields
        $snack = trim($input['snack'] ?? '');
        $cash = filter_var($input['cash'] ?? null, FILTER_VALIDATE_FLOAT);
        $quantity = filter_var($input['quantity'] ?? null, FILTER_VALIDATE_INT);
        $price = filter_var($input['price'] ?? null, FILTER_VALIDATE_FLOAT);

        // Check for invalid or missing values
        if ($snack === '' || $cash === false || $quantity === false || $price === false) {
            http_response_code(400);
            echo json_encode(['error' => 'Invalid input values']);
            exit;
        }

        // Ensure cash and quantity are positive numbers
        if ($cash <= 0 || $quantity <= 0) {
            http_response_code(400);
            echo json_encode(['error' => 'Cash and quantity must be positive']);
            exit;
        }

        // Calculate total cost
        $total = $price * $quantity;

        // Check if user has enough cash
        if ($cash < $total) {
            http_response_code(400);
            echo json_encode(['error' => "Insufficient cash. Total cost is ₱" . number_format($total, 2)]);
            exit;
        }

        // Compute change
        $change = $cash - $total;

        // Send success response
        echo json_encode([
            'success' => true,
            'message' => "You bought $quantity x $snack successfully!",
            'change' => $change
        ]);
        exit;

    // Default case for unknown actions
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
        exit;
}
?>

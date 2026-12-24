<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");


// =====================================================
// LOGIN CHECK
// =====================================================

if (!isset($_SESSION["user_id"])) {

    http_response_code(401);

    echo json_encode([
        "success" => false,
        "message" => "User is not logged in."
    ]);

    exit;
}


// =====================================================
// DATABASE
// =====================================================

require_once __DIR__ . "/includes/db.php";


if (!isset($conn) || !$conn) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);

    exit;
}


// =====================================================
// USER
// =====================================================

$user_id = (int) $_SESSION["user_id"];


// =====================================================
// RECEIVE GPS DATA
// =====================================================

$latitude = $_POST["latitude"] ?? null;
$longitude = $_POST["longitude"] ?? null;


// =====================================================
// VALIDATION
// =====================================================

if (
    $latitude === null ||
    $longitude === null ||
    !is_numeric($latitude) ||
    !is_numeric($longitude)
) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid GPS coordinates."
    ]);

    exit;
}


$latitude = (float) $latitude;
$longitude = (float) $longitude;


// =====================================================
// GPS RANGE VALIDATION
// =====================================================

if ($latitude < -90 || $latitude > 90) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid latitude."
    ]);

    exit;
}


if ($longitude < -180 || $longitude > 180) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Invalid longitude."
    ]);

    exit;
}


// =====================================================
// SAVE LOCATION
//
// alert_id = NULL
// location_address = NULL
//
// We don't insert fake address data.
// =====================================================

$sql = "
    INSERT INTO location_history
    (
        user_id,
        alert_id,
        latitude,
        longitude,
        location_address
    )
    VALUES
    (?, NULL, ?, ?, NULL)
";


$stmt = mysqli_prepare($conn, $sql);


if (!$stmt) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database query preparation failed."
    ]);

    exit;
}


// =====================================================
// BIND
// =====================================================

mysqli_stmt_bind_param(
    $stmt,
    "idd",
    $user_id,
    $latitude,
    $longitude
);


// =====================================================
// EXECUTE
// =====================================================

if (mysqli_stmt_execute($stmt)) {

    $location_id = mysqli_insert_id($conn);

    echo json_encode([
        "success" => true,
        "message" => "Current location saved.",
        "location_id" => $location_id,
        "latitude" => $latitude,
        "longitude" => $longitude
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Location could not be saved."
    ]);
}


mysqli_stmt_close($stmt);

mysqli_close($conn);

?>
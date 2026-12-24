<?php

session_start();

header("Content-Type: application/json; charset=UTF-8");


// =====================================================
// DATABASE CONNECTION
// =====================================================

require_once __DIR__ . "/includes/db.php";


// =====================================================
// CHECK DATABASE CONNECTION
// =====================================================

if (!isset($conn) || !$conn) {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed."
    ]);

    exit;
}


// =====================================================
// ACTION
// =====================================================

$action = $_GET["action"] ?? "";


// =====================================================
// ACTION 1
// GET USERS HAVING LOCATION
// =====================================================

if ($action === "users") {

    /*
     * Every user ki latest location nikalenge.
     *
     * users.id
     *       ↓
     * location_history.user_id
     */

    $sql = "

        SELECT

            u.id AS user_id,

            u.full_name,

            u.email,

            u.phone,

            u.profile_image,

            u.address,

            lh.latitude,

            lh.longitude,

            lh.location_address,

            lh.recorded_at

        FROM users u

        INNER JOIN location_history lh

            ON lh.id = (

                SELECT MAX(lh2.id)

                FROM location_history lh2

                WHERE lh2.user_id = u.id

            )

        ORDER BY lh.recorded_at DESC

    ";


    $result = mysqli_query($conn, $sql);


    if (!$result) {

        http_response_code(500);

        echo json_encode([

            "success" => false,

            "message" =>
                "Unable to load users: "
                . mysqli_error($conn)

        ]);

        exit;

    }


    $users = [];


    while ($row = mysqli_fetch_assoc($result)) {

        $users[] = [

            "user_id" =>
                (int) $row["user_id"],

            "full_name" =>
                $row["full_name"],

            "email" =>
                $row["email"],

            "phone" =>
                $row["phone"],

            "profile_image" =>
                $row["profile_image"],

            "address" =>
                $row["address"],

            "latitude" =>
                (float) $row["latitude"],

            "longitude" =>
                (float) $row["longitude"],

            "location_address" =>
                $row["location_address"],

            "recorded_at" =>
                $row["recorded_at"]

        ];

    }


    echo json_encode([

        "success" => true,

        "users" => $users

    ], JSON_UNESCAPED_UNICODE);


    mysqli_free_result($result);

    mysqli_close($conn);

    exit;
}


// =====================================================
// ACTION 2
// GET LATEST LOCATION OF ONE USER
// =====================================================

if ($action === "latest") {


    $user_id =

        isset($_GET["user_id"])

        ? (int) $_GET["user_id"]

        : 0;


    // -------------------------------------------------
    // CHECK USER ID
    // -------------------------------------------------

    if ($user_id <= 0) {

        http_response_code(400);

        echo json_encode([

            "success" => false,

            "message" =>
                "Invalid user ID."

        ]);

        exit;

    }


    // =================================================
    // GET USER + LATEST LOCATION
    // =================================================

    $sql = "

        SELECT

            u.id AS user_id,

            u.full_name,

            u.email,

            u.phone,

            u.profile_image,

            u.address,

            lh.id AS location_id,

            lh.latitude,

            lh.longitude,

            lh.location_address,

            lh.recorded_at

        FROM users u

        INNER JOIN location_history lh

            ON lh.id = (

                SELECT MAX(lh2.id)

                FROM location_history lh2

                WHERE lh2.user_id = u.id

            )

        WHERE u.id = ?

        LIMIT 1

    ";


    // -------------------------------------------------
    // PREPARE
    // -------------------------------------------------

    $stmt = mysqli_prepare(
        $conn,
        $sql
    );


    if (!$stmt) {

        http_response_code(500);

        echo json_encode([

            "success" => false,

            "message" =>
                "Database query preparation failed."

        ]);

        exit;

    }


    // -------------------------------------------------
    // BIND USER ID
    // -------------------------------------------------

    mysqli_stmt_bind_param(
        $stmt,
        "i",
        $user_id
    );


    // -------------------------------------------------
    // EXECUTE
    // -------------------------------------------------

    mysqli_stmt_execute($stmt);


    // -------------------------------------------------
    // GET RESULT
    // -------------------------------------------------

    $result =
        mysqli_stmt_get_result($stmt);


    $row =
        mysqli_fetch_assoc($result);


    // -------------------------------------------------
    // USER / LOCATION NOT FOUND
    // -------------------------------------------------

    if (!$row) {

        echo json_encode([

            "success" => true,

            "location" => null,

            "message" =>
                "No location found for this user."

        ]);

        mysqli_stmt_close($stmt);

        mysqli_close($conn);

        exit;

    }


    // =================================================
    // SEND COMPLETE DATA
    // =================================================

    echo json_encode([

        "success" => true,

        "location" => [

            // USER INFORMATION
            "user_id" =>
                (int) $row["user_id"],

            "full_name" =>
                $row["full_name"],

            "email" =>
                $row["email"],

            "phone" =>
                $row["phone"],

            "profile_image" =>
                $row["profile_image"],

            "address" =>
                $row["address"],


            // LOCATION INFORMATION
            "location_id" =>
                (int) $row["location_id"],

            "latitude" =>
                (float) $row["latitude"],

            "longitude" =>
                (float) $row["longitude"],

            "location_address" =>
                $row["location_address"],

            "recorded_at" =>
                $row["recorded_at"]

        ]

    ], JSON_UNESCAPED_UNICODE);


    mysqli_stmt_close($stmt);

    mysqli_close($conn);

    exit;
}


// =====================================================
// INVALID ACTION
// =====================================================

http_response_code(400);

echo json_encode([

    "success" => false,

    "message" =>
        "Invalid action."

]);

mysqli_close($conn);

?>
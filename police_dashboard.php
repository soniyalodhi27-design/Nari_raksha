<?php

session_start();

require_once __DIR__ . "/includes/db.php";

if (!isset($conn) || !$conn) {
    die("Database connection failed.");
}


/* =====================================================
   STATUS UPDATE API
===================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_status"])) {

    header("Content-Type: application/json");

    $alert_id = isset($_POST["alert_id"])
        ? (int) $_POST["alert_id"]
        : 0;

    $status = isset($_POST["status"])
        ? trim($_POST["status"])
        : "";

    $allowed_status = [
        "pending",
        "received",
        "responding",
        "resolved",
        "cancelled"
    ];

    if ($alert_id <= 0) {

        echo json_encode([
            "success" => false,
            "message" => "Invalid alert ID."
        ]);

        exit;
    }

    if (!in_array($status, $allowed_status, true)) {

        echo json_encode([
            "success" => false,
            "message" => "Invalid status."
        ]);

        exit;
    }


    /* ---------------------------------------------
       Update SOS status
    --------------------------------------------- */

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE sos_alerts
         SET status = ?,
             resolved_at = CASE
                 WHEN ? = 'resolved'
                 THEN NOW()
                 ELSE resolved_at
             END
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "ssi",
        $status,
        $status,
        $alert_id
    );

    $updated = mysqli_stmt_execute($stmt);

    mysqli_stmt_close($stmt);


    if (!$updated) {

        echo json_encode([
            "success" => false,
            "message" => "Unable to update alert."
        ]);

        exit;
    }


    /* ---------------------------------------------
       Save action in alert_history
    --------------------------------------------- */

    $police_id = isset($_SESSION["police_id"])
        ? (int) $_SESSION["police_id"]
        : null;


    if ($police_id > 0) {

        $action = "Status changed to " . $status;

        $history_stmt = mysqli_prepare(
            $conn,
            "INSERT INTO alert_history
            (alert_id, police_id, action, response_message, action_time)
            VALUES (?, ?, ?, ?, NOW())"
        );

        $response_message =
            "SOS alert status updated by police.";

        mysqli_stmt_bind_param(
            $history_stmt,
            "iiss",
            $alert_id,
            $police_id,
            $action,
            $response_message
        );

        mysqli_stmt_execute($history_stmt);

        mysqli_stmt_close($history_stmt);
    }


    echo json_encode([
        "success" => true,
        "message" => "SOS status updated successfully."
    ]);

    exit;
}


/* =====================================================
   GET SOS ALERTS
===================================================== */

$alerts = [];

$sql = "
    SELECT
        s.id,
        s.user_id,
        s.latitude,
        s.longitude,
        s.location_address,
        s.message,
        s.status,
        s.created_at,

        u.full_name,
        u.phone,
        u.email

    FROM sos_alerts s

    LEFT JOIN users u
        ON u.id = s.user_id

    ORDER BY
        CASE
            WHEN s.status = 'pending' THEN 1
            WHEN s.status = 'received' THEN 2
            WHEN s.status = 'responding' THEN 3
            WHEN s.status = 'resolved' THEN 4
            ELSE 5
        END,

        s.created_at DESC
";

$result = mysqli_query($conn, $sql);

if ($result) {

    while ($row = mysqli_fetch_assoc($result)) {

        $alerts[] = $row;
    }
}


/* =====================================================
   STATISTICS
===================================================== */

$total_alerts = 0;
$pending_alerts = 0;
$responding_alerts = 0;
$resolved_alerts = 0;

foreach ($alerts as $alert) {

    $total_alerts++;

    if ($alert["status"] === "pending") {
        $pending_alerts++;
    }

    if ($alert["status"] === "responding") {
        $responding_alerts++;
    }

    if ($alert["status"] === "resolved") {
        $resolved_alerts++;
    }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta
    name="viewport"
    content="width=device-width, initial-scale=1.0"
>

<title>Nari Raksha - Police Dashboard</title>


<link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
>


<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>


<style>

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    background: #f8f9fc;

    font-family: Arial, sans-serif;

}


/* =====================================================
   SIDEBAR
===================================================== */

.sidebar {

    position: fixed;

    left: 0;
    top: 0;
    bottom: 0;

    width: 250px;

    background: linear-gradient(
        180deg,
        #ff2e63,
        #d91b50
    );

    color: white;

    padding: 20px;

    z-index: 1000;

}


.brand {

    display: flex;

    align-items: center;

    gap: 10px;

    font-size: 20px;

    font-weight: 700;

    padding: 10px 5px 25px;

    border-bottom:
        1px solid
        rgba(255,255,255,.2);

}


.brand i {

    font-size: 24px;

}


.nav-menu {

    margin-top: 25px;

}


.nav-menu a {

    display: flex;

    align-items: center;

    gap: 12px;

    color: rgba(255,255,255,.85);

    text-decoration: none;

    padding: 13px 12px;

    border-radius: 10px;

    margin-bottom: 7px;

    transition: .2s;

}


.nav-menu a:hover,

.nav-menu a.active {

    background: rgba(255,255,255,.18);

    color: white;

}


/* =====================================================
   MAIN
===================================================== */

.main {

    margin-left: 250px;

    min-height: 100vh;

}


/* =====================================================
   TOPBAR
===================================================== */

.topbar {

    background: white;

    min-height: 70px;

    padding: 15px 25px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    box-shadow:
        0 2px 10px
        rgba(0,0,0,.06);

}


.topbar h1 {

    font-size: 22px;

    margin: 0;

    font-weight: 700;

}


.online-status {

    display: flex;

    align-items: center;

    gap: 8px;

    color: #198754;

    font-size: 14px;

    font-weight: 600;

}


.online-dot {

    width: 9px;

    height: 9px;

    border-radius: 50%;

    background: #198754;

}


/* =====================================================
   CONTENT
===================================================== */

.content {

    padding: 25px;

}


/* =====================================================
   STATS
===================================================== */

.stats {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 18px;

    margin-bottom: 22px;

}


.stat-card {

    background: white;

    border-radius: 15px;

    padding: 20px;

    box-shadow:
        0 5px 20px
        rgba(0,0,0,.05);

}


.stat-icon {

    width: 45px;

    height: 45px;

    border-radius: 12px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #ffe4ec;

    color: #ff2e63;

    margin-bottom: 12px;

}


.stat-number {

    font-size: 27px;

    font-weight: 700;

}


.stat-label {

    color: #777;

    font-size: 13px;

}


/* =====================================================
   ALERT PANEL
===================================================== */

.panel {

    background: white;

    border-radius: 16px;

    box-shadow:
        0 5px 20px
        rgba(0,0,0,.05);

    overflow: hidden;

}


.panel-header {

    padding: 18px 20px;

    border-bottom:
        1px solid #eee;

    display: flex;

    justify-content: space-between;

    align-items: center;

}


.panel-title {

    font-weight: 700;

    font-size: 17px;

}


.alert-count {

    background: #ffe4ec;

    color: #ff2e63;

    padding: 5px 10px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: 700;

}


/* =====================================================
   ALERT CARD
===================================================== */

.alert-list {

    padding: 18px;

}


.alert-card {

    border: 1px solid #eee;

    border-radius: 14px;

    padding: 18px;

    margin-bottom: 14px;

    transition: .2s;

}


.alert-card:hover {

    box-shadow:
        0 8px 25px
        rgba(0,0,0,.08);

    transform: translateY(-2px);

}


.alert-top {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 12px;

}


.alert-user {

    display: flex;

    align-items: center;

    gap: 12px;

}


.user-icon {

    width: 45px;

    height: 45px;

    border-radius: 50%;

    background: #ffe4ec;

    color: #ff2e63;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 18px;

}


.user-name {

    font-weight: 700;

}


.user-phone {

    color: #777;

    font-size: 12px;

    margin-top: 3px;

}


/* =====================================================
   STATUS
===================================================== */

.status-badge {

    padding: 6px 11px;

    border-radius: 20px;

    font-size: 11px;

    font-weight: 700;

    text-transform: uppercase;

}


.status-pending {

    background: #fff3cd;

    color: #856404;

}


.status-received {

    background: #cff4fc;

    color: #055160;

}


.status-responding {

    background: #cfe2ff;

    color: #084298;

}


.status-resolved {

    background: #d1e7dd;

    color: #0f5132;

}


.status-cancelled {

    background: #e2e3e5;

    color: #41464b;

}


/* =====================================================
   DETAILS
===================================================== */

.alert-details {

    display: grid;

    grid-template-columns:
        repeat(4, 1fr);

    gap: 12px;

    margin-top: 15px;

}


.detail-box {

    background: #f8f9fc;

    border-radius: 10px;

    padding: 12px;

}


.detail-label {

    display: block;

    font-size: 10px;

    color: #888;

    margin-bottom: 5px;

}


.detail-value {

    font-size: 13px;

    font-weight: 600;

    word-break: break-word;

}


/* =====================================================
   ACTIONS
===================================================== */

.alert-actions {

    display: flex;

    gap: 8px;

    flex-wrap: wrap;

    margin-top: 16px;

}


.btn-action {

    border: none;

    padding: 9px 13px;

    border-radius: 9px;

    font-size: 12px;

    font-weight: 600;

    cursor: pointer;

}


.btn-received {

    background: #cff4fc;

    color: #055160;

}


.btn-responding {

    background: #cfe2ff;

    color: #084298;

}


.btn-resolved {

    background: #d1e7dd;

    color: #0f5132;

}


.btn-map {

    background: #ffe4ec;

    color: #d91b50;

}


.btn-action:hover {

    opacity: .8;

}


/* =====================================================
   EMPTY
===================================================== */

.empty-state {

    padding: 60px 20px;

    text-align: center;

    color: #888;

}


.empty-state i {

    font-size: 45px;

    color: #ddd;

    margin-bottom: 15px;

}


/* =====================================================
   MOBILE
===================================================== */

@media (max-width: 1100px) {

    .stats {

        grid-template-columns:
            repeat(2, 1fr);

    }

    .alert-details {

        grid-template-columns:
            repeat(2, 1fr);

    }

}


@media (max-width: 700px) {

    .sidebar {

        position: relative;

        width: 100%;

        height: auto;

    }


    .main {

        margin-left: 0;

    }


    .stats {

        grid-template-columns: 1fr;

    }


    .content {

        padding: 15px;

    }


    .alert-details {

        grid-template-columns: 1fr;

    }


    .topbar {

        gap: 10px;

        flex-direction: column;

        align-items: flex-start;

    }

}

</style>

</head>


<body>


<!-- =====================================================
     SIDEBAR
===================================================== -->

<aside class="sidebar">

    <div class="brand">

        <i class="fa-solid fa-shield-heart"></i>

        Nari Raksha

    </div>


    <nav class="nav-menu">

        <a
            href="police_dashboard.php"
            class="active"
        >

            <i class="fa-solid fa-gauge"></i>

            Dashboard

        </a>


        <a href="#alerts">

            <i class="fa-solid fa-triangle-exclamation"></i>

            SOS Alerts

        </a>


        <a href="#statistics">

            <i class="fa-solid fa-chart-simple"></i>

            Statistics

        </a>


        <a href="logout.php">

            <i class="fa-solid fa-right-from-bracket"></i>

            Logout

        </a>

    </nav>

</aside>



<!-- =====================================================
     MAIN
===================================================== -->

<div class="main">


<header class="topbar">

    <h1>

        Police SOS Dashboard

    </h1>


    <div class="online-status">

        <span class="online-dot"></span>

        System Online

    </div>

</header>



<main class="content">


<!-- =====================================================
     STATISTICS
===================================================== -->

<section
    class="stats"
    id="statistics"
>


    <div class="stat-card">

        <div class="stat-icon">

            <i class="fa-solid fa-triangle-exclamation"></i>

        </div>

        <div class="stat-number">

            <?= $total_alerts ?>

        </div>

        <div class="stat-label">

            Total SOS Alerts

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon">

            <i class="fa-solid fa-bell"></i>

        </div>

        <div class="stat-number">

            <?= $pending_alerts ?>

        </div>

        <div class="stat-label">

            Pending Alerts

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon">

            <i class="fa-solid fa-person-walking"></i>

        </div>

        <div class="stat-number">

            <?= $responding_alerts ?>

        </div>

        <div class="stat-label">

            Responding

        </div>

    </div>


    <div class="stat-card">

        <div class="stat-icon">

            <i class="fa-solid fa-circle-check"></i>

        </div>

        <div class="stat-number">

            <?= $resolved_alerts ?>

        </div>

        <div class="stat-label">

            Resolved

        </div>

    </div>


</section>



<!-- =====================================================
     SOS ALERTS
===================================================== -->

<section
    class="panel"
    id="alerts"
>


    <div class="panel-header">

        <div class="panel-title">

            <i class="fa-solid fa-triangle-exclamation text-danger"></i>

            SOS Emergency Alerts

        </div>


        <div class="alert-count">

            <?= $total_alerts ?> Alerts

        </div>

    </div>



    <div class="alert-list">


<?php if (count($alerts) === 0): ?>


        <div class="empty-state">

            <i class="fa-solid fa-shield-check"></i>

            <h5>

                No SOS Alerts

            </h5>

            <p>

                Emergency alerts will appear here.

            </p>

        </div>


<?php else: ?>


<?php foreach ($alerts as $alert): ?>


        <div
            class="alert-card"
            id="alert-<?= (int)$alert["id"] ?>"
        >


            <div class="alert-top">


                <div class="alert-user">


                    <div class="user-icon">

                        <i class="fa-solid fa-user"></i>

                    </div>


                    <div>

                        <div class="user-name">

                            <?= htmlspecialchars(
                                $alert["full_name"] ?: "Nari Raksha User"
                            ) ?>

                        </div>


                        <div class="user-phone">

                            <i class="fa-solid fa-phone"></i>

                            <?= htmlspecialchars(
                                $alert["phone"] ?: "Phone unavailable"
                            ) ?>

                        </div>

                    </div>


                </div>



                <span
                    class="status-badge status-<?= htmlspecialchars($alert["status"]) ?>"
                >

                    <?= htmlspecialchars($alert["status"]) ?>

                </span>


            </div>



            <div class="alert-details">


                <div class="detail-box">

                    <span class="detail-label">

                        ALERT ID

                    </span>

                    <span class="detail-value">

                        #<?= (int)$alert["id"] ?>

                    </span>

                </div>


                <div class="detail-box">

                    <span class="detail-label">

                        USER ID

                    </span>

                    <span class="detail-value">

                        #<?= (int)$alert["user_id"] ?>

                    </span>

                </div>


                <div class="detail-box">

                    <span class="detail-label">

                        TIME

                    </span>

                    <span class="detail-value">

                        <?= htmlspecialchars(
                            $alert["created_at"]
                        ) ?>

                    </span>

                </div>


                <div class="detail-box">

                    <span class="detail-label">

                        LOCATION

                    </span>

                    <span class="detail-value">

                        <?= htmlspecialchars(
                            $alert["location_address"] ?: "GPS Location"
                        ) ?>

                    </span>

                </div>


            </div>



            <div class="alert-details">


                <div class="detail-box">

                    <span class="detail-label">

                        LATITUDE

                    </span>

                    <span class="detail-value">

                        <?= htmlspecialchars(
                            $alert["latitude"]
                        ) ?>

                    </span>

                </div>


                <div class="detail-box">

                    <span class="detail-label">

                        LONGITUDE

                    </span>

                    <span class="detail-value">

                        <?= htmlspecialchars(
                            $alert["longitude"]
                        ) ?>

                    </span>

                </div>


                <div class="detail-box">

                    <span class="detail-label">

                        MESSAGE

                    </span>

                    <span class="detail-value">

                        <?= htmlspecialchars(
                            $alert["message"]
                        ) ?>

                    </span>

                </div>


                <div class="detail-box">

                    <span class="detail-label">

                        MAP

                    </span>

                    <span class="detail-value">

                        GPS Location

                    </span>

                </div>


            </div>



            <!-- ACTIONS -->

            <div class="alert-actions">


                <?php if (
                    $alert["status"] === "pending"
                ): ?>

                    <button
                        class="btn-action btn-received"
                        onclick="updateStatus(
                            <?= (int)$alert["id"] ?>,
                            'received'
                        )"
                    >

                        <i class="fa-solid fa-check"></i>

                        Receive Alert

                    </button>

                <?php endif; ?>



                <?php if (
                    $alert["status"] === "pending" ||
                    $alert["status"] === "received"
                ): ?>

                    <button
                        class="btn-action btn-responding"
                        onclick="updateStatus(
                            <?= (int)$alert["id"] ?>,
                            'responding'
                        )"
                    >

                        <i class="fa-solid fa-person-walking"></i>

                        Responding

                    </button>

                <?php endif; ?>



                <?php if (
                    $alert["status"] === "responding"
                ): ?>

                    <button
                        class="btn-action btn-resolved"
                        onclick="updateStatus(
                            <?= (int)$alert["id"] ?>,
                            'resolved'
                        )"
                    >

                        <i class="fa-solid fa-check-double"></i>

                        Mark Resolved

                    </button>

                <?php endif; ?>



                <?php
                $map_url =
                    "https://www.google.com/maps?q="
                    . urlencode(
                        $alert["latitude"]
                        . ","
                        . $alert["longitude"]
                    );
                ?>


                <a
                    href="<?= htmlspecialchars($map_url) ?>"
                    target="_blank"
                    class="btn-action btn-map"
                >

                    <i class="fa-solid fa-map-location-dot"></i>

                    Open Map

                </a>


                <?php if (
                    !empty($alert["phone"])
                ): ?>


                    <a
                        href="tel:<?= htmlspecialchars($alert["phone"]) ?>"
                        class="btn-action btn-map"
                    >

                        <i class="fa-solid fa-phone"></i>

                        Call User

                    </a>


                <?php endif; ?>


            </div>


        </div>


<?php endforeach; ?>


<?php endif; ?>


    </div>

</section>


</main>

</div>



<script>

/* =====================================================
   UPDATE SOS STATUS
===================================================== */

function updateStatus(alertId, status) {


    const formData = new FormData();

    formData.append(
        "update_status",
        "1"
    );

    formData.append(
        "alert_id",
        alertId
    );

    formData.append(
        "status",
        status
    );


    fetch(
        "police_dashboard.php",
        {
            method: "POST",
            body: formData,
            credentials: "same-origin"
        }
    )

    .then(function(response) {

        return response.json();

    })

    .then(function(data) {


        if (!data.success) {

            alert(
                data.message ||
                "Unable to update alert."
            );

            return;

        }


        alert(
            "SOS status updated successfully."
        );


        location.reload();

    })

    .catch(function(error) {

        console.error(error);

        alert(
            "Something went wrong while updating the alert."
        );

    });

}


/* =====================================================
   AUTO REFRESH
===================================================== */

setTimeout(function() {

    location.reload();

}, 10000);

</script>


</body>

</html>
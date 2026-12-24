<?php

session_start();

require_once __DIR__ . "/includes/db.php";

/* =========================
   LOGIN CHECK
========================= */

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION["user_id"];
$user_name = $_SESSION["user_name"] ?? "User";


/* =========================
   GET USER SOS HISTORY
========================= */

$alerts = [];

$stmt = mysqli_prepare(
    $conn,
    "SELECT
        id,
        latitude,
        longitude,
        location_address,
        message,
        status,
        created_at,
        resolved_at
     FROM sos_alerts
     WHERE user_id = ?
     ORDER BY id DESC"
);

if ($stmt) {

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {
        $alerts[] = $row;
    }

    mysqli_stmt_close($stmt);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Nari Raksha-women_safety</title>

<meta name="description"
content="Women Safety System using PHP MySQL with Live Location and SOS Alert">

<meta name="keywords"
content="Women Safety, SOS Alert, Live Location, Emergency Contact, Police">

<link rel="icon" href="images/loadingimg.png">


<!-- Bootstrap -->

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<!-- Font Awesome -->

<link
rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">


<style>

/* =========================================
   PROFESSIONAL LOADER
========================================= */


#loader {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100%;

        /* background: linear-gradient(135deg, #ffe4ec, #fff); */
        background-color: #270923;

    display: flex;
    justify-content: center;
    align-items: center;

    z-index: 99999;

    opacity: 1;
    visibility: visible;

    transition:
        opacity 0.6s ease,
        visibility 0.6s ease;
}


/* Loader Content */

.loader-content {
    width: 320px;
    max-width: 85vw;

    text-align: center;

    animation: loaderAppear 0.8s ease forwards;
}


/* Logo */

.loader-logo {
    width: 260px;
    height: 260px;
    border-radius: 50%;

    max-width: 70vw;
    max-height: 70vw;

    object-fit: contain;

    display: block;

    margin: 0 auto 25px;

    animation: logoPulse 2s ease-in-out infinite;
}


/* Loading Line */

.loader-line {
    width: 220px;
    max-width: 70vw;

    height: 3px;

    margin: 0 auto 14px;

    background: #eeeeee;

    border-radius: 50px;

    overflow: hidden;
}


/* Animated Line */

.loader-line span {
    display: block;

    width: 45%;
    height: 100%;

    background: linear-gradient(
        90deg,
        #d4145a,
        #ff6b9a
    );

    border-radius: 50px;

    animation: loadingLine 1.4s ease-in-out infinite;
}


/* Text */

.loader-text {
    font-size: 13px;

    color: #555;

    letter-spacing: 0.5px;

    font-weight: 500;
}


/* Dots */

.dots {
    display: inline-block;

    width: 18px;

    text-align: left;

    animation: dotsAnimation 1.4s infinite;
}


/* =========================================
   ANIMATIONS
========================================= */

@keyframes loaderAppear {

    from {
        opacity: 0;
        transform: scale(0.92);
    }

    to {
        opacity: 1;
        transform: scale(1);
    }

}


@keyframes logoPulse {

    0% {
        transform: scale(1);
    }

    50% {
        transform: scale(1.025);
    }

    100% {
        transform: scale(1);
    }

}


@keyframes loadingLine {

    0% {
        transform: translateX(-130%);
    }

    50% {
        transform: translateX(100%);
    }

    100% {
        transform: translateX(250%);
    }

}


@keyframes dotsAnimation {

    0% {
        opacity: 0.2;
    }

    50% {
        opacity: 1;
    }

    100% {
        opacity: 0.2;
    }

}


/* =========================================
   LOADER HIDE
========================================= */

#loader.loader-hide {
    opacity: 0;
    visibility: hidden;
}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 600px) {

    .loader-content {
        width: 260px;
    }

    .loader-logo {
        width: 210px;
        height: 210px;

        max-width: 72vw;
        max-height: 72vw;

        margin-bottom: 22px;
    }

    .loader-line {
        width: 190px;
    }

    .loader-text {
        font-size: 12px;
    }

}

/* =========================
   GLOBAL
========================= */

* {
    box-sizing: border-box;
}

body {

    margin: 0;

    font-family: Arial, sans-serif;

    background: #f8f9fc;

    color: #222;

    padding-bottom: 90px;
}


/* =========================
   TOPBAR
========================= */

.topbar {

    height: 75px;

    background: #ffffff;

    border-bottom: 1px solid #eeeeee;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 35px;

    position: sticky;

    top: 0;

    z-index: 1000;
}


.topbar-logo {

    height: 55px;

    width: auto;

    max-width: 190px;

    object-fit: contain;

    display: block;
        border-radius: 30px;
}


.profile-btn {

    text-decoration: none;

    color: #333;

    background: #ffffff;

    border: 1px solid #eeeeee;

    padding: 10px 16px;

    border-radius: 12px;

    font-weight: 600;

    transition: .3s;
}


.profile-btn:hover {

    color: #ff2e63;

    border-color: #ff2e63;
}


/* =========================
   MAIN
========================= */

.main {

    max-width: 1200px;

    margin: auto;

    padding: 40px 25px;
}


.page-heading {

    margin-bottom: 30px;
}


.page-heading h1 {

    font-size: 32px;

    font-weight: 800;

    margin-bottom: 8px;
}


.page-heading p {

    color: #777;

    margin: 0;
}


/* =========================
   SUMMARY
========================= */

.summary-card {

    background: #ffffff;

    border-radius: 18px;

    padding: 22px;

    margin-bottom: 25px;

    box-shadow: 0 7px 25px rgba(0,0,0,.05);

    display: flex;

    align-items: center;

    gap: 18px;
}


.summary-icon {

    width: 55px;

    height: 55px;

    border-radius: 15px;

    background: #ffe4ec;

    color: #ff2e63;

    display: flex;

    align-items: center;

    justify-content: center;

    font-size: 23px;
}


.summary-title {

    color: #777;

    font-size: 13px;

    margin-bottom: 3px;
}


.summary-number {

    font-size: 25px;

    font-weight: 800;
}


/* =========================
   ALERT CARD
========================= */

.alert-card {

    background: #ffffff;

    border-radius: 18px;

    padding: 22px;

    margin-bottom: 18px;

    box-shadow: 0 7px 25px rgba(0,0,0,.05);

    border-left: 5px solid #ff2e63;

    transition: .25s;
}


.alert-card:hover {

    transform: translateY(-2px);

    box-shadow: 0 12px 30px rgba(255,46,99,.10);
}


.alert-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 15px;

    margin-bottom: 18px;
}


.alert-id {

    font-weight: 800;

    font-size: 17px;
}


.alert-date {

    color: #777;

    font-size: 13px;
}


/* =========================
   STATUS
========================= */

.status-badge {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 7px 12px;

    border-radius: 30px;

    font-size: 12px;

    font-weight: 700;
}


.status-pending {

    background: #fff4d6;

    color: #a16207;
}


.status-received {

    background: #e8f3ff;

    color: #2563eb;
}


.status-responding {

    background: #fff0df;

    color: #ea580c;
}


.status-resolved {

    background: #e9fff2;

    color: #15803d;
}


.status-cancelled {

    background: #fff0f0;

    color: #dc2626;
}


/* =========================
   DETAILS
========================= */

.alert-details {

    display: grid;

    grid-template-columns: repeat(2, 1fr);

    gap: 15px;

    margin-bottom: 20px;
}


.detail-box {

    background: #f8f9fc;

    border-radius: 12px;

    padding: 13px 15px;
}


.detail-label {

    color: #888;

    font-size: 12px;

    margin-bottom: 5px;
}


.detail-value {

    color: #333;

    font-size: 14px;

    font-weight: 600;

    word-break: break-word;
}


.detail-value i {

    color: #ff2e63;

    margin-right: 5px;
}


/* =========================
   ACTIONS
========================= */

.alert-actions {

    display: flex;

    gap: 10px;

    flex-wrap: wrap;
}


.map-btn {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    text-decoration: none;

    background: #ffe4ec;

    color: #ff2e63;

    padding: 10px 16px;

    border-radius: 10px;

    font-size: 13px;

    font-weight: 700;

    transition: .25s;
}


.map-btn:hover {

    background: #ff2e63;

    color: #ffffff;
}


/* =========================
   EMPTY
========================= */

.empty-box {

    background: #ffffff;

    border-radius: 20px;

    padding: 70px 20px;

    text-align: center;

    box-shadow: 0 7px 25px rgba(0,0,0,.05);
}


.empty-box i {

    font-size: 55px;

    color: #ffb3c7;

    margin-bottom: 18px;
}


.empty-box h3 {

    font-size: 22px;

    margin-bottom: 8px;
}


.empty-box p {

    color: #777;

    margin: 0;
}


/* =========================
   BOTTOM NAVIGATION
========================= */

.bottom-nav {

    position: fixed;

    left: 0;

    right: 0;

    bottom: 0;

    width: 100%;

    height: 76px;

    background: #ffffff;

    border-top: 1px solid #eeeeee;

    box-shadow: 0 -5px 20px rgba(0,0,0,.06);

    display: flex;

    align-items: stretch;

    z-index: 9999;
}


.bottom-nav a {

    width: 20%;

    flex: 1;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    gap: 5px;

    text-decoration: none;

    color: #777;

    font-size: 13px;

    font-weight: 600;

    transition: all .25s ease;
}


.bottom-nav a i {

    font-size: 21px;

    transition: .25s ease;
}


.bottom-nav a:hover {

    color: #ff2e63;

    background: #fff7f9;
}


.bottom-nav a.active {

    color: #ff2e63;
}


.bottom-nav a.active i {

    transform: scale(1.12);
}


/* =========================
   MOBILE
========================= */

@media (max-width: 700px) {

    .topbar {

        padding: 0 15px;
    }


    .main {

        padding: 25px 15px 30px;
    }


    .page-heading h1 {

        font-size: 26px;
    }


    .alert-header {

        align-items: flex-start;

        flex-direction: column;
    }


    .alert-details {

        grid-template-columns: 1fr;
    }


    .bottom-nav {

        height: 68px;
    }


    .bottom-nav a {

        width: 20%;

        font-size: 11px;
    }


    .bottom-nav a i {

        font-size: 18px;
    }


    .profile-btn span {

        display: none;
    }
}

</style>

</head>


<body>

<div id="loader">

    <div class="loader-content">

        <img
            src="images/loadingimg.png"
            alt="Nari Raksha"
            class="loader-logo"
        >

        <div class="loader-line">
            <span></span>
        </div>

        <div class="loader-text">
            Your safety is our priority...
            <span class="dots">...</span>
        </div>

    </div>

</div>


<!-- =========================
     TOPBAR
========================= -->

<div class="topbar">

    <a href="emergency_sos.php">

        <img
            src="images/logo.png"
            alt="Nari Raksha"
            class="topbar-logo"
        >

    </a>


    <a href="profile.php"
       class="profile-btn">

        <i class="fa-solid fa-user"></i>

        <?= htmlspecialchars($user_name) ?>

    </a>

</div>


<!-- =========================
     MAIN
========================= -->

<div class="main">


    <div class="page-heading">

        <h1>

            <i
                class="fa-solid fa-clock-rotate-left"
                style="color:#ff2e63;"
            ></i>

            Alert History

        </h1>


        <p>

            View your previous emergency SOS alerts and their current status.

        </p>

    </div>


    <!-- SUMMARY -->

    <div class="summary-card">

        <div class="summary-icon">

            <i class="fa-solid fa-bell"></i>

        </div>


        <div>

            <div class="summary-title">
                Total SOS Alerts
            </div>

            <div class="summary-number">
                <?= count($alerts) ?>
            </div>

        </div>

    </div>


    <!-- =========================
         ALERT LIST
    ========================= -->

    <?php if (count($alerts) > 0): ?>


        <?php foreach ($alerts as $alert): ?>


            <?php

            $status = strtolower($alert["status"] ?? "pending");

            $status_class = "status-pending";

            $status_icon = "fa-clock";

            $status_text = "Pending";


            if ($status === "received") {

                $status_class = "status-received";

                $status_icon = "fa-check";

                $status_text = "Received";

            } elseif ($status === "responding") {

                $status_class = "status-responding";

                $status_icon = "fa-person-running";

                $status_text = "Responding";

            } elseif ($status === "resolved") {

                $status_class = "status-resolved";

                $status_icon = "fa-circle-check";

                $status_text = "Resolved";

            } elseif ($status === "cancelled") {

                $status_class = "status-cancelled";

                $status_icon = "fa-xmark";

                $status_text = "Cancelled";
            }


            $latitude = $alert["latitude"];

            $longitude = $alert["longitude"];


            $map_url =
                "https://www.google.com/maps/search/?api=1&query="
                . urlencode($latitude . "," . $longitude);

            ?>


            <div class="alert-card">


                <div class="alert-header">


                    <div>

                        <div class="alert-id">

                            <i
                                class="fa-solid fa-triangle-exclamation"
                                style="color:#ff2e63;"
                            ></i>

                            SOS Alert #<?= (int)$alert["id"] ?>

                        </div>


                        <div class="alert-date">

                            <i class="fa-regular fa-calendar"></i>

                            <?= date(
                                "d M Y, h:i A",
                                strtotime($alert["created_at"])
                            ) ?>

                        </div>

                    </div>


                    <div>

                        <span
                            class="status-badge <?= $status_class ?>"
                        >

                            <i
                                class="fa-solid <?= $status_icon ?>"
                            ></i>

                            <?= $status_text ?>

                        </span>

                    </div>

                </div>


                <!-- DETAILS -->

                <div class="alert-details">


                    <div class="detail-box">

                        <div class="detail-label">
                            Location
                        </div>

                        <div class="detail-value">

                            <i class="fa-solid fa-location-dot"></i>

                            <?= htmlspecialchars(
                                $alert["location_address"]
                                ?: "GPS Location"
                            ) ?>

                        </div>

                    </div>


                    <div class="detail-box">

                        <div class="detail-label">
                            Message
                        </div>

                        <div class="detail-value">

                            <i class="fa-solid fa-message"></i>

                            <?= htmlspecialchars(
                                $alert["message"]
                                ?: "Emergency SOS Alert"
                            ) ?>

                        </div>

                    </div>


                    <div class="detail-box">

                        <div class="detail-label">
                            Latitude
                        </div>

                        <div class="detail-value">

                            <?= htmlspecialchars(
                                $latitude
                            ) ?>

                        </div>

                    </div>


                    <div class="detail-box">

                        <div class="detail-label">
                            Longitude
                        </div>

                        <div class="detail-value">

                            <?= htmlspecialchars(
                                $longitude
                            ) ?>

                        </div>

                    </div>


                </div>


                <!-- ACTION -->

                <div class="alert-actions">

                    <a
                        href="<?= htmlspecialchars($map_url) ?>"
                        target="_blank"
                        class="map-btn"
                    >

                        <i class="fa-solid fa-map-location-dot"></i>

                        View Location

                    </a>

                </div>


            </div>


        <?php endforeach; ?>


    <?php else: ?>


        <div class="empty-box">

            <i class="fa-solid fa-clock-rotate-left"></i>

            <h3>
                No SOS Alerts Yet
            </h3>

            <p>
                Your emergency SOS history will appear here.
            </p>

        </div>


    <?php endif; ?>


</div>


<!-- =========================
     BOTTOM NAVIGATION
========================= -->

<div class="bottom-nav">

    <a href="emergency_sos.php">

        <i class="fa-solid fa-house"></i>

        <span>Home</span>

    </a>


    <a href="emergency_contacts.php">

        <i class="fa-solid fa-users"></i>

        <span>Contacts</span>

    </a>


    <a href="share_location.php">

        <i class="fa-solid fa-location-dot"></i>

        <span>Location</span>

    </a>


    <a href="alert_history.php"
       class="active">

        <i class="fa-solid fa-clock-rotate-left"></i>

        <span>History</span>

    </a>


    <a href="profile.php">

        <i class="fa-solid fa-user"></i>

        <span>Profile</span>

    </a>

</div>
<script src="js/script.js"></script>

</body>

</html>
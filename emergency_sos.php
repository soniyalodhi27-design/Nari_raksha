<?php
// =====================================================
// NARI RAKSHA
// EMERGENCY SOS SYSTEM
// =====================================================

session_start();

require_once __DIR__ . "/includes/db.php";

// =====================================================
// LOGIN CHECK
// =====================================================

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// =====================================================
// USER DATA
// =====================================================

$user_id = (int) $_SESSION["user_id"];

$user_name  = $_SESSION["user_name"] ?? "User";
$user_email = $_SESSION["user_email"] ?? "";
$user_phone = $_SESSION["user_phone"] ?? "";

$profile_image = $_SESSION["profile_image"] ?? "";

// =====================================================
// PROFILE IMAGE
// =====================================================

$profile_image_url = "";

if (!empty($profile_image)) {
    $profile_image_url =
        "uploads/profile/" .
        htmlspecialchars($profile_image);
}

// =====================================================
// AJAX SOS REQUEST
// =====================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    header("Content-Type: application/json");

    // -------------------------------------------------
    // Get POST data
    // -------------------------------------------------

    $latitude  = isset($_POST["latitude"])
        ? trim($_POST["latitude"])
        : "";

    $longitude = isset($_POST["longitude"])
        ? trim($_POST["longitude"])
        : "";

    $location_address = isset($_POST["location_address"])
        ? trim($_POST["location_address"])
        : "";

    $message = "Emergency SOS Alert";

    // -------------------------------------------------
    // Validate location
    // -------------------------------------------------

    if (
        $latitude === "" ||
        $longitude === "" ||
        !is_numeric($latitude) ||
        !is_numeric($longitude)
    ) {

        echo json_encode([
            "success" => false,
            "message" => "Current location could not be detected."
        ]);

        exit;
    }

    // -------------------------------------------------
    // Convert values
    // -------------------------------------------------

    $latitude  = (float) $latitude;
    $longitude = (float) $longitude;

    // -------------------------------------------------
    // Basic coordinate validation
    // -------------------------------------------------

    if (
        $latitude < -90 ||
        $latitude > 90 ||
        $longitude < -180 ||
        $longitude > 180
    ) {

        echo json_encode([
            "success" => false,
            "message" => "Invalid location coordinates."
        ]);

        exit;
    }

    // -------------------------------------------------
    // Insert SOS Alert
    // -------------------------------------------------

    $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO sos_alerts
        (
            user_id,
            latitude,
            longitude,
            location_address,
            message,
            status,
            created_at
        )
        VALUES
        (?, ?, ?, ?, ?, 'pending', NOW())"
    );

    if (!$stmt) {

        echo json_encode([
            "success" => false,
            "message" => "Unable to prepare SOS request."
        ]);

        exit;
    }

    mysqli_stmt_bind_param(
        $stmt,
        "iddss",
        $user_id,
        $latitude,
        $longitude,
        $location_address,
        $message
    );

    $saved = mysqli_stmt_execute($stmt);

    if (!$saved) {

        mysqli_stmt_close($stmt);

        echo json_encode([
            "success" => false,
            "message" => "SOS alert could not be saved."
        ]);

        exit;
    }

    // -------------------------------------------------
    // Get generated alert ID
    // -------------------------------------------------

    $alert_id = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    // -------------------------------------------------
    // Save Location History
    // -------------------------------------------------

    $location_stmt = mysqli_prepare(
        $conn,
        "INSERT INTO location_history
        (
            user_id,
            alert_id,
            latitude,
            longitude,
            location_address,
            recorded_at
        )
        VALUES
        (?, ?, ?, ?, ?, NOW())"
    );

    if ($location_stmt) {

        mysqli_stmt_bind_param(
            $location_stmt,
            "iidds",
            $user_id,
            $alert_id,
            $latitude,
            $longitude,
            $location_address
        );

        mysqli_stmt_execute($location_stmt);

        mysqli_stmt_close($location_stmt);
    }

    // -------------------------------------------------
    // Success
    // -------------------------------------------------

    echo json_encode([
        "success" => true,
        "message" => "SOS alert sent successfully.",
        "alert_id" => $alert_id,
        "latitude" => $latitude,
        "longitude" => $longitude
    ]);

    exit;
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

   <title>Nari Raksha-women_safety</title>

<meta name="description"
content="Women Safety System using PHP MySQL with Live Location and SOS Alert">

<meta name="keywords"
content="Women Safety, SOS Alert, Live Location, Emergency Contact, Police">

<link rel="icon" href="images/loadingimg.png">

    <meta
        name="description"
        content="Nari Raksha Emergency SOS and Live Location System"
    >

    <!-- Bootstrap -->

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Font Awesome -->

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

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

        /* =====================================================
           GENERAL
        ===================================================== */

        * {
            box-sizing: border-box;
        }

        body {

            margin: 0;

            min-height: 100vh;

            background: #f8f9fc;

            font-family:
                Arial,
                sans-serif;

            padding-bottom: 85px;

        }


        /* =====================================================
           TOP BAR
        ===================================================== */

        .topbar {

            background: #ffffff;

            padding: 15px 18px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            box-shadow:
                0 3px 15px
                rgba(0, 0, 0, 0.08);

            position: sticky;

            top: 0;

            z-index: 1000;

        }


        .brand {

            display: flex;

            align-items: center;

        }


        .brand a {

            display: flex;

            align-items: center;

            text-decoration: none;

        }


        .topbar-logo {

            height: 55px;

            width: auto;

            max-width: 190px;

            object-fit: contain;

            display: block;

            transition: 0.3s ease;

            border-radius: 30px;

        }


        .topbar-logo:hover {

            transform: scale(1.03);

        }


        /* =====================================================
           PROFILE
        ===================================================== */

        .profile-button {

            width: 42px;

            height: 42px;

            border-radius: 50%;

            overflow: hidden;

            border: 2px solid #ff2e63;

            background: #ffe4ec;

            display: flex;

            align-items: center;

            justify-content: center;

            color: #ff2e63;

            text-decoration: none;

        }


        .profile-button img {

            width: 100%;

            height: 100%;

            object-fit: cover;

        }


        /* =====================================================
           MAIN
        ===================================================== */

        .sos-container {

            max-width: 850px;

            margin: auto;

            padding: 25px 15px;

        }


        /* =====================================================
           HEADER CARD
        ===================================================== */

        .sos-header {

            background:
                linear-gradient(
                    135deg,
                    #ff2e63,
                    #ff5f8a
                );

            color: white;

            border-radius: 24px;

            padding: 25px;

            margin-bottom: 20px;

            box-shadow:
                0 15px 35px
                rgba(255, 46, 99, 0.20);

        }


        .sos-header h2 {

            margin: 0 0 7px;

            font-size: 25px;

            font-weight: 800;

        }


        .sos-header p {

            margin: 0;

            opacity: 0.92;

            font-size: 14px;

        }


        /* =====================================================
           SOS CARD
        ===================================================== */

        .sos-card {

            background: #ffffff;

            border-radius: 25px;

            padding: 35px 20px;

            text-align: center;

            box-shadow:
                0 10px 30px
                rgba(0, 0, 0, 0.07);

        }


        .sos-icon {

            width: 65px;

            height: 65px;

            margin: auto;

            border-radius: 50%;

            display: flex;

            align-items: center;

            justify-content: center;

            background: #ffe4ec;

            color: #ff2e63;

            font-size: 28px;

            margin-bottom: 12px;

        }


        .sos-title {

            font-size: 23px;

            font-weight: 800;

            color: #222;

            margin-bottom: 5px;

        }


        .sos-subtitle {

            color: #777;

            font-size: 14px;

            margin-bottom: 28px;

        }


        /* =====================================================
           SOS BUTTON
        ===================================================== */

        .sos-button-wrapper {

            position: relative;

            width: 190px;

            height: 190px;

            margin: 0 auto 25px;

            display: flex;

            align-items: center;

            justify-content: center;

        }


        .sos-ring {

            position: absolute;

            width: 190px;

            height: 190px;

            border-radius: 50%;

            border: 2px solid rgba(255, 46, 99, 0.18);

            animation: pulseRing 2s infinite;

        }


        .sos-ring-two {

            position: absolute;

            width: 170px;

            height: 170px;

            border-radius: 50%;

            border: 2px solid rgba(255, 46, 99, 0.15);

            animation: pulseRing 2s infinite 0.5s;

        }


        @keyframes pulseRing {

            0% {

                transform: scale(0.85);

                opacity: 0.8;

            }

            100% {

                transform: scale(1.15);

                opacity: 0;

            }

        }


        .sos-button {

            position: relative;

            z-index: 5;

            width: 145px;

            height: 145px;

            border-radius: 50%;

            border: 8px solid #ffe0e8;

            background:
                linear-gradient(
                    145deg,
                    #ff2e63,
                    #ff174f
                );

            color: #ffffff;

            font-size: 23px;

            font-weight: 800;

            cursor: pointer;

            box-shadow:
                0 15px 35px
                rgba(255, 46, 99, 0.38);

            transition: 0.25s ease;

        }


        .sos-button:hover {

            transform: scale(1.04);

        }


        .sos-button:active {

            transform: scale(0.94);

        }


        .sos-button:disabled {

            opacity: 0.7;

            cursor: not-allowed;

            transform: none;

        }


        .sos-button i {

            display: block;

            font-size: 36px;

            margin-bottom: 5px;

        }


        /* =====================================================
           LOCATION BOX
        ===================================================== */

        .location-box {

            background: #fff7f9;

            border: 1px solid #ffe0e8;

            border-radius: 18px;

            padding: 16px;

            text-align: left;

            margin-top: 10px;

        }


        .location-heading {

            display: flex;

            align-items: center;

            gap: 10px;

            color: #ff2e63;

            font-weight: 700;

            margin-bottom: 10px;

        }


        .location-heading i {

            font-size: 20px;

        }


        .location-status {

            font-size: 13px;

            color: #777;

        }


        .coordinates {

            display: none;

            margin-top: 10px;

            font-size: 12px;

            color: #555;

            word-break: break-all;

        }


        /* =====================================================
           STATUS
        ===================================================== */

        .status-box {

            display: none;

            margin-top: 20px;

            padding: 16px;

            border-radius: 16px;

            font-size: 14px;

            font-weight: 600;

        }


        .status-success {

            background: #eafaf1;

            border: 1px solid #bce8cf;

            color: #16834b;

        }


        .status-error {

            background: #fff0f3;

            border: 1px solid #ffc8d5;

            color: #d92951;

        }


        .status-loading {

            background: #fff7e8;

            border: 1px solid #ffe0a8;

            color: #a66a00;

        }


        /* =====================================================
           INFO
        ===================================================== */

        .info-grid {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 12px;

            margin-top: 20px;

        }


        .info-card {

            background: #ffffff;

            border-radius: 18px;

            padding: 18px 10px;

            text-align: center;

            box-shadow:
                0 6px 20px
                rgba(0, 0, 0, 0.05);

        }


        .info-card i {

            color: #ff2e63;

            font-size: 21px;

            margin-bottom: 8px;

        }


        .info-card h6 {

            margin: 0 0 4px;

            font-weight: 700;

            font-size: 14px;

        }


        .info-card p {

            margin: 0;

            color: #777;

            font-size: 11px;

        }


/* =========================
   COMMON BOTTOM NAVIGATION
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
    box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.06);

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

    transition: all 0.25s ease;
}

.bottom-nav a i {
    font-size: 21px;
    transition: 0.25s ease;
}

/* Hover */

.bottom-nav a:hover {
    color: #ff2e63;
    background: #fff7f9;
}

/* Active */

.bottom-nav a.active {
    color: #ff2e63;
}

.bottom-nav a.active i {
    transform: scale(1.12);
}


/* =========================
   MOBILE
========================= */

@media (max-width: 600px) {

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

<!-- =====================================================
     TOP BAR
===================================================== -->

<header class="topbar">

    <div class="brand">

        <a href="index.php">

            <img
                src="images/logo.png"
                alt="Nari Raksha"
                class="topbar-logo"
            >

        </a>

    </div>


    <a
        href="profile.php"
        class="profile-button"
    >

        <?php if (!empty($profile_image_url)): ?>

            <img
                src="<?php echo $profile_image_url; ?>"
                alt="Profile"
            >

        <?php else: ?>

            <i class="fa-solid fa-user"></i>

        <?php endif; ?>

    </a>

</header>


<!-- =====================================================
     MAIN
===================================================== -->

<main class="sos-container">


    <!-- HEADER -->

    <section class="sos-header">

        <h2>

            Emergency SOS

        </h2>

        <p>

            Your current location will be shared with the safety system when you send an SOS alert.

        </p>

    </section>


    <!-- SOS CARD -->

    <section class="sos-card">


        <div class="sos-icon">

            <i class="fa-solid fa-shield-heart"></i>

        </div>


        <div class="sos-title">

            Need Emergency Help?

        </div>


        <div class="sos-subtitle">

            Press the SOS button only when you need immediate assistance.

        </div>


        <!-- SOS BUTTON -->

        <div class="sos-button-wrapper">

            <div class="sos-ring"></div>

            <div class="sos-ring-two"></div>


            <button
                type="button"
                class="sos-button"
                id="sosButton"
            >

                <i class="fa-solid fa-triangle-exclamation"></i>

                SOS

            </button>

        </div>


        <!-- LOCATION -->

        <div class="location-box">

            <div class="location-heading">

                <i class="fa-solid fa-location-dot"></i>

                Current Location

            </div>


            <div
                class="location-status"
                id="locationStatus"
            >

                Location will be detected when you press SOS.

            </div>


            <div
                class="coordinates"
                id="coordinates"
            >

            </div>

        </div>


        <!-- STATUS -->

        <div
            id="statusBox"
            class="status-box"
        >

        </div>


    </section>


    <!-- INFO -->

    <div class="info-grid">


        <div class="info-card">

            <i class="fa-solid fa-location-crosshairs"></i>

            <h6>Live Location</h6>

            <p>
                Current GPS coordinates
            </p>

        </div>


        <div class="info-card">

            <i class="fa-solid fa-database"></i>

            <h6>Alert Record</h6>

            <p>
                Alert saved securely
            </p>

        </div>


        <div class="info-card">

            <i class="fa-solid fa-clock"></i>

            <h6>Alert Status</h6>

            <p>
                Track your SOS alert
            </p>

        </div>


    </div>


</main>


<!-- =====================================================
     BOTTOM NAVIGATION
===================================================== -->

<div class="bottom-nav">

    <a href="emergency_sos.php" class="active">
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

    <a href="alert_history.php">
        <i class="fa-solid fa-clock-rotate-left"></i>
        <span>History</span>
    </a>

    <a href="profile.php">
        <i class="fa-solid fa-user"></i>
        <span>Profile</span>
    </a>

</div>


<!-- =====================================================
     JAVASCRIPT
===================================================== -->

<script>

const sosButton =
    document.getElementById("sosButton");

const locationStatus =
    document.getElementById("locationStatus");

const coordinates =
    document.getElementById("coordinates");

const statusBox =
    document.getElementById("statusBox");


// =====================================================
// SHOW STATUS
// =====================================================

function showStatus(message, type) {

    statusBox.style.display = "block";

    statusBox.className =
        "status-box status-" + type;

    statusBox.innerHTML = message;

}


// =====================================================
// SOS BUTTON
// =====================================================

sosButton.addEventListener(
    "click",
    function () {


        const confirmed = confirm(
            "Are you sure you want to send an emergency SOS alert?"
        );


        if (!confirmed) {

            return;

        }


        // -------------------------------------------------
        // Browser GPS Support
        // -------------------------------------------------

        if (!navigator.geolocation) {

            showStatus(
                "Your browser does not support location services.",
                "error"
            );

            return;

        }


        // -------------------------------------------------
        // Loading
        // -------------------------------------------------

        sosButton.disabled = true;

        sosButton.innerHTML =
            '<i class="fa-solid fa-spinner fa-spin"></i> WAIT';

        locationStatus.innerHTML =
            "Detecting your current location...";

        showStatus(
            '<i class="fa-solid fa-spinner fa-spin"></i> Getting your location and sending SOS...',
            "loading"
        );


        // -------------------------------------------------
        // Get Current Location
        // -------------------------------------------------

        navigator.geolocation.getCurrentPosition(

            function(position) {


                const latitude =
                    position.coords.latitude;

                const longitude =
                    position.coords.longitude;


                // -------------------------------------------------
                // Display Coordinates
                // -------------------------------------------------

                locationStatus.innerHTML =
                    '<strong>Location detected successfully.</strong>';

                coordinates.style.display =
                    "block";

                coordinates.innerHTML =
                    "Latitude: " +
                    latitude +
                    "<br>" +
                    "Longitude: " +
                    longitude;


                // -------------------------------------------------
                // Send SOS To PHP
                // -------------------------------------------------

                const formData =
                    new FormData();

                formData.append(
                    "latitude",
                    latitude
                );

                formData.append(
                    "longitude",
                    longitude
                );

                formData.append(
                    "location_address",
                    "GPS Location"
                );


                fetch(
                    "emergency_sos.php",
                    {
                        method: "POST",
                        body: formData
                    }
                )

                .then(
                    response => response.json()
                )

                .then(
                    data => {


                        if (data.success) {


                            showStatus(

                                '<i class="fa-solid fa-circle-check"></i> ' +
                                'SOS alert sent successfully.<br>' +
                                '<small>Alert ID: #' +
                                data.alert_id +
                                '</small>',

                                "success"

                            );


                            sosButton.innerHTML =
                                '<i class="fa-solid fa-check"></i> SENT';


                            locationStatus.innerHTML =
                                "SOS alert has been recorded with your current location.";


                        } else {


                            showStatus(
                                data.message ||
                                "Unable to send SOS alert.",
                                "error"
                            );


                            sosButton.disabled =
                                false;


                            sosButton.innerHTML =
                                '<i class="fa-solid fa-triangle-exclamation"></i> SOS';

                        }

                    }
                )

                .catch(
                    function(error) {


                        console.error(error);


                        showStatus(
                            "Something went wrong while sending the SOS alert.",
                            "error"
                        );


                        sosButton.disabled =
                            false;


                        sosButton.innerHTML =
                            '<i class="fa-solid fa-triangle-exclamation"></i> SOS';

                    }
                );

            },


            function(error) {


                let message =
                    "Unable to detect your current location.";


                if (error.code === 1) {

                    message =
                        "Location permission was denied. Please allow location access and try again.";

                }

                else if (error.code === 2) {

                    message =
                        "Your current location could not be determined.";

                }

                else if (error.code === 3) {

                    message =
                        "Location request timed out. Please try again.";

                }


                showStatus(
                    message,
                    "error"
                );


                locationStatus.innerHTML =
                    "Location could not be detected.";


                sosButton.disabled =
                    false;


                sosButton.innerHTML =
                    '<i class="fa-solid fa-triangle-exclamation"></i> SOS';

            },

            {

                enableHighAccuracy: true,

                timeout: 15000,

                maximumAge: 0

            }

        );

    }

);

</script>

<script src="js/script.js"></script>
</body>

</html>
<?php

session_start();

/*
|--------------------------------------------------------------------------
| USER LOGIN CHECK
|--------------------------------------------------------------------------
| Login ke time agar tum $_SESSION['user_id'] save kar rahe ho
| to ye automatically us user ki location save karega.
|
| Agar tumhare login code me session ka naam alag hai,
| wo baad me adjust kar denge.
|--------------------------------------------------------------------------
*/

$user_id = 0;

if (isset($_SESSION['user_id'])) {

    $user_id = (int) $_SESSION['user_id'];

} elseif (
    isset($_SESSION['user']) &&
    is_array($_SESSION['user']) &&
    isset($_SESSION['user']['id'])
) {

    $user_id = (int) $_SESSION['user']['id'];

}


/*
|--------------------------------------------------------------------------
| LOGIN REQUIRED
|--------------------------------------------------------------------------
*/

if ($user_id <= 0) {

    $login_required = true;

} else {

    $login_required = false;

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

    <title>Share Live Location - Women Safety</title>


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

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            min-height: 100vh;

            font-family: Arial, sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #fff1f5,
                    #f4f7ff
                );

            display: flex;

            align-items: center;

            justify-content: center;

            padding: 20px;

        }


        .location-card {

            width: 100%;

            max-width: 550px;

            background: #ffffff;

            border-radius: 22px;

            padding: 30px;

            box-shadow:
                0 15px 45px
                rgba(0,0,0,.10);

        }


        .location-icon {

            width: 75px;

            height: 75px;

            margin: 0 auto 18px;

            border-radius: 50%;

            background: #ffe4ec;

            color: #e91e63;

            display: flex;

            align-items: center;

            justify-content: center;

            font-size: 32px;

        }


        h1 {

            text-align: center;

            font-size: 27px;

            font-weight: 700;

            margin-bottom: 8px;

        }


        .subtitle {

            text-align: center;

            color: #777;

            line-height: 1.6;

            margin-bottom: 25px;

        }


        .status-box {

            background: #f7f8fa;

            border-radius: 14px;

            padding: 18px;

            margin-bottom: 20px;

        }


        .status-title {

            font-weight: 700;

            margin-bottom: 7px;

        }


        #status {

            color: #777;

            font-size: 14px;

        }


        .coordinate-box {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 12px;

            margin-bottom: 20px;

        }


        .coordinate {

            background: #f8f9fa;

            border: 1px solid #eee;

            border-radius: 12px;

            padding: 14px;

        }


        .coordinate small {

            display: block;

            color: #777;

            margin-bottom: 5px;

        }


        .coordinate strong {

            display: block;

            word-break: break-all;

            font-size: 14px;

        }


        .btn-start {

            width: 100%;

            border: 0;

            border-radius: 12px;

            padding: 14px;

            background: #e91e63;

            color: white;

            font-size: 16px;

            font-weight: 700;

            cursor: pointer;

            transition: .2s;

        }


        .btn-start:hover {

            background: #d81b60;

        }


        .btn-stop {

            background: #dc3545;

        }


        .btn-stop:hover {

            background: #bb2d3b;

        }


        .accuracy {

            text-align: center;

            color: #777;

            font-size: 12px;

            margin-top: 12px;

        }


        .permission-box {

            background: #fff3cd;

            border: 1px solid #ffe69c;

            color: #664d03;

            padding: 14px;

            border-radius: 12px;

            margin-bottom: 18px;

            font-size: 14px;

        }


        .login-box {

            text-align: center;

            background: #fff3cd;

            padding: 20px;

            border-radius: 14px;

        }


        @media (max-width: 600px) {

            body {

                padding: 12px;

            }


            .location-card {

                padding: 22px 17px;

            }


            h1 {

                font-size: 23px;

            }


            .coordinate-box {

                grid-template-columns: 1fr;

            }

        }

    </style>

</head>


<body>


<div class="location-card">


    <div class="location-icon">

        <i class="fa-solid fa-location-crosshairs"></i>

    </div>


    <h1>

        Share Live Location

    </h1>


    <p class="subtitle">

        Your current GPS location will be securely
        updated for the authorized safety system.

    </p>


    <?php if ($login_required): ?>


        <div class="login-box">

            <i class="fa-solid fa-lock fa-2x mb-3"></i>

            <h5>

                Login Required

            </h5>

            <p class="mb-3">

                Please login before starting location tracking.

            </p>

            <a
                href="login.php"
                class="btn btn-dark"
            >

                Go To Login

            </a>

        </div>


    <?php else: ?>


        <div class="permission-box">

            <i class="fa-solid fa-circle-info"></i>

            <strong> Location permission required:</strong>

            When your browser asks for location access,
            select <b>Allow</b>.

        </div>


        <div class="status-box">

            <div class="status-title">

                Tracking Status

            </div>


            <div id="status">

                Location tracking is stopped.

            </div>

        </div>


        <div class="coordinate-box">


            <div class="coordinate">

                <small>

                    Latitude

                </small>

                <strong id="latitude">

                    —

                </strong>

            </div>


            <div class="coordinate">

                <small>

                    Longitude

                </small>

                <strong id="longitude">

                    —

                </strong>

            </div>


        </div>


        <button
            type="button"
            id="trackingButton"
            class="btn-start"
            onclick="toggleTracking()"
        >

            <i class="fa-solid fa-location-dot"></i>

            Start Location Tracking

        </button>


        <div
            class="accuracy"
            id="accuracy"
        >

            GPS accuracy: —

        </div>


    <?php endif; ?>


</div>



<?php if (!$login_required): ?>


<script>

    /*
    |--------------------------------------------------------------------------
    | VARIABLES
    |--------------------------------------------------------------------------
    */

    let watchId = null;

    let tracking = false;

    let lastSentTime = 0;

    /*
     * Location server ko maximum roughly
     * har 5 seconds me update bhejenge.
     */

    const SEND_INTERVAL = 5000;


    /*
    |--------------------------------------------------------------------------
    | START / STOP BUTTON
    |--------------------------------------------------------------------------
    */

    function toggleTracking() {

        if (tracking) {

            stopTracking();

        } else {

            startTracking();

        }

    }


    /*
    |--------------------------------------------------------------------------
    | START GPS TRACKING
    |--------------------------------------------------------------------------
    */

    function startTracking() {


        /*
         * Browser GPS support check
         */

        if (!navigator.geolocation) {

            setStatus(
                "Your browser does not support GPS location."
            );

            return;

        }


        tracking = true;


        updateButton();


        setStatus(
            "Requesting GPS permission..."
        );


        /*
         * watchPosition continuously monitors
         * the device's location.
         */

        watchId =
            navigator.geolocation.watchPosition(

                function(position) {

                    handleLocation(position);

                },

                function(error) {

                    handleLocationError(error);

                },

                {

                    enableHighAccuracy: true,

                    maximumAge: 3000,

                    timeout: 15000

                }

            );

    }


    /*
    |--------------------------------------------------------------------------
    | STOP GPS TRACKING
    |--------------------------------------------------------------------------
    */

    function stopTracking() {


        if (watchId !== null) {

            navigator.geolocation.clearWatch(
                watchId
            );

            watchId = null;

        }


        tracking = false;


        updateButton();


        setStatus(
            "Location tracking is stopped."
        );

    }


    /*
    |--------------------------------------------------------------------------
    | WHEN NEW GPS LOCATION ARRIVES
    |--------------------------------------------------------------------------
    */

    function handleLocation(position) {


        const latitude =
            position.coords.latitude;


        const longitude =
            position.coords.longitude;


        const accuracy =
            position.coords.accuracy;


        /*
         * Show coordinates on screen
         */

        document.getElementById(
            "latitude"
        ).textContent =
            latitude.toFixed(8);


        document.getElementById(
            "longitude"
        ).textContent =
            longitude.toFixed(8);


        document.getElementById(
            "accuracy"
        ).textContent =
            "GPS accuracy: "
            + Math.round(accuracy)
            + " meters";


        setStatus(
            "GPS location received. Sending update..."
        );


        /*
         * Prevent sending too frequently.
         */

        const now =
            Date.now();


        if (
            now - lastSentTime
            < SEND_INTERVAL
        ) {

            return;

        }


        lastSentTime = now;


        /*
         * Send actual GPS coordinates
         * to PHP server.
         */

        saveLocation(
            latitude,
            longitude,
            accuracy
        );

    }


    /*
    |--------------------------------------------------------------------------
    | SEND LOCATION TO SERVER
    |--------------------------------------------------------------------------
    */

    function saveLocation(
        latitude,
        longitude,
        accuracy
    ) {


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
            "accuracy",
            accuracy
        );


        fetch(
            "location_save.php",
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


            if (data.success) {

                setStatus(
                    "Live location updated successfully."
                );

            } else {

                setStatus(
                    data.message ||
                    "Unable to save location."
                );

            }

        })


        .catch(function(error) {

            console.error(
                "Location save error:",
                error
            );


            setStatus(
                "Server connection error."
            );

        });

    }


    /*
    |--------------------------------------------------------------------------
    | GPS ERROR
    |--------------------------------------------------------------------------
    */

    function handleLocationError(error) {


        switch (error.code) {


            case error.PERMISSION_DENIED:

                setStatus(
                    "Location permission was denied. Please allow GPS access."
                );

                break;


            case error.POSITION_UNAVAILABLE:

                setStatus(
                    "GPS location is currently unavailable."
                );

                break;


            case error.TIMEOUT:

                setStatus(
                    "GPS request timed out. Trying again..."
                );

                break;


            default:

                setStatus(
                    "Unable to get your current location."
                );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE BUTTON
    |--------------------------------------------------------------------------
    */

    function updateButton() {


        const button =
            document.getElementById(
                "trackingButton"
            );


        if (tracking) {


            button.classList.add(
                "btn-stop"
            );


            button.innerHTML = `

                <i class="fa-solid fa-stop"></i>

                Stop Location Tracking

            `;


        } else {


            button.classList.remove(
                "btn-stop"
            );


            button.innerHTML = `

                <i class="fa-solid fa-location-dot"></i>

                Start Location Tracking

            `;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    function setStatus(message) {

        document.getElementById(
            "status"
        ).textContent = message;

    }


    /*
    |--------------------------------------------------------------------------
    | PAGE CLOSE
    |--------------------------------------------------------------------------
    */

    window.addEventListener(
        "beforeunload",
        function() {

            if (watchId !== null) {

                navigator.geolocation.clearWatch(
                    watchId
                );

            }

        }
    );

</script>


<?php endif; ?>


</body>

</html>
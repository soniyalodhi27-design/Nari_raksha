<?php
// =====================================================
// NARI RAKSHA - PHONE + OTP AUTHENTICATION
// Existing User  : Phone -> Password -> Login
// New User       : Phone -> OTP -> Create Password -> Login
// =====================================================

if (isset($_GET['logout']) && $_GET['logout'] === '1') {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params["path"],
            $params["domain"],
            $params["secure"],
            $params["httponly"]
        );
    }

    session_destroy();

    header("Location: index.php");
    exit;
}

session_start();
require_once __DIR__ . '/includes/db.php';

$auth_step = $_SESSION['auth_step'] ?? 'phone';
$auth_message = '';
$auth_message_type = 'error';
$auth_phone = '';

// -----------------------------------------------------
// SEND OTP - TEMPORARY DEMO MODE
// -----------------------------------------------------
// No paid SMS provider is used.
// The generated OTP is shown on the website for project/demo testing.
function sendPasswordOtp(string $phone, string $otp): bool
{
    $_SESSION['demo_otp'] = $otp;
    return true;
}

function createOtp(): string
{
    return (string) random_int(100000, 999999);
}

// Check whether the entered number looks like a valid Indian mobile number.
// This does NOT prove that the SIM/number is active; only real OTP verification can do that.
function isValidIndianMobile(string $phone): bool
{
    if (!preg_match('/^[6-9][0-9]{9}$/', $phone)) {
        return false;
    }

    // Block obvious demo/test numbers.
    if (preg_match('/^(.)\\1{9}$/', $phone)) {
        return false;
    }

    $blockedNumbers = [
        '0123456789',
        '1234567890',
        '9876543210',
        '0987654321'
    ];

    return !in_array($phone, $blockedNumbers, true);
}

// Convert entered number to 10-digit Indian mobile number.
function cleanPhone(string $phone): string
{
    $phone = preg_replace('/\D+/', '', trim($phone));

    // Accept 91XXXXXXXXXX and +91XXXXXXXXXX also.
    if (strlen($phone) === 12 && substr($phone, 0, 2) === '91') {
        $phone = substr($phone, 2);
    }

    return $phone;
}

// -----------------------------------------------------
// FIND USER USING BOTH OLD AND NEW PHONE FORMATS
// Old records may be: +91XXXXXXXXXX
// New records may be:  XXXXXXXXXX
// -----------------------------------------------------
function findUserByPhone(mysqli $conn, string $phone): ?array
{
    $phone10 = cleanPhone($phone);

    if (!preg_match('/^[0-9]{10}$/', $phone10)) {
        return null;
    }

    $phoneWith91 = '+91' . $phone10;

    $stmt = mysqli_prepare(
        $conn,
        'SELECT id, full_name, email, phone, password, profile_image, address
         FROM users
         WHERE phone = ? OR phone = ?
         LIMIT 1'
    );

    mysqli_stmt_bind_param($stmt, 'ss', $phone10, $phoneWith91);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result) ?: null;
    mysqli_stmt_close($stmt);

    return $user;
}

function setLoginSession(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_name'] = $user['full_name'] ?? 'Nari Raksha User';
    $_SESSION['user_email'] = $user['email'] ?? '';
    $_SESSION['user_phone'] = $user['phone'] ?? '';
    $_SESSION['profile_image'] = $user['profile_image'] ?? null;
    $_SESSION['user_address'] = $user['address'] ?? '';
    $_SESSION['login_time'] = date('Y-m-d H:i:s');

    unset(
        $_SESSION['auth_step'],
        $_SESSION['auth_phone'],
        $_SESSION['auth_otp_hash'],
        $_SESSION['auth_otp_expires'],
        $_SESSION['auth_otp_verified'],
        $_SESSION['auth_new_user'],
        $_SESSION['demo_otp']
    );
}

if (isset($_SESSION['user_id'])) {
    $auth_step = 'unlocked';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['auth_action'] ?? '';

    // =================================================
    // STEP 1: PHONE NUMBER
    // =================================================
    if ($action === 'phone_continue') {
        $auth_phone = cleanPhone($_POST['phone'] ?? '');

        if (!isValidIndianMobile($auth_phone)) {
            $auth_message = 'Please enter a valid Indian mobile number.';
            $auth_step = 'phone';
        } else {
            $user = findUserByPhone($conn, $auth_phone);

            // EXISTING USER -> PASSWORD LOGIN
            if ($user) {
                // Always keep the 10-digit number in the auth session,
                // even if the database contains +91XXXXXXXXXX.
                $_SESSION['auth_phone'] = $auth_phone;
                $_SESSION['auth_step'] = 'existing_password';
                $_SESSION['auth_new_user'] = false;
                $auth_step = 'existing_password';
            }
            // NEW USER -> OTP
            else {
                $otp = createOtp();

                $_SESSION['auth_phone'] = $auth_phone;
                $_SESSION['auth_otp_hash'] = password_hash($otp, PASSWORD_DEFAULT);
                $_SESSION['auth_otp_expires'] = time() + 300;
                $_SESSION['auth_new_user'] = true;
                $_SESSION['auth_step'] = 'verify_new_otp';

                $sent = sendPasswordOtp($auth_phone, $otp);

                $auth_step = 'verify_new_otp';
                if ($sent) {
                    $auth_message = 'OTP sent successfully. Demo OTP: ' . $otp;
                    $auth_message_type = 'success';
                } else {
                    $auth_message = 'Unable to generate OTP. Please try again.';
                }
            }
        }
    }

    // =================================================
    // STEP 2: EXISTING USER PASSWORD LOGIN
    // =================================================
    elseif ($action === 'existing_login') {
        $auth_phone = cleanPhone($_SESSION['auth_phone'] ?? $_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';

        if (!isValidIndianMobile($auth_phone) || $password === '') {
            $auth_message = 'Please enter your password.';
            $auth_step = 'existing_password';
        } else {
            $user = findUserByPhone($conn, $auth_phone);

            if ($user && password_verify($password, $user['password'])) {
                setLoginSession($user);
                header('Location: index.php');
                exit;
            }

            $auth_message = 'Incorrect password.';
            $auth_step = 'existing_password';
        }
    }

    // =================================================
    // STEP 3: NEW USER OTP VERIFY
    // =================================================
    elseif ($action === 'verify_new_otp') {
        $otp = trim($_POST['otp'] ?? '');
        $auth_phone = cleanPhone($_SESSION['auth_phone'] ?? '');

        if (!isset($_SESSION['auth_otp_hash'], $_SESSION['auth_otp_expires'], $_SESSION['auth_new_user'])) {
            $auth_message = 'OTP session expired. Please enter your phone number again.';
            $auth_step = 'phone';
        } elseif (time() > (int) $_SESSION['auth_otp_expires']) {
            unset($_SESSION['auth_otp_hash'], $_SESSION['auth_otp_expires'], $_SESSION['demo_otp']);
            $auth_message = 'OTP expired. Please request a new OTP.';
            $auth_step = 'phone';
        } elseif (!preg_match('/^[0-9]{6}$/', $otp) || !password_verify($otp, $_SESSION['auth_otp_hash'])) {
            $auth_message = 'Invalid OTP. Please try again.';
            $auth_step = 'verify_new_otp';
        } else {
            $_SESSION['auth_otp_verified'] = true;
            unset($_SESSION['auth_otp_hash'], $_SESSION['auth_otp_expires'], $_SESSION['demo_otp']);
            $_SESSION['auth_step'] = 'create_password';
            $auth_message = 'OTP verified. Now create your password.';
            $auth_message_type = 'success';
            $auth_step = 'create_password';
        }
    }

    // =================================================
    // STEP 4: NEW USER CREATES PASSWORD
    // =================================================
    elseif ($action === 'create_password') {
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $auth_phone = cleanPhone($_SESSION['auth_phone'] ?? '');

        if (!$auth_phone || empty($_SESSION['auth_new_user']) || empty($_SESSION['auth_otp_verified'])) {
            $auth_message = 'Please verify your mobile number first.';
            $auth_step = 'phone';
        } elseif (strlen($new_password) < 6) {
            $auth_message = 'Password must contain at least 6 characters.';
            $auth_step = 'create_password';
        } elseif ($new_password !== $confirm_password) {
            $auth_message = 'Password and confirm password do not match.';
            $auth_step = 'create_password';
        } else {
            $existing = findUserByPhone($conn, $auth_phone);

            if ($existing) {
                $auth_message = 'This mobile number is already registered. Please login.';
                $auth_step = 'existing_password';
                $_SESSION['auth_new_user'] = false;
            } else {
                $hash = password_hash($new_password, PASSWORD_DEFAULT);
                $full_name = 'Nari Raksha User';
                $email = $auth_phone . '@nariraksha.local';
                $profile_image = null;

                $stmt = mysqli_prepare(
                    $conn,
                    'INSERT INTO users (full_name, email, phone, password, profile_image)
                     VALUES (?, ?, ?, ?, ?)'
                );
                mysqli_stmt_bind_param($stmt, 'sssss', $full_name, $email, $auth_phone, $hash, $profile_image);
                $ok = mysqli_stmt_execute($stmt);
                $new_id = mysqli_insert_id($conn);
                mysqli_stmt_close($stmt);

                if ($ok) {
                    $new_user = [
                        'id' => $new_id,
                        'full_name' => $full_name,
                        'email' => $email,
                        'phone' => $auth_phone,
                        'profile_image' => null,
                        'address' => ''
                    ];

                    setLoginSession($new_user);
                    header('Location: index.php');
                    exit;
                }

                $auth_message = 'Account creation failed. Please try again.';
                $auth_step = 'create_password';
            }
        }
    }

    // =================================================
    // FORGOT PASSWORD - PHONE
    // =================================================
    elseif ($action === 'forgot_phone') {
        $auth_phone = cleanPhone($_POST['phone'] ?? '');

        if (!preg_match('/^[0-9]{10}$/', $auth_phone)) {
            $auth_message = 'Please enter a valid 10 digit mobile number.';
            $auth_step = 'forgot_phone';
        } else {
            $user = findUserByPhone($conn, $auth_phone);

            if (!$user) {
                $auth_message = 'No account found with this phone number.';
                $auth_step = 'forgot_phone';
            } else {
                $otp = createOtp();
                $_SESSION['auth_phone'] = $auth_phone;
                $_SESSION['auth_otp_hash'] = password_hash($otp, PASSWORD_DEFAULT);
                $_SESSION['auth_otp_expires'] = time() + 300;
                $_SESSION['auth_new_user'] = false;
                $_SESSION['auth_step'] = 'verify_reset_otp';

                $sent = sendPasswordOtp($auth_phone, $otp);
                $auth_step = 'verify_reset_otp';
                $auth_message = $sent
                    ? 'OTP sent successfully. Demo OTP: ' . $otp
                    : 'Unable to generate OTP. Please try again.';
                $auth_message_type = $sent ? 'success' : 'error';
            }
        }
    }

    // =================================================
    // FORGOT PASSWORD - VERIFY OTP
    // =================================================
    elseif ($action === 'verify_reset_otp') {
        $otp = trim($_POST['otp'] ?? '');

        if (!isset($_SESSION['auth_phone'], $_SESSION['auth_otp_hash'], $_SESSION['auth_otp_expires'])) {
            $auth_message = 'OTP session expired. Please request a new OTP.';
            $auth_step = 'forgot_phone';
        } elseif (time() > (int) $_SESSION['auth_otp_expires']) {
            unset($_SESSION['auth_otp_hash'], $_SESSION['auth_otp_expires'], $_SESSION['demo_otp']);
            $auth_message = 'OTP expired. Please request a new OTP.';
            $auth_step = 'forgot_phone';
        } elseif (!preg_match('/^[0-9]{6}$/', $otp) || !password_verify($otp, $_SESSION['auth_otp_hash'])) {
            $auth_message = 'Invalid OTP. Please try again.';
            $auth_step = 'verify_reset_otp';
        } else {
            $_SESSION['auth_otp_verified'] = true;
            unset($_SESSION['auth_otp_hash'], $_SESSION['auth_otp_expires'], $_SESSION['demo_otp']);
            $_SESSION['auth_step'] = 'reset_password';
            $auth_message = 'OTP verified. Create your new password.';
            $auth_message_type = 'success';
            $auth_step = 'reset_password';
        }
    }

    // =================================================
    // FORGOT PASSWORD - RESET
    // =================================================
    elseif ($action === 'reset_password') {
        $new_password = $_POST['new_password'] ?? '';
        $confirm_password = $_POST['confirm_password'] ?? '';
        $auth_phone = cleanPhone($_SESSION['auth_phone'] ?? '');

        if (!$auth_phone || empty($_SESSION['auth_otp_verified'])) {
            $auth_message = 'Please verify the OTP first.';
            $auth_step = 'forgot_phone';
        } elseif (strlen($new_password) < 6) {
            $auth_message = 'Password must contain at least 6 characters.';
            $auth_step = 'reset_password';
        } elseif ($new_password !== $confirm_password) {
            $auth_message = 'New password and confirm password do not match.';
            $auth_step = 'reset_password';
        } else {
            $hash = password_hash($new_password, PASSWORD_DEFAULT);
            $phone10 = $auth_phone;
            $phoneWith91 = '+91' . $phone10;

            $stmt = mysqli_prepare(
                $conn,
                'UPDATE users SET password = ? WHERE phone = ? OR phone = ? LIMIT 1'
            );
            mysqli_stmt_bind_param($stmt, 'sss', $hash, $phone10, $phoneWith91);
            $ok = mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            unset($_SESSION['auth_phone'], $_SESSION['auth_otp_verified'], $_SESSION['auth_new_user']);
            $_SESSION['auth_step'] = 'phone';
            $auth_step = 'phone';

            if ($ok) {
                $auth_message = 'Password changed successfully. Login with your new password.';
                $auth_message_type = 'success';
            } else {
                $auth_message = 'Unable to change password. Please try again.';
            }
        }
    }

    // =================================================
    // BACK TO PHONE
    // =================================================
    elseif ($action === 'back_to_phone') {
        unset(
            $_SESSION['auth_step'],
            $_SESSION['auth_phone'],
            $_SESSION['auth_otp_hash'],
            $_SESSION['auth_otp_expires'],
            $_SESSION['auth_otp_verified'],
            $_SESSION['auth_new_user']
        );
        $auth_step = 'phone';
    }
}

$_SESSION['auth_step'] = $auth_step;
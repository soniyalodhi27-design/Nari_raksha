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
   ADD CONTACT
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["add_contact"])) {

    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $relation = trim($_POST["relation"] ?? "");

    if ($name === "" || $phone === "" || $relation === "") {
        $_SESSION["contact_message"] = "Please fill all fields.";
        $_SESSION["contact_type"] = "error";

    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {

        $_SESSION["contact_message"] = "Please enter a valid 10 digit phone number.";
        $_SESSION["contact_type"] = "error";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO emergency_contacts
            (user_id, name, phone, relation, created_at)
            VALUES (?, ?, ?, ?, NOW())"
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "isss",
                $user_id,
                $name,
                $phone,
                $relation
            );

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION["contact_message"] = "Emergency contact added successfully.";
                $_SESSION["contact_type"] = "success";

            } else {

                $_SESSION["contact_message"] = "Unable to add contact.";
                $_SESSION["contact_type"] = "error";
            }

            mysqli_stmt_close($stmt);

        } else {

            $_SESSION["contact_message"] = "Database error.";
            $_SESSION["contact_type"] = "error";
        }
    }

    header("Location: emergency_contacts.php");
    exit;
}


/* =========================
   DELETE CONTACT
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["delete_contact"])) {

    $contact_id = (int) ($_POST["contact_id"] ?? 0);

    if ($contact_id > 0) {

        $stmt = mysqli_prepare(
            $conn,
            "DELETE FROM emergency_contacts
             WHERE id = ? AND user_id = ?"
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $contact_id,
                $user_id
            );

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION["contact_message"] = "Emergency contact deleted.";
                $_SESSION["contact_type"] = "success";

            } else {

                $_SESSION["contact_message"] = "Unable to delete contact.";
                $_SESSION["contact_type"] = "error";
            }

            mysqli_stmt_close($stmt);
        }
    }

    header("Location: emergency_contacts.php");
    exit;
}


/* =========================
   EDIT CONTACT
========================= */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["edit_contact"])) {

    $contact_id = (int) ($_POST["contact_id"] ?? 0);
    $name = trim($_POST["name"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $relation = trim($_POST["relation"] ?? "");

    if (
        $contact_id <= 0 ||
        $name === "" ||
        $phone === "" ||
        $relation === ""
    ) {

        $_SESSION["contact_message"] = "Please fill all fields.";
        $_SESSION["contact_type"] = "error";

    } elseif (!preg_match('/^[0-9]{10}$/', $phone)) {

        $_SESSION["contact_message"] = "Please enter a valid 10 digit phone number.";
        $_SESSION["contact_type"] = "error";

    } else {

        $stmt = mysqli_prepare(
            $conn,
            "UPDATE emergency_contacts
             SET name = ?, phone = ?, relation = ?
             WHERE id = ? AND user_id = ?"
        );

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sssii",
                $name,
                $phone,
                $relation,
                $contact_id,
                $user_id
            );

            if (mysqli_stmt_execute($stmt)) {

                $_SESSION["contact_message"] = "Emergency contact updated successfully.";
                $_SESSION["contact_type"] = "success";

            } else {

                $_SESSION["contact_message"] = "Unable to update contact.";
                $_SESSION["contact_type"] = "error";
            }

            mysqli_stmt_close($stmt);
        }
    }

    header("Location: emergency_contacts.php");
    exit;
}


/* =========================
   GET CONTACTS
========================= */

$contacts = [];

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, name, phone, relation, created_at
     FROM emergency_contacts
     WHERE user_id = ?
     ORDER BY id DESC"
);

if ($stmt) {

    mysqli_stmt_bind_param($stmt, "i", $user_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($result)) {
        $contacts[] = $row;
    }

    mysqli_stmt_close($stmt);
}


/* =========================
   MESSAGE
========================= */

$message = $_SESSION["contact_message"] ?? "";
$message_type = $_SESSION["contact_type"] ?? "";

unset($_SESSION["contact_message"]);
unset($_SESSION["contact_type"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Nari Raksha-women_safety</title>

<meta name="description"
content="Women Safety System using PHP MySQL with Live Location and SOS Alert">

<meta name="keywords"
content="Women Safety, SOS Alert, Live Location, Emergency Contact, Police">

<link rel="icon" href="images/loadingimg.png">

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

<link rel="stylesheet"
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

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f8f9fc;
    color: #222;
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
    border-radius: 30px;
}

.profile-btn {
    text-decoration: none;
    color: #333;
    background: #fff;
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
    padding: 40px 25px 100px;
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
   ADD CARD
========================= */

.add-card {
    background: #ffffff;
    border-radius: 20px;
    padding: 28px;
    box-shadow: 0 8px 30px rgba(0,0,0,.05);
    margin-bottom: 30px;
}

.card-title {
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 22px;
}

.form-label {
    font-weight: 600;
    margin-bottom: 8px;
}

.form-control,
.form-select {
    height: 48px;
    border-radius: 11px;
    border: 1px solid #dddddd;
}

.form-control:focus,
.form-select:focus {
    border-color: #ff2e63;
    box-shadow: 0 0 0 3px rgba(255,46,99,.10);
}

.add-btn {
    height: 48px;
    border: none;
    border-radius: 11px;
    background: linear-gradient(135deg, #ff2e63, #ff5f8a);
    color: #fff;
    font-weight: 700;
    padding: 0 25px;
}

.add-btn:hover {
    box-shadow: 0 8px 20px rgba(255,46,99,.25);
}


/* =========================
   ALERT
========================= */

.alert-box {
    border-radius: 12px;
    padding: 14px 18px;
    margin-bottom: 25px;
    font-weight: 600;
}

.alert-success-custom {
    background: #e9fff2;
    color: #15803d;
    border: 1px solid #b7f0cb;
}

.alert-error-custom {
    background: #fff0f0;
    color: #dc2626;
    border: 1px solid #ffcaca;
}


/* =========================
   CONTACT CARDS
========================= */

.contacts-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}

.contacts-header h2 {
    font-size: 23px;
    font-weight: 800;
    margin: 0;
}

.contact-count {
    background: #ffe4ec;
    color: #ff2e63;
    padding: 7px 13px;
    border-radius: 30px;
    font-weight: 700;
}

.contact-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}

.contact-card {
    background: #ffffff;
    border-radius: 18px;
    padding: 22px;
    box-shadow: 0 7px 25px rgba(0,0,0,.05);
    border: 1px solid #f1f1f1;
    transition: .3s;
}

.contact-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(255,46,99,.10);
}

.contact-top {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 18px;
}

.contact-icon {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: #ffe4ec;
    color: #ff2e63;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.contact-name {
    font-size: 18px;
    font-weight: 800;
}

.contact-relation {
    color: #ff2e63;
    font-size: 13px;
    font-weight: 600;
}

.contact-info {
    color: #666;
    margin-bottom: 18px;
}

.contact-info div {
    margin-bottom: 9px;
}

.contact-info i {
    width: 22px;
    color: #ff2e63;
}

.contact-actions {
    display: flex;
    gap: 8px;
}

.call-btn,
.edit-btn,
.delete-btn {
    flex: 1;
    border-radius: 9px;
    padding: 9px;
    text-decoration: none;
    text-align: center;
    font-weight: 600;
    font-size: 13px;
    border: none;
}

.call-btn {
    background: #e9fff2;
    color: #15803d;
}

.edit-btn {
    background: #fff4e5;
    color: #b45309;
}

.delete-btn {
    background: #fff0f0;
    color: #dc2626;
}


/* =========================
   EMPTY
========================= */

.empty-box {
    background: #ffffff;
    border-radius: 18px;
    padding: 55px 20px;
    text-align: center;
    color: #777;
    box-shadow: 0 7px 25px rgba(0,0,0,.05);
}

.empty-box i {
    font-size: 50px;
    color: #ffb3c7;
    margin-bottom: 15px;
}

.empty-box h3 {
    color: #333;
    margin-bottom: 8px;
}


/* =========================
   FULL WIDTH BOTTOM NAV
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

    <a href="profile.php" class="profile-btn">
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
            <i class="fa-solid fa-address-book"
               style="color:#ff2e63;"></i>
            Emergency Contacts
        </h1>

        <p>
            Add trusted people who can be contacted during an emergency.
        </p>

    </div>


    <?php if ($message !== ""): ?>

        <div class="alert-box
            <?= $message_type === "success"
                ? "alert-success-custom"
                : "alert-error-custom" ?>">

            <i class="fa-solid
                <?= $message_type === "success"
                    ? "fa-circle-check"
                    : "fa-circle-exclamation" ?>"></i>

            <?= htmlspecialchars($message) ?>

        </div>

    <?php endif; ?>


    <!-- =========================
         ADD CONTACT
    ========================= -->

    <div class="add-card">

        <div class="card-title">
            <i class="fa-solid fa-user-plus"
               style="color:#ff2e63;"></i>

            Add Emergency Contact
        </div>


        <form method="POST">

            <div class="row g-3">

                <div class="col-md-4">

                    <label class="form-label">
                        Contact Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        placeholder="Enter name"
                        required
                    >

                </div>


                <div class="col-md-4">

    <label class="form-label">
        Phone Number
    </label>

    <input
        type="tel"
        name="phone"
        id="phone"
        class="form-control"
        placeholder="Enter mobile number"
        maxlength="10"
        minlength="10"
        pattern="[6-9][0-9]{9}"
        inputmode="numeric"
        oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);"
        required
    >

</div>


                <div class="col-md-4">

                    <label class="form-label">
                        Relation
                    </label>

                    <select
                        name="relation"
                        class="form-select"
                        required
                    >

                        <option value="">
                            Select relation
                        </option>

                        <option>Father</option>
                        <option>Mother</option>
                        <option>Brother</option>
                        <option>Sister</option>
                        <option>Husband</option>
                        <option>Friend</option>
                        <option>Guardian</option>
                        <option>Other</option>

                    </select>

                </div>


                <div class="col-12">

                    <button
                        type="submit"
                        name="add_contact"
                        class="add-btn"
                    >

                        <i class="fa-solid fa-plus"></i>
                        Add Contact

                    </button>

                </div>

            </div>

        </form>

    </div>


    <!-- =========================
         CONTACT LIST
    ========================= -->

    <div class="contacts-header">

        <h2>
            Your Emergency Contacts
        </h2>

        <span class="contact-count">
            <?= count($contacts) ?> Contacts
        </span>

    </div>


    <?php if (count($contacts) > 0): ?>

        <div class="contact-grid">

            <?php foreach ($contacts as $contact): ?>

                <div class="contact-card">

                    <div class="contact-top">

                        <div class="contact-icon">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>

                            <div class="contact-name">
                                <?= htmlspecialchars($contact["name"]) ?>
                            </div>

                            <div class="contact-relation">
                                <?= htmlspecialchars($contact["relation"]) ?>
                            </div>

                        </div>

                    </div>


                    <div class="contact-info">

                        <div>
                            <i class="fa-solid fa-phone"></i>

                            <?= htmlspecialchars($contact["phone"]) ?>
                        </div>

                        <div>
                            <i class="fa-solid fa-calendar"></i>

                            <?= date(
                                "d M Y",
                                strtotime($contact["created_at"])
                            ) ?>
                        </div>

                    </div>


                    <div class="contact-actions">

                        <a
                            href="tel:<?= htmlspecialchars($contact["phone"]) ?>"
                            class="call-btn"
                        >
                            <i class="fa-solid fa-phone"></i>
                            Call
                        </a>


                        <button
                            type="button"
                            class="edit-btn"
                            onclick='editContact(
                                <?= json_encode($contact["id"]) ?>,
                                <?= json_encode($contact["name"]) ?>,
                                <?= json_encode($contact["phone"]) ?>,
                                <?= json_encode($contact["relation"]) ?>
                            )'
                        >
                            <i class="fa-solid fa-pen"></i>
                            Edit
                        </button>


                        <form
                            method="POST"
                            style="flex:1;"
                            onsubmit="return confirm('Delete this emergency contact?');"
                        >

                            <input
                                type="hidden"
                                name="contact_id"
                                value="<?= (int)$contact["id"] ?>"
                            >

                            <button
                                type="submit"
                                name="delete_contact"
                                class="delete-btn"
                                style="width:100%;"
                            >
                                <i class="fa-solid fa-trash"></i>
                                Delete
                            </button>

                        </form>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty-box">

            <i class="fa-solid fa-users"></i>

            <h3>No Emergency Contacts</h3>

            <p>
                Add your trusted family members or friends above.
            </p>

        </div>

    <?php endif; ?>

</div>


<!-- =========================
     EDIT MODAL
========================= -->

<div
    class="modal fade"
    id="editModal"
    tabindex="-1"
>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content"
             style="border:0;border-radius:20px;">

            <div class="modal-header">

                <h5 class="modal-title">
                    <i class="fa-solid fa-pen"
                       style="color:#ff2e63;"></i>

                    Edit Contact
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                ></button>

            </div>


            <form method="POST">

                <div class="modal-body">

                    <input
                        type="hidden"
                        name="contact_id"
                        id="edit_contact_id"
                    >


                    <div class="mb-3">

                        <label class="form-label">
                            Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="edit_name"
                            class="form-control"
                            required
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Phone
                        </label>

                        <input
                            type="tel"
                            name="phone"
                            id="edit_phone"
                            class="form-control"
                            maxlength="10"
                            required
                        >

                    </div>


                    <div class="mb-3">

                        <label class="form-label">
                            Relation
                        </label>

                        <select
                            name="relation"
                            id="edit_relation"
                            class="form-select"
                            required
                        >

                            <option>Father</option>
                            <option>Mother</option>
                            <option>Brother</option>
                            <option>Sister</option>
                            <option>Husband</option>
                            <option>Friend</option>
                            <option>Guardian</option>
                            <option>Other</option>

                        </select>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        name="edit_contact"
                        class="add-btn"
                    >
                        Save Changes
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>



<!-- =========================
     FULL WIDTH BOTTOM NAV
========================= -->

<div class="bottom-nav">

    <a href="emergency_sos.php">
        <i class="fa-solid fa-house"></i>
        <span>Home</span>
    </a>

    <a href="emergency_contacts.php" class="active">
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


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

function editContact(id, name, phone, relation) {

    document.getElementById("edit_contact_id").value = id;
    document.getElementById("edit_name").value = name;
    document.getElementById("edit_phone").value = phone;
    document.getElementById("edit_relation").value = relation;

    const modal = new bootstrap.Modal(
        document.getElementById("editModal")
    );

    modal.show();
}

</script>
<script src="js/script.js"></script>
</body>
</html>
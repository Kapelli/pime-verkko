<?php
session_start();

$is_json_request = (
    strcasecmp($_SERVER["HTTP_ACCEPT"] ?? "", "application/json") === 0
    || isset($_SERVER["HTTP_X_REQUESTED_WITH"])
);

$respond = function (bool $success, string $error = "") use ($is_json_request) {
    if ($is_json_request) {
        header("Content-Type: application/json");
        http_response_code($success ? 200 : 422);
        echo json_encode($success ? ["success" => true] : ["success" => false, "error" => $error]);
        exit;
    }

    if ($success) {
        header("Location: signup-success.html");
        exit;
    }

    $_SESSION["signup_errors"] = [$error];
    header("Location: signup.php");
    exit;
};

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$password_confirmation = $_POST["password_confirmation"] ?? "";

$_SESSION["signup_old"] = ["name" => $name, "email" => $email];

$errors = [];

if ($name === "") {
    $errors[] = "Nimi on pakollinen";
} elseif (mb_strlen($name) < 3) {
    $errors[] = "Nimen pitää olla vähintään 3 merkkiä pitkä";
} elseif (mb_strlen($name) > 20) {
    $errors[] = "Nimi voi olla enintään 20 merkkiä pitkä";
} elseif (!preg_match('/\A[\p{L}\p{N}._ -]+\z/u', $name)) {
    $errors[] = "Nimessä on kiellettyjä merkkejä";
}

if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Anna kelvollinen sähköpostiosoite";
}

if (strlen($password) < 8) {
    $errors[] = "Salasanan pitää olla vähintään 8 merkkiä pitkä";
} elseif (!preg_match("/[a-z]/i", $password)) {
    $errors[] = "Salasanassa pitää olla vähintään yksi kirjain";
} elseif (!preg_match("/[0-9]/", $password)) {
    $errors[] = "Salasanassa pitää olla vähintään yksi numero";
}

if ($password !== $password_confirmation) {
    $errors[] = "Salasanat eivät täsmää";
}

if ($errors) {
    if (!$is_json_request) {
        $_SESSION["signup_errors"] = $errors;
        unset($_SESSION["signup_old"]["password"]);
        header("Location: signup.php");
        exit;
    }

    header("Content-Type: application/json");
    http_response_code(422);
    echo json_encode(["success" => false, "error" => implode(" ", $errors)]);
    exit;
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);
$mysqli = require __DIR__ . "/database.php";

$sql = "INSERT INTO user (name, email, password_hash) VALUES (?, ?, ?)";
$stmt = $mysqli->stmt_init();

if (!$stmt->prepare($sql)) {
    $respond(false, "Rekisteröityminen epäonnistui. Yritä uudelleen.");
}

$stmt->bind_param("sss", $name, $email, $password_hash);

if ($stmt->execute()) {
    unset($_SESSION["signup_old"], $_SESSION["signup_errors"]);
    $respond(true);
}

if ($mysqli->errno === 1062) {
    $respond(false, "Nimi tai sähköpostiosoite on jo käytössä.");
}

$respond(false, "Rekisteröityminen epäonnistui. Yritä uudelleen.");
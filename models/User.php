<?php
require_once(__DIR__ . "/db.php");

function getAllUsers() {
    global $conn;
    $sql = "SELECT id, name, email, phone, address, sport, role, team_name, team_size, promo_code, created_at FROM users ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    $users = array();
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }
    }
    return $users;
}

function getUserById($id) {
    global $conn;
    $sql = "SELECT id, name, email, phone, address, sport, role, team_name, team_size, promo_code, created_at FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $user;
}

function credentialsMatch($email, $password, $role) {
    global $conn;
    $sql = "SELECT * FROM users WHERE email = ? AND role = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $email, $role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    return null;
}

function insertUser($name, $email, $phone, $address, $sport, $role, $teamName, $teamSize, $promoCode, $hashedPassword) {
    global $conn;
    $sql = "INSERT INTO users (name, email, phone, address, sport, role, team_name, team_size, promo_code, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssssss", $name, $email, $phone, $address, $sport, $role, $teamName, $teamSize, $promoCode, $hashedPassword);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    }
    $err = mysqli_errno($conn);
    mysqli_stmt_close($stmt);
    return $err;
}

function updateUser($id, $name, $email, $phone, $address, $sport, $role, $teamName, $promoCode) {
    global $conn;
    $sql = "UPDATE users SET name = ?, email = ?, phone = ?, address = ?, sport = ?, role = ?, team_name = ?, promo_code = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssssssi", $name, $email, $phone, $address, $sport, $role, $teamName, $promoCode, $id);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    }
    $err = mysqli_errno($conn);
    mysqli_stmt_close($stmt);
    return $err;
}

function deleteUser($id) {
    global $conn;
    $sql = "DELETE FROM users WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>

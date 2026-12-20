<?php
// model mane database er kaj ekhane
include_once __DIR__ . "/db.php"; // connection ta ani

function save($name, $email, $phone, $hashed, $sport) {
    global $conn;
    // ? diye jayga rakhi, pore value bosbe
    $sql = "INSERT INTO players (name, email, phone, password, sport) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    // bind_param e data bosai, tai injection hobe na
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $phone, $hashed, $sport);
    if (mysqli_stmt_execute($stmt)) { // ekhon query ta run hobe
        mysqli_stmt_close($stmt);
        return true;
    }
    $err = mysqli_errno($conn); // 1062 hole duplicate email
    mysqli_stmt_close($stmt);
    return $err;
}

function getAll() {
    global $conn;
    // password column ani nai, oita dekhabo na
    $sql = "SELECT id, name, email, phone, sport, created_at FROM players ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    // sob row array kore ferot dei, session e rakha jabe
    return mysqli_fetch_all($result, MYSQLI_ASSOC);
}

function getById($id) {
    global $conn;
    // WHERE id diye sudhu ei player tai
    $sql = "SELECT * FROM players WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $player = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    return $player;
}

function update($id, $name, $email, $phone, $sport) {
    global $conn;
    // update query, password ekhan theke change hobe na
    // WHERE id na dile sob row change hoye jabe
    $sql = "UPDATE players SET name = ?, email = ?, phone = ?, sport = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssssi", $name, $email, $phone, $sport, $id);
    if (mysqli_stmt_execute($stmt)) {
        mysqli_stmt_close($stmt);
        return true;
    }
    $err = mysqli_errno($conn);
    mysqli_stmt_close($stmt);
    return $err;
}

function delete($id) {
    global $conn;
    // WHERE id, sudhu ei player tai delete hobe
    $sql = "DELETE FROM players WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id);
    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    return $ok;
}
?>

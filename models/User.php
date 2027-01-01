<?php
require_once __DIR__ . "/../helpers/validation.php";

class User
{
    private mysqli $conn;

    public function __construct(mysqli $conn)
    {
        $this->conn = $conn;
    }

    public function check(string $role, string $email, string $password): ?array
    {
        if (!validationChoice($role, ["Admin", "Officer", "Verifier", "Student", "Faculty"]) || !validationEmail($email) || $password === "") {
            return null;
        }
        $stmt = mysqli_prepare($this->conn, "SELECT id, role, email, password, full_name, phone FROM users WHERE role = ? AND email = ?");
        mysqli_stmt_bind_param($stmt, "ss", $role, $email);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if ($user && password_verify($password, $user["password"])) {
            return $user;
        }
        return null;
    }

    public function register(array $in): string
    {
        $role = trim($in["role"] ?? "");
        $fullName = trim($in["full_name"] ?? "");
        $email = trim($in["email"] ?? "");
        $phone = trim($in["phone"] ?? "");
        $password = $in["password"] ?? "";
        $confirm = $in["confirm"] ?? "";

        if (!validationChoice($role, ["Student", "Faculty", "Officer", "Verifier"])) {
            return "Please select a valid role.";
        }
        if (!validationTextLength($fullName, 2, 120)) {
            return "Full name must contain 2-120 characters.";
        }
        if ($phone === "") {
            return "Please enter your mobile number.";
        }
        if (!validationBangladeshPhone($phone)) {
            return "Enter a valid 11-digit Bangladesh mobile number.";
        }
        if (!validationEmail($email)) {
            return "Please enter a valid email address.";
        }
        if (strlen($password) < 6 || strlen($password) > 72) {
            return "Password must contain 6-72 characters.";
        }
        if ($password !== $confirm) {
            return "Password and confirm password do not match.";
        }
        $stmt = mysqli_prepare($this->conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            return "This email is already registered.";
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($this->conn, "INSERT INTO users (role, full_name, email, phone, password) VALUES (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "sssss", $role, $fullName, $email, $phone, $hash);
        mysqli_stmt_execute($stmt);
        return "";
    }

    public function profile(int $id): ?array
    {
        $stmt = mysqli_prepare($this->conn, "SELECT id, role, full_name, email, phone, created_at FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $profile = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return $profile ?: null;
    }

    public function updateProfile(int $id, array $in): string
    {
        $fullName = trim($in["full_name"] ?? "");
        $email = trim($in["email"] ?? "");
        $phone = trim($in["phone"] ?? "");

        if (!validationTextLength($fullName, 2, 120)) {
            return "Full name must contain 2-120 characters.";
        }
        if (!validationEmail($email)) {
            return "Please enter a valid email address.";
        }
        if (!validationBangladeshPhone($phone)) {
            return "Enter a valid 11-digit Bangladesh mobile number.";
        }

        $stmt = mysqli_prepare($this->conn, "SELECT id FROM users WHERE email = ? AND id <> ?");
        mysqli_stmt_bind_param($stmt, "si", $email, $id);
        mysqli_stmt_execute($stmt);
        if (mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))) {
            return "This email address is already used by another account.";
        }

        $stmt = mysqli_prepare($this->conn, "UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "sssi", $fullName, $email, $phone, $id);
        mysqli_stmt_execute($stmt);
        return "";
    }

    public function changePassword(int $id, array $in): string
    {
        $current = $in["current_password"] ?? "";
        $new = $in["new_password"] ?? "";
        $confirm = $in["confirm_password"] ?? "";

        if ($current === "" || $new === "" || $confirm === "") {
            return "Complete all password fields.";
        }
        if (strlen($new) < 6 || strlen($new) > 72) {
            return "New password must contain 6-72 characters.";
        }
        if ($new !== $confirm) {
            return "New password and confirmation do not match.";
        }

        $stmt = mysqli_prepare($this->conn, "SELECT password FROM users WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        if (!$user || !password_verify($current, $user["password"])) {
            return "Current password is incorrect.";
        }

        $hash = password_hash($new, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($this->conn, "UPDATE users SET password = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "si", $hash, $id);
        mysqli_stmt_execute($stmt);
        return "";
    }
}

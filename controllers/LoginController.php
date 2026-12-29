<?php
// controllers/LoginController.php
require_once __DIR__ . "/CommonController.php";

class LoginController
{
    // Replace with model call: User::all()
    private $users = [
        ["id"=>"U-001","name"=>"Jamila","username"=>"admin","password"=>"admin1234",
         "email"=>"admin@campus.edu","role"=>"Admin","status"=>"Active"],
        ["id"=>"U-002","name"=>"Tanvir Hossain","username"=>"officer","password"=>"officer123",
         "email"=>"tanvir@campus.edu","role"=>"Officer","status"=>"Active"],
        ["id"=>"U-003","name"=>"Md. Muhtasim Sami","username"=>"student","password"=>"student123",
         "email"=>"24-56464-1@student.aiub.edu","role"=>"Student","status"=>"Active"],
        ["id"=>"U-004","name"=>"Wahidul Alam","username"=>"faculty","password"=>"faculty123",
         "email"=>"wahid.riyad@aiub.edu","role"=>"Faculty","status"=>"Active"],
        ["id"=>"U-010","name"=>"Emrul Hasan","username"=>"jamal","password"=>"jamal1234",
         "email"=>"jamal@campus.edu","role"=>"Officer","status"=>"Pending"],
    ];

    public function validateLogin()
    {
        $username = trim($_POST["username"] ?? "");
        $password = $_POST["password"] ?? "";
        $errors = [];

        if (CommonController::isEmpty($username))
            $errors["username"] = "Please enter your username or email.";

        if (CommonController::isEmpty($password))
            $errors["password"] = "Please enter your password.";
        elseif (strlen($password) < 8)
            $errors["password"] = "Password must be at least 8 characters.";

        if (!empty($errors)) { $_SESSION["loginErrors"] = $errors; return false; }

        $foundUser = null;
        foreach ($this->users as $user) {
            $sameName  = strtolower($user["username"]) === strtolower($username);
            $sameEmail = strtolower($user["email"])    === strtolower($username);
            if ($sameName || $sameEmail) $foundUser = $user;
        }

        if ($foundUser === null || $foundUser["password"] !== $password) {
            $_SESSION["loginMessage"] = ["text"=>"Wrong username or password. Please try again.","type"=>"error"];
            return false;
        }

        if ($foundUser["status"] === "Pending") {
            $_SESSION["loginMessage"] = [
                "text" => "Hello " . $foundUser["name"] . ", your " . strtolower($foundUser["role"]) .
                          " account is waiting for an admin to approve it. Please try again later.",
                "type" => "info"
            ];
            return false;
        }
        if ($foundUser["status"] === "Blocked") {
            $_SESSION["loginMessage"] = ["text"=>"This account is blocked. Please contact the admin.","type"=>"error"];
            return false;
        }

        // Store session + redirect target
        $_SESSION["user"] = $foundUser;
        switch ($foundUser["role"]) {
            case "Admin":   $action = "../views/admin-dashboard.php"; break;
            case "Officer": $action = "../views/officer-dashboard.php"; break;
            case "Student":
            case "Faculty": $action = "../views/student-faculty.php"; break;
            default:        $action = "../views/login.php";
        }
        $_SESSION["redirect"] = $action;
        return true;
    }
}

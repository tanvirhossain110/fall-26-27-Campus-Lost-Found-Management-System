<?php
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/ActivityLog.php";

class AuthController
{
    private User $users;

    public function __construct(mysqli $conn)
    {
        $this->users = new User($conn);
    }

    public function login(): void
    {
        $method = $_SERVER["REQUEST_METHOD"];
        $error = "";
        $email = $_COOKIE["remember_user"] ?? "";

        if (isset($_SESSION["user_id"])) {
            header("Location: index.php?page=home");
            exit;
        }

        if ($method === "POST") {
            $role = trim($_POST["role"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";

            $user = $this->users->check($role, $email, $password);
            if ($user) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = (int)$user["id"];
                $_SESSION["user"] = $user["email"];
                $_SESSION["display_name"] = $user["full_name"] !== "" ? $user["full_name"] : $user["email"];
                $_SESSION["role"] = $user["role"];

                if (isset($_POST["remember"])) {
                    setcookie("remember_user", $email, time() + 86400 * 30, "/", "", false, true);
                } else {
                    setcookie("remember_user", "", time() - 3600, "/");
                }

                (new ActivityLog())->write($email . " logged in");
                header("Location: index.php?page=home");
                exit;
            }
            $error = "Wrong role, email or password.";
        }

        require __DIR__ . "/../views/auth/login/index.php";
    }

    public function register(): void
    {
        $method = $_SERVER["REQUEST_METHOD"];
        $error = "";
        if ($method === "POST") {
            $error = $this->users->register($_POST);
            if ($error === "") {
                header("Location: index.php?page=login&registered=1");
                exit;
            }
        }
        require __DIR__ . "/../views/auth/register/index.php";
    }

    public function logout(): void
    {
        $method = $_SERVER["REQUEST_METHOD"];
        if (isset($_SESSION["user"])) {
            (new ActivityLog())->write($_SESSION["user"] . " logged out");
        }
        session_unset();
        session_destroy();
        setcookie("remember_user", "", time() - 3600, "/");
        header("Location: index.php?page=login");
        exit;
    }
}

<?php
// controllers/RegisterController.php
require_once __DIR__ . "/CommonController.php";

class RegisterController
{
    // model: User::all()
    private $users = [
        ["id"=>"U-001","name"=>"Jamila","username"=>"admin","email"=>"admin@campus.edu","role"=>"Admin","status"=>"Active"],
        ["id"=>"U-002","name"=>"Tanvir Hossain","username"=>"officer","email"=>"tanvir@campus.edu","role"=>"Officer","status"=>"Active",
         "staffId"=>"STF-1001","officeLocation"=>"Main Gate Office","shift"=>"Morning"],
        ["id"=>"U-003","name"=>"Md. Muhtasim Sami","username"=>"student","email"=>"24-56464-1@student.aiub.edu","role"=>"Student","status"=>"Active",
         "studentId"=>"23-51234-1","department"=>"CSE","semester"=>"9th"],
        ["id"=>"U-004","name"=>"Wahidul Alam","username"=>"faculty","email"=>"wahid.riyad@aiub.edu","role"=>"Faculty","status"=>"Active",
         "employeeId"=>"EMP-1001","designation"=>"Lecturer","experience"=>4,"preferredContact"=>"Email"],
        ["id"=>"U-010","name"=>"Emrul Hasan","username"=>"jamal","email"=>"jamal@campus.edu","role"=>"Officer","status"=>"Pending",
         "staffId"=>"STF-1003","officeLocation"=>"Library Front Desk","shift"=>"Morning"],
    ];

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION["register_users"])) $_SESSION["register_users"] = $this->users;
    }

    private function isTaken($property, $value)
    {
        foreach ($_SESSION["register_users"] as $user) {
            if (isset($user[$property]) && strtolower((string)$user[$property]) === strtolower($value))
                return true;
        }
        return false;
    }

    private function isValidStudentId($text)
    {
        if (strlen($text) !== 10 || $text[2] !== "-" || $text[8] !== "-") return false;
        return CommonController::isDigitsOnly(substr($text, 0, 2))
            && CommonController::isDigitsOnly(substr($text, 3, 5))
            && CommonController::isDigitsOnly(substr($text, 9));
    }

    private function getCheckedValues($groupName)
    {
        return $_POST[$groupName] ?? [];
    }

    // ---------- MAIN VALIDATION ----------
    public function validateRegister()
    {
        $errors = [];
        $type = $_POST["userType"] ?? "";

        if ($type === "") {
            $errors["userType"] = "Please choose the type of account.";
            $_SESSION["registerErrors"] = $errors;
            $_SESSION["registerMessage"] = ["text"=>"Please choose the type of account.","type"=>"error"];
            return false;
        }

        // ---- common checks ----
        $fullName = trim($_POST["fullName"] ?? "");
        $email    = trim($_POST["email"] ?? "");
        $phone    = trim($_POST["phone"] ?? "");
        $dob      = $_POST["dob"] ?? "";
        $username = trim($_POST["newUsername"] ?? "");
        $password = $_POST["newPassword"] ?? "";
        $confirm  = $_POST["confirmPassword"] ?? "";
        $gender   = $_POST["gender"] ?? "";

        if (strlen($fullName) < 3) $errors["fullName"] = "Full name must be at least 3 characters.";

        if (CommonController::isEmpty($email))
            $errors["email"] = "Email is required.";
        elseif (!CommonController::isValidEmail($email))
            $errors["email"] = "Please enter a valid email address.";
        elseif ($this->isTaken("email", $email))
            $errors["email"] = "An account with this email already exists.";

        if (!CommonController::isDigitsOnly($phone) || strlen($phone) !== 11 || substr($phone, 0, 2) !== "01")
            $errors["phone"] = "Phone must be 11 digits and start with 01.";

        if ($gender === "") $errors["gender"] = "Please select an option.";

        $minAges = ["Officer"=>18, "Faculty"=>22, "Student"=>16];
        $minAge  = $minAges[$type] ?? 12;
        if ($dob === "") $errors["dob"] = "Date of birth is required.";
        elseif (CommonController::daysBetween($dob, CommonController::todayString()) / 365 < $minAge)
            $errors["dob"] = "A " . strtolower($type) . " must be at least $minAge years old.";

        if (strlen($username) < 4)
            $errors["newUsername"] = "Username must be at least 4 characters.";
        elseif (strpos($username, " ") !== false)
            $errors["newUsername"] = "Username cannot contain spaces.";
        elseif ($this->isTaken("username", $username))
            $errors["newUsername"] = "This username is already taken.";

        if (strlen($password) < 8)
            $errors["newPassword"] = "Password must be at least 8 characters.";
        elseif (!CommonController::hasDigit($password))
            $errors["newPassword"] = "Password must contain at least one digit.";

        if ($confirm === "" || $confirm !== $password)
            $errors["confirmPassword"] = "Password and Confirm Password must match.";

        // ---- type-specific checks ----
        $newUser = [
            "id"       => CommonController::nextId("U", $_SESSION["register_users"]),
            "name"     => $fullName,
            "username" => $username,
            "password" => $password,
            "email"    => $email,
            "phone"    => $phone,
            "gender"   => $gender,
            "dob"      => $dob,
            "role"     => $type,
            "status"   => "Active",
        ];

        if ($type === "Student") {
            $studentId = trim($_POST["studentId"] ?? "");
            $department = $_POST["department"] ?? "";
            $semester   = $_POST["semester"] ?? "";

            if (!$this->isValidStudentId($studentId))
                $errors["studentId"] = "Use the format 23-51234-1.";
            elseif ($this->isTaken("studentId", $studentId))
                $errors["studentId"] = "This student ID is already registered.";

            if ($department === "") $errors["department"] = "Please select your department.";
            if ($semester === "")   $errors["semester"]   = "Please select your semester.";

            $newUser["studentId"]  = $studentId;
            $newUser["department"] = $department;
            $newUser["semester"]   = $semester;
            $newUser["usualItems"] = $this->getCheckedValues("usualItems");
        }
        elseif ($type === "Faculty") {
            $employeeId = strtoupper(trim($_POST["employeeId"] ?? ""));
            $designation = $_POST["designation"] ?? "";
            $expText = $_POST["experience"] ?? "";
            $exp = (int)$expText;
            $prefContact = $_POST["preferredContact"] ?? "";

            if (strlen($employeeId) !== 8 || substr($employeeId, 0, 4) !== "EMP-" ||
                !CommonController::isDigitsOnly(substr($employeeId, 4)))
                $errors["employeeId"] = "Use the format EMP-1234.";
            elseif ($this->isTaken("employeeId", $employeeId))
                $errors["employeeId"] = "This employee ID is already registered.";

            if ($designation === "") $errors["designation"] = "Please select your designation.";
            if ($expText === "" || $exp < 0 || $exp > 40)
                $errors["experience"] = "Enter a number from 0 to 40.";
            if ($prefContact === "") $errors["preferredContact"] = "Please choose a preferred contact method.";

            $newUser["employeeId"]       = $employeeId;
            $newUser["designation"]      = $designation;
            $newUser["experience"]       = $exp;
            $newUser["preferredContact"] = $prefContact;
        }
        else { // Officer
            $staffId = strtoupper(trim($_POST["staffId"] ?? ""));
            $officeLocation = $_POST["officeLocation"] ?? "";
            $shift   = $_POST["shift"] ?? "";
            $address = trim($_POST["officerAddress"] ?? "");

            if (strlen($staffId) !== 8 || substr($staffId, 0, 4) !== "STF-" ||
                !CommonController::isDigitsOnly(substr($staffId, 4)))
                $errors["staffId"] = "Use the format STF-1234.";
            elseif ($this->isTaken("staffId", $staffId))
                $errors["staffId"] = "This staff ID is already registered.";

            if ($officeLocation === "") $errors["officeLocation"] = "Please select your office location.";
            if ($shift === "")          $errors["shift"] = "Please choose a shift.";
            if (strlen($address) < 10)
                $errors["officerAddress"] = "Please write your full address (at least 10 characters).";
            elseif (strlen($address) > 200)
                $errors["officerAddress"] = "Address must be 200 characters or less.";

            $newUser["staffId"]        = $staffId;
            $newUser["officeLocation"] = $officeLocation;
            $newUser["shift"]          = $shift;
            $newUser["address"]        = $address;
            $newUser["status"]         = "Pending";
        }

        if (!empty($errors)) {
            $_SESSION["registerErrors"] = $errors;
            $_SESSION["registerMessage"] = ["text"=>"Please fix the fields marked in red.","type"=>"error"];
            return false;
        }

        // Valid → save user (demo: session array)
        $_SESSION["register_users"][] = $newUser;

        $text = "Welcome, <strong>" . htmlspecialchars($newUser["name"]) . "</strong>! Your " .
                strtolower($type) . " account was created (user id " . $newUser["id"] . "). ";
        if ($newUser["status"] === "Pending") {
            $text .= "An admin will check your details; you can log in after approval.";
        } else {
            $text .= "<a href='../views/login.php'>Log in now</a>.";
        }
        $_SESSION["registerMessage"] = ["text"=>$text,"type"=>"success"];
        return true;
    }

    // Password strength (called for live feedback)
    public function passwordStrength($password)
    {
        if ($password === "") return "";
        $score = 0;
        if (strlen($password) >= 8)  $score++;
        if (strlen($password) >= 12) $score++;
        if (CommonController::hasDigit($password)) $score++;
        if (strtolower($password) !== $password)   $score++;

        if ($score <= 1) return "Strength: weak";
        if ($score <= 2) return "Strength: fair";
        return "Strength: strong";
    }
}

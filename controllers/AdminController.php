<?php
// controllers/AdminController.php

class AdminController
{
    private $adminPassword = "Admin@123";

    private $users = [
        ["id"=>"U001","name"=>"Rahim Ahmed","email"=>"rahim@gmail.com","studentid"=>"24-10001-1","role"=>"Student","status"=>"Active"],
        ["id"=>"U002","name"=>"Karim Hasan","email"=>"karim@gmail.com","studentid"=>"24-10002-1","role"=>"Faculty","status"=>"Active"],
        ["id"=>"U003","name"=>"Tanvir Hossain","email"=>"tanvir@gmail.com","studentid"=>"24-10003-1","role"=>"Admin","status"=>"Active"],
    ];

    private $categories = [
        ["id"=>"C001","name"=>"Electronics","description"=>"Mobile, Laptop, Charger"],
        ["id"=>"C002","name"=>"Documents","description"=>"ID Card, Certificates, Books"],
        ["id"=>"C003","name"=>"Personal Items","description"=>"Wallet, Bag, Keys"],
    ];

    private $roles = [
        ["id"=>"R001","name"=>"Student / Faculty","description"=>"Report and search items"],
        ["id"=>"R002","name"=>"Lost & Found Officer","description"=>"Manage found items"],
        ["id"=>"R003","name"=>"Claim Verification Officer","description"=>"Verify ownership claims"],
        ["id"=>"R004","name"=>"Admin","description"=>"Manage complete system"],
    ];

    private $locations = [
        ["id"=>"L001","name"=>"Library","building"=>"Building A","floor"=>"2nd Floor"],
        ["id"=>"L002","name"=>"Cafeteria","building"=>"Building B","floor"=>"Ground Floor"],
        ["id"=>"L003","name"=>"Computer Lab","building"=>"Building C","floor"=>"3rd Floor"],
    ];

    // Editing indexes (stored in session)
    private function editing($key, $value = null)
    {
        if (!isset($_SESSION["editing"][$key])) $_SESSION["editing"][$key] = -1;
        if ($value !== null) $_SESSION["editing"][$key] = $value;
        return $_SESSION["editing"][$key];
    }

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        // Persist demo data in session so edits survive redirects
        if (!isset($_SESSION["admin_users"]))      $_SESSION["admin_users"]      = $this->users;
        if (!isset($_SESSION["admin_categories"])) $_SESSION["admin_categories"] = $this->categories;
        if (!isset($_SESSION["admin_roles"]))      $_SESSION["admin_roles"]      = $this->roles;
        if (!isset($_SESSION["admin_locations"]))  $_SESSION["admin_locations"]  = $this->locations;
        if (!isset($_SESSION["admin_password"]))   $_SESSION["admin_password"]   = $this->adminPassword;
    }

    // ---------- USERS ----------
    public function renderUsers()
    {
        $out = "";
        foreach ($_SESSION["admin_users"] as $i => $u) {
            $out .= "<tr id='row$i'>"
                  . "<td>{$u['id']}</td><td>{$u['name']}</td><td>{$u['email']}</td>"
                  . "<td>{$u['studentid']}</td><td>{$u['role']}</td><td>{$u['status']}</td>"
                  . "<td><button type='button' onclick='editUser($i)'>Edit</button> "
                  . "<button type='button' onclick='deleteUser($i)'>Delete</button></td></tr>";
        }
        return $out;
    }

    public function addUser()
    {
        $name      = trim($_POST["name"] ?? "");
        $email     = trim($_POST["email"] ?? "");
        $studentid = trim($_POST["studentid"] ?? "");
        $role      = $_POST["role"] ?? "";

        if ($name === "" || $email === "" || $studentid === "") {
            $_SESSION["error"] = "Please fill in all required fields.";
            return false;
        }

        $edit = $this->editing("user");
        if ($edit === -1) {
            $_SESSION["admin_users"][] = [
                "id" => "U00" . (count($_SESSION["admin_users"]) + 1),
                "name" => $name, "email" => $email,
                "studentid" => $studentid, "role" => $role, "status" => "Active",
            ];
            $_SESSION["error"] = "User added successfully.";
        } else {
            $_SESSION["admin_users"][$edit]["name"]      = $name;
            $_SESSION["admin_users"][$edit]["email"]     = $email;
            $_SESSION["admin_users"][$edit]["studentid"] = $studentid;
            $_SESSION["admin_users"][$edit]["role"]      = $role;
            $this->editing("user", -1);
            $_SESSION["error"] = "User updated successfully.";
        }
        return true;
    }

    public function editUser($index)
    {
        $this->editing("user", $index);
        $_SESSION["error"] = "Edit the information and click Update User.";
    }

    public function deleteUser($index)
    {
        $_SESSION["admin_users"] = array_values(array_merge(
            array_slice($_SESSION["admin_users"], 0, $index),
            array_slice($_SESSION["admin_users"], $index + 1)
        ));
    }

    // ---------- CATEGORIES ----------
    public function renderCategories()
    {
        $out = "";
        foreach ($_SESSION["admin_categories"] as $i => $c) {
            $out .= "<tr id='row$i'><td>{$c['id']}</td><td>{$c['name']}</td>"
                  . "<td>{$c['description']}</td>"
                  . "<td><button type='button' onclick='editCategory($i)'>Edit</button> "
                  . "<button type='button' onclick='deleteCategory($i)'>Delete</button></td></tr>";
        }
        return $out;
    }

    public function addCategory()
    {
        $name = trim($_POST["categoryname"] ?? "");
        $desc = trim($_POST["description"] ?? "");
        if ($name === "") { $_SESSION["error"] = "Enter category name."; return false; }

        $edit = $this->editing("category");
        if ($edit === -1) {
            $_SESSION["admin_categories"][] = [
                "id" => "C00" . (count($_SESSION["admin_categories"]) + 1),
                "name" => $name, "description" => $desc,
            ];
            $_SESSION["error"] = "Category added successfully.";
        } else {
            $_SESSION["admin_categories"][$edit]["name"] = $name;
            $_SESSION["admin_categories"][$edit]["description"] = $desc;
            $this->editing("category", -1);
            $_SESSION["error"] = "Category updated successfully.";
        }
        return true;
    }

    public function editCategory($index) { $this->editing("category", $index); }

    public function deleteCategory($index)
    {
        $_SESSION["admin_categories"] = array_values(array_merge(
            array_slice($_SESSION["admin_categories"], 0, $index),
            array_slice($_SESSION["admin_categories"], $index + 1)
        ));
    }

    // ---------- ROLES ----------
    public function renderRoles()
    {
        $out = "";
        foreach ($_SESSION["admin_roles"] as $i => $r) {
            $out .= "<tr id='row$i'><td>{$r['id']}</td><td>{$r['name']}</td>"
                  . "<td>{$r['description']}</td>"
                  . "<td><button type='button' onclick='editRole($i)'>Edit</button> "
                  . "<button type='button' onclick='deleteRole($i)'>Delete</button></td></tr>";
        }
        return $out;
    }

    public function addRole()
    {
        $name = trim($_POST["rolename"] ?? "");
        $desc = trim($_POST["description"] ?? "");
        if ($name === "") { $_SESSION["error"] = "Enter role name."; return false; }

        $edit = $this->editing("role");
        if ($edit === -1) {
            $_SESSION["admin_roles"][] = [
                "id" => "R00" . (count($_SESSION["admin_roles"]) + 1),
                "name" => $name, "description" => $desc,
            ];
            $_SESSION["error"] = "Role added successfully.";
        } else {
            $_SESSION["admin_roles"][$edit]["name"] = $name;
            $_SESSION["admin_roles"][$edit]["description"] = $desc;
            $this->editing("role", -1);
            $_SESSION["error"] = "Role updated successfully.";
        }
        return true;
    }

    public function editRole($index) { $this->editing("role", $index); }

    public function deleteRole($index)
    {
        $_SESSION["admin_roles"] = array_values(array_merge(
            array_slice($_SESSION["admin_roles"], 0, $index),
            array_slice($_SESSION["admin_roles"], $index + 1)
        ));
    }

    // ---------- LOCATIONS ----------
    public function renderLocations()
    {
        $out = "";
        foreach ($_SESSION["admin_locations"] as $i => $l) {
            $out .= "<tr id='row$i'><td>{$l['id']}</td><td>{$l['name']}</td>"
                  . "<td>{$l['building']}</td><td>{$l['floor']}</td>"
                  . "<td><button type='button' onclick='editLocation($i)'>Edit</button> "
                  . "<button type='button' onclick='deleteLocation($i)'>Delete</button></td></tr>";
        }
        return $out;
    }

    public function addLocation()
    {
        $name     = trim($_POST["locationname"] ?? "");
        $building = trim($_POST["building"] ?? "");
        $floor    = trim($_POST["floor"] ?? "");
        if ($name === "") { $_SESSION["error"] = "Enter location name."; return false; }

        $edit = $this->editing("location");
        if ($edit === -1) {
            $_SESSION["admin_locations"][] = [
                "id" => "L00" . (count($_SESSION["admin_locations"]) + 1),
                "name" => $name, "building" => $building, "floor" => $floor,
            ];
            $_SESSION["error"] = "Location added successfully.";
        } else {
            $_SESSION["admin_locations"][$edit]["name"]     = $name;
            $_SESSION["admin_locations"][$edit]["building"] = $building;
            $_SESSION["admin_locations"][$edit]["floor"]    = $floor;
            $this->editing("location", -1);
            $_SESSION["error"] = "Location updated successfully.";
        }
        return true;
    }

    public function editLocation($index) { $this->editing("location", $index); }

    public function deleteLocation($index)
    {
        $_SESSION["admin_locations"] = array_values(array_merge(
            array_slice($_SESSION["admin_locations"], 0, $index),
            array_slice($_SESSION["admin_locations"], $index + 1)
        ));
    }

    // ---------- PASSWORD ----------
    public function changePassword()
    {
        $current = $_POST["currentpassword"] ?? "";
        $password = $_POST["newpassword"] ?? "";
        $confirm  = $_POST["confirmpassword"] ?? "";

        if ($current === "" || $password === "" || $confirm === "") {
            $_SESSION["passwordError"] = "Please fill in all password fields.";
            return false;
        }
        if ($current !== $_SESSION["admin_password"]) {
            $_SESSION["passwordError"] = "Current password is incorrect.";
            return false;
        }
        if ($password !== $confirm) {
            $_SESSION["passwordError"] = "New passwords do not match.";
            return false;
        }
        if ($current === $password) {
            $_SESSION["passwordError"] = "New password must be different from current password.";
            return false;
        }
        $_SESSION["admin_password"] = $password;
        $_SESSION["passwordError"] = "Password updated successfully.";
        return true;
    }

    // ---------- REPORT ----------
    public function reportType()
    {
        $type = $_POST["reportType"] ?? "";
        switch ($type) {
            case "Lost Items":  $msg = "Lost Items Report Selected"; break;
            case "Found Items": $msg = "Found Items Report Selected"; break;
            case "Claims":      $msg = "Claims Report Selected"; break;
            default:            $msg = "All Reports Selected";
        }
        $_SESSION["reportResult"] = $msg;
        return $msg;
    }
}

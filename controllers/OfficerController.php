<?php
// controllers/OfficerController.php
require_once __DIR__ . "/CommonController.php";

class OfficerController
{
    private $foundItems = [
        ["id"=>"F001","name"=>"Mobile Phone","category"=>"Electronics","location"=>"Library","date"=>"2026-10-20","status"=>"In Storage"],
        ["id"=>"F002","name"=>"Student ID Card","category"=>"Documents","location"=>"Cafeteria","date"=>"2026-10-21","status"=>"Pending Collection"],
        ["id"=>"F003","name"=>"Backpack","category"=>"Bags","location"=>"Classroom","date"=>"2026-10-22","status"=>"In Storage"],
    ];

    private $appointments = [
        ["id"=>"A001","name"=>"Rahim Ahmed","studentId"=>"24-10001-1","item"=>"Mobile Phone","date"=>"2026-11-15","time"=>"10:00","status"=>"Scheduled"],
        ["id"=>"A002","name"=>"Karim Hasan","studentId"=>"24-10002-1","item"=>"Student ID Card","date"=>"2026-11-16","time"=>"11:30","status"=>"Scheduled"],
    ];

    private $handovers = [
        ["id"=>"H001","itemId"=>"F003","item"=>"Backpack","name"=>"Tanvir Hossain","studentId"=>"24-10003-1","date"=>"2026-10-25","time"=>"12:00","verification"=>"Verified"],
    ];

    private $demoPassword = "officer123";
    private $editItemIndex = -1;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION["officer_foundItems"]))   $_SESSION["officer_foundItems"]   = $this->foundItems;
        if (!isset($_SESSION["officer_appointments"])) $_SESSION["officer_appointments"] = $this->appointments;
        if (!isset($_SESSION["officer_handovers"]))    $_SESSION["officer_handovers"]    = $this->handovers;
        if (!isset($_SESSION["officer_password"]))     $_SESSION["officer_password"]     = $this->demoPassword;
    }

    public function showStatus($status)
    {
        $valid = ["In Storage","Pending Collection","Handed Over","Scheduled","Completed","Cancelled"];
        return in_array($status, $valid) ? $status : "Unknown";
    }

    // ---------- FOUND ITEMS ----------
    public function renderItems($items = null)
    {
        $items = $items ?? $_SESSION["officer_foundItems"];
        $out = "";
        foreach ($items as $item) {
            $i = array_search($item, $_SESSION["officer_foundItems"], true);
            $out .= "<tr><td>{$item['id']}</td><td>{$item['name']}</td><td>{$item['category']}</td>"
                  . "<td>{$item['location']}</td><td>{$item['date']}</td>"
                  . "<td>" . $this->showStatus($item["status"]) . "</td>"
                  . "<td><button type='button' onclick='editItem($i)'>Edit</button> "
                  . "<button type='button' onclick='deleteItem($i)'>Delete</button></td></tr>";
        }
        return $out;
    }

    public function saveItem()
    {
        $name     = trim($_POST["itemName"] ?? "");
        $category = $_POST["category"] ?? "";
        $location = trim($_POST["location"] ?? "");
        $date     = $_POST["foundDate"] ?? "";
        $status   = $_POST["itemStatus"] ?? "";

        if ($name === "" || $location === "" || $date === "") {
            $_SESSION["itemError"] = "Please fill all required fields.";
            return false;
        }

        if ($this->editItemIndex === -1) {
            $_SESSION["officer_foundItems"][] = [
                "id" => "F00" . (count($_SESSION["officer_foundItems"]) + 1),
                "name" => $name, "category" => $category, "location" => $location,
                "date" => $date, "status" => $status,
            ];
        } else {
            $i = $this->editItemIndex;
            $_SESSION["officer_foundItems"][$i] = array_merge(
                $_SESSION["officer_foundItems"][$i],
                ["name"=>$name,"category"=>$category,"location"=>$location,"date"=>$date,"status"=>$status]
            );
            $this->editItemIndex = -1;
        }
        $_SESSION["itemError"] = "";
        return true;
    }

    public function editItem($index) { $this->editItemIndex = $index; }

    public function deleteItem($index)
    {
        $_SESSION["officer_foundItems"] = CommonController::removeAt($_SESSION["officer_foundItems"], $index);
        if ($this->editItemIndex === $index) $this->editItemIndex = -1;
    }

    public function searchItems()
    {
        $kw = strtolower($_POST["itemSearch"] ?? "");
        $result = array_filter($_SESSION["officer_foundItems"], function ($item) use ($kw) {
            return strpos(strtolower($item["name"]), $kw) !== false
                || strpos(strtolower($item["id"]), $kw) !== false
                || strpos(strtolower($item["category"]), $kw) !== false
                || strpos(strtolower($item["location"]), $kw) !== false;
        });
        return $this->renderItems(array_values($result));
    }

    // ---------- APPOINTMENTS ----------
    public function renderAppointments($searchText = "")
    {
        $searchText = strtolower($searchText);
        $out = "";
        foreach ($_SESSION["officer_appointments"] as $i => $a) {
            $searchData = strtolower($a["name"] . " " . $a["studentId"] . " " . $a["item"]);
            if (strpos($searchData, $searchText) !== false) {
                $out .= "<tr><td>{$a['id']}</td><td>{$a['name']}</td><td>{$a['studentId']}</td>"
                      . "<td>{$a['item']}</td><td>{$a['date']}</td><td>{$a['time']}</td>"
                      . "<td>" . $this->showStatus($a["status"]) . "</td>"
                      . "<td><button type='button' onclick='updateAppointment($i)'>Complete</button> "
                      . "<button type='button' onclick='cancelAppointment($i)'>Cancel</button></td></tr>";
            }
        }
        return $out;
    }

    public function saveAppointment()
    {
        $name      = trim($_POST["studentName"] ?? "");
        $studentId = trim($_POST["studentId"] ?? "");
        $item      = trim($_POST["appointmentItem"] ?? "");
        $date      = $_POST["appointmentDate"] ?? "";
        $time      = $_POST["appointmentTime"] ?? "";
        $status    = $_POST["appointmentStatus"] ?? "";

        if ($name === "" || $studentId === "" || $item === "" || $date === "" || $time === "") {
            $_SESSION["appointmentError"] = "Please fill all required fields.";
            return false;
        }
        $_SESSION["officer_appointments"][] = [
            "id" => "A00" . (count($_SESSION["officer_appointments"]) + 1),
            "name" => $name, "studentId" => $studentId, "item" => $item,
            "date" => $date, "time" => $time, "status" => $status,
        ];
        $_SESSION["appointmentError"] = "";
        return true;
    }

    public function updateAppointment($index) { $_SESSION["officer_appointments"][$index]["status"] = "Completed"; }
    public function cancelAppointment($index) { $_SESSION["officer_appointments"][$index]["status"] = "Cancelled"; }

    public function searchAppointments()
    {
        return $this->renderAppointments($_POST["appointmentSearch"] ?? "");
    }

    // ---------- HANDOVER ----------
    public function saveHandover()
    {
        $itemId    = trim($_POST["handoverItemId"] ?? "");
        $item      = trim($_POST["handoverItemName"] ?? "");
        $name      = trim($_POST["receiverName"] ?? "");
        $studentId = trim($_POST["receiverId"] ?? "");
        $date      = $_POST["handoverDate"] ?? "";
        $time      = $_POST["handoverTime"] ?? "";
        $verified  = $_POST["verification"] ?? "";

        if ($itemId === "" || $item === "" || $name === "" || $studentId === "" || $date === "" || $time === "") {
            $_SESSION["handoverError"] = "Please fill all required fields.";
            return false;
        }
        if ($verified !== "Verified") {
            $_SESSION["handoverError"] = "Ownership must be verified before handover.";
            return false;
        }

        $found = false;
        foreach ($_SESSION["officer_foundItems"] as $i => $fi) {
            if ($fi["id"] === $itemId && strtolower($fi["name"]) === strtolower($item)) {
                $found = true;
                if ($fi["status"] === "Handed Over") {
                    $_SESSION["handoverError"] = "This item has already been handed over.";
                    return false;
                }
                $_SESSION["officer_foundItems"][$i]["status"] = "Handed Over";
            }
        }
        if (!$found) {
            $_SESSION["handoverError"] = "Item ID or Item Name does not match.";
            return false;
        }

        $_SESSION["officer_handovers"][] = [
            "id" => "H00" . (count($_SESSION["officer_handovers"]) + 1),
            "itemId" => $itemId, "item" => $item, "name" => $name,
            "studentId" => $studentId, "date" => $date, "time" => $time,
            "verification" => $verified,
        ];
        $_SESSION["handoverError"] = "Handover completed successfully.";
        return true;
    }

    public function renderHistory($searchText = "")
    {
        $searchText = strtolower($searchText);
        $out = "";
        foreach ($_SESSION["officer_handovers"] as $r) {
            $searchData = strtolower($r["id"]." ".$r["itemId"]." ".$r["name"]." ".$r["studentId"]." ".$r["item"]);
            if (strpos($searchData, $searchText) !== false) {
                $out .= "<tr><td>{$r['id']}</td><td>{$r['itemId']}</td><td>{$r['item']}</td>"
                      . "<td>{$r['name']}</td><td>{$r['studentId']}</td><td>{$r['date']}</td>"
                      . "<td>{$r['time']}</td><td>{$r['verification']}</td></tr>";
            }
        }
        return $out;
    }

    public function searchHistory() { return $this->renderHistory($_POST["historySearch"] ?? ""); }

    // ---------- DASHBOARD ----------
    public function generateDashboard()
    {
        $total = count($_SESSION["officer_foundItems"]);
        $storage = $pending = $handed = 0;
        foreach ($_SESSION["officer_foundItems"] as $i) {
            if ($i["status"] === "In Storage") $storage++;
            elseif ($i["status"] === "Pending Collection") $pending++;
            elseif ($i["status"] === "Handed Over") $handed++;
        }
        $recent = array_slice($_SESSION["officer_foundItems"], -3);
        $recentRows = "";
        foreach ($recent as $r) {
            $recentRows .= "<tr><td>{$r['id']}</td><td>{$r['name']}</td><td>{$r['category']}</td>"
                         . "<td>{$r['location']}</td><td>{$r['date']}</td>"
                         . "<td>" . $this->showStatus($r["status"]) . "</td></tr>";
        }
        return ["total"=>$total,"storage"=>$storage,"pending"=>$pending,"handed"=>$handed,"recent"=>$recentRows];
    }

    // ---------- PROFILE / PASSWORD ----------
    public function updateProfile()
    {
        $name  = trim($_POST["officerName"] ?? "");
        $email = trim($_POST["officerEmail"] ?? "");
        $phone = trim($_POST["officerPhone"] ?? "");
        if ($name === "" || $email === "" || $phone === "") {
            $_SESSION["profileMessage"] = "Please fill all fields.";
            return false;
        }
        $_SESSION["profileMessage"] = "Profile updated successfully.";
        return true;
    }

    public function changePassword()
    {
        $current = $_POST["currentPassword"] ?? "";
        $newPass = $_POST["newPassword"] ?? "";
        $confirm = $_POST["confirmPassword"] ?? "";

        if ($current !== $_SESSION["officer_password"]) {
            $_SESSION["passwordError"] = "Current password is incorrect.";
            return false;
        }
        if ($newPass !== $confirm) {
            $_SESSION["passwordError"] = "New password and confirm password do not match.";
            return false;
        }
        $_SESSION["officer_password"] = $newPass;
        $_SESSION["passwordError"] = "Password changed successfully.";
        return true;
    }
}

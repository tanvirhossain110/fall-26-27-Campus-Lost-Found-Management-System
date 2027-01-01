<?php
require_once __DIR__ . "/../models/Campus.php";
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../models/ActivityLog.php";

class ModuleController
{
    private Campus $db;
    private User $users;

    public function __construct(mysqli $conn)
    {
        $this->db = new Campus($conn);
        $this->users = new User($conn);
    }

    public function show(string $page): void
    {
        $method = $_SERVER["REQUEST_METHOD"];
        if (!isset($_SESSION["user_id"])) {
            header("Location: index.php?page=login");
            exit;
        }

        $role = $_SESSION["role"] ?? "";
        $folder = match ($role) {
            "Admin" => "admin",
            "Officer" => "officer",
            "Verifier" => "verifier",
            "Student", "Faculty" => "student",
            default => ""
        };

        if ($folder === "") {
            header("Location: index.php?page=login");
            exit;
        }

        $menu = require __DIR__ . "/../models/$folder/modules.php";
        if (!isset($menu["pages"][$page])) {
            header("Location: index.php?page=home");
            exit;
        }

        $config = $menu["pages"][$page];
        $title = $config["title"];
        $error = "";
        $success = "";
        $rows = [];
        $options = [];
        $edit = [];
        $resultTitle = "";
        $reportRows = [];
        $profile = [];
        $uid = (int)$_SESSION["user_id"];

        if ($config["type"] === "profile") {
            if ($method === "POST") {
                $action = $_POST["action"] ?? "";
                if ($action === "update_profile") {
                    $error = $this->users->updateProfile($uid, $_POST);
                    if ($error === "") {
                        $profile = $this->users->profile($uid);
                        $_SESSION["user"] = $profile["email"];
                        $_SESSION["display_name"] = $profile["full_name"];
                        (new ActivityLog())->write($_SESSION["user"] . " updated their profile");
                        header("Location: index.php?page=profile&updated=1");
                        exit;
                    }
                } elseif ($action === "change_password") {
                    $error = $this->users->changePassword($uid, $_POST);
                    if ($error === "") {
                        (new ActivityLog())->write($_SESSION["user"] . " changed their password");
                        header("Location: index.php?page=profile&password_updated=1");
                        exit;
                    }
                }
            }
            $profile = $this->users->profile($uid) ?? [];
            if (isset($_GET["updated"])) {
                $success = "Your profile information has been updated.";
            } elseif (isset($_GET["password_updated"])) {
                $success = "Your password has been changed successfully.";
            }
        } elseif ($config["type"] === "crud") {
            if ($method === "POST") {
                $error = $this->db->save($config, $_POST, $uid, $role);
                if ($error === "") {
                    if ($page === "users" && (int)($_POST["id"] ?? 0) === $uid) {
                        $_SESSION["user"] = trim($_POST["email"] ?? $_SESSION["user"]);
                        $_SESSION["display_name"] = trim($_POST["full_name"] ?? $_SESSION["display_name"]);
                    }
                    (new ActivityLog())->write($_SESSION["user"] . " saved a record in " . $page);
                    header("Location: index.php?page=" . urlencode($page) . "&saved=1");
                    exit;
                }
            }

            $rows = $this->db->moduleRows($page, $config, $uid);
            foreach ($config["fields"] as $field => $type) {
                $options[$field] = $this->db->options($type);
            }
            if (isset($_GET["edit"])) {
                foreach ($rows as $row) {
                    if ((int)$row["id"] === (int)$_GET["edit"]) {
                        $edit = $row;
                        break;
                    }
                }
            }
            if (isset($_GET["saved"])) {
                $success = "Record saved successfully.";
            }
        } else {
            $this->feature($page, $method, $uid, $role, $error, $rows, $options, $resultTitle, $edit, $reportRows);
        }

        if ($page === "claims" && isset($_GET["submitted"])) {
            $success = "Your claim request has been submitted for verification.";
        } elseif ($page === "storage-allocation" && isset($_GET["saved"])) {
            $success = "Storage allocation saved successfully.";
        } elseif ($page === "ownership-checklist" && isset($_GET["saved"])) {
            $success = "Ownership verification checklist saved successfully.";
        } elseif ($page === "claim-decisions" && isset($_GET["saved"])) {
            $success = "Claim decision saved successfully.";
        } elseif ($page === "handover-history" && isset($_GET["completed"])) {
            $success = "Item handover completed and the claim status was updated.";
        } elseif ($page === "role-management" && isset($_GET["updated"])) {
            $success = "User role updated successfully.";
        } elseif ($page === "role-management" && isset($_GET["deleted"])) {
            $success = "User account deleted successfully.";
        }

        if ($config["type"] !== "profile" && $config["type"] !== "crud") {
            (new ActivityLog())->write($_SESSION["user"] . " opened " . $page);
        }

        $viewPath = __DIR__ . "/../views/" . $folder . "/" . $page . "/index.php";
        if (!file_exists($viewPath)) {
            http_response_code(500);
            exit("The requested page view is missing: " . htmlspecialchars($page));
        }
        require $viewPath;
    }

    private function feature(string $page, string $method, int $uid, string $role, string &$error, array &$rows, array &$options, string &$resultTitle, array &$edit, array &$reportRows): void
    {
        if ($page === "home") {
            $rows = $this->db->dashboard($role, $uid);
            return;
        }

        if ($page === "claims") {
            $options["found"] = $this->db->availableClaimItems();
            if ($method === "POST") {
                $error = $this->db->submitClaim($uid, $_POST);
                if ($error === "") {
                    (new ActivityLog())->write("Claim submitted by user " . $uid);
                    header("Location: index.php?page=claims&submitted=1");
                    exit;
                }
            }
            $rows = $this->db->myClaims($uid);
            $resultTitle = "My Claim Requests";
            return;
        }

        if ($page === "matching") {
            $rows = $this->db->matchingItems($uid);
            $resultTitle = "Potential Matching Items";
            return;
        }

        if ($page === "digital-pass") {
            $rows = $this->db->digitalPasses($uid);
            $resultTitle = "Approved Digital Claim Passes";
            return;
        }

        if ($page === "found-report") {
            $rows = $this->db->foundReport($_GET);
            $options["categories"] = $this->db->options("category");
            $resultTitle = "Found Item Report";
            return;
        }

        if ($page === "storage-allocation") {
            $options["found"] = $this->db->options("found_item");
            if ($method === "POST") {
                $error = $this->db->allocateStorage($uid, $_POST);
                if ($error === "") {
                    (new ActivityLog())->write("Storage allocated for found item " . (int)$_POST["found_id"]);
                    header("Location: index.php?page=storage-allocation&saved=1");
                    exit;
                }
            }
            $rows = $this->db->storageRows();
            $resultTitle = "Current Storage Allocations";
            return;
        }

        if ($page === "item-handover") {
            if ($method === "POST") {
                $code = (string)($_POST["claim_pass_code"] ?? "");
                $error = $this->db->completeHandover($code, (string)($_POST["receiver"] ?? ""), $uid);
                if ($error === "") {
                    (new ActivityLog())->write("Handover completed using collection pass " . strtoupper(trim($code)));
                    header("Location: index.php?page=handover-history&completed=1");
                    exit;
                }
            }
            $resultTitle = "Verify Digital Claim Pass";
            return;
        }

        if ($page === "handover-history") {
            $rows = $this->db->handoverHistory();
            $resultTitle = "Completed Handover Records";
            return;
        }

        if ($page === "ownership-checklist") {
            $options["claims"] = $this->db->pendingClaimOptions();
            if ($method === "POST") {
                $error = $this->db->saveVerificationChecklist($uid, $_POST);
                if ($error === "") {
                    (new ActivityLog())->write("Ownership checklist completed for claim " . (int)$_POST["claim_id"]);
                    header("Location: index.php?page=ownership-checklist&saved=1");
                    exit;
                }
            }
            $rows = $this->db->verificationChecklistRows();
            $resultTitle = "Completed Verification Checklists";
            return;
        }

        if ($page === "multiple-claims") {
            $found = (int)($_GET["found_id"] ?? 0);
            $options["found"] = $this->db->foundItemOptionsForComparison();
            if ($found > 0) {
                $rows = $this->db->claimsForFoundItem($found);
            }
            $resultTitle = "Claims for Selected Found Item";
            return;
        }

        if ($page === "claim-decisions") {
            $options["claims"] = $this->db->pendingClaimOptions();
            if ($method === "POST") {
                $error = $this->db->decideClaim($uid, $_POST);
                if ($error === "") {
                    (new ActivityLog())->write("Claim " . (int)$_POST["claim_id"] . " " . (string)$_POST["decision"]);
                    header("Location: index.php?page=claim-decisions&saved=1");
                    exit;
                }
            }
            $rows = $this->db->allClaimRows();
            $resultTitle = "Claim Decisions";
            return;
        }

        if ($page === "decision-report") {
            $rows = $this->db->decisionReportRows();
            $resultTitle = "Claim Decision Report";
            return;
        }

        if ($page === "location-analysis") {
            $rows = $this->db->locationAnalysisRows();
            $resultTitle = "Lost Item Location Analysis";
            return;
        }

        if ($page === "category-statistics") {
            $rows = $this->db->categoryStatisticsRows();
            $resultTitle = "Category-wise Statistics";
            return;
        }

        if ($page === "unclaimed-report") {
            $rows = $this->db->unclaimedReportRows();
            $resultTitle = "Unclaimed Found Items";
            return;
        }

        if ($page === "activity-log") {
            $rows = (new ActivityLog())->latest();
            $resultTitle = "Recent System Activities";
            return;
        }

        if ($page === "role-management") {
            if ($method === "POST") {
                $targetId = (int)($_POST["user_id"] ?? 0);
                if (isset($_POST["delete_user"])) {
                    $error = $this->db->deleteManagedUser($uid, $_POST);
                    if ($error === "") {
                        (new ActivityLog())->write("Administrator deleted user " . $targetId);
                        header("Location: index.php?page=role-management&deleted=1");
                        exit;
                    }
                } else {
                    $error = $this->db->updateManagedUser($uid, $_POST);
                    if ($error === "") {
                        (new ActivityLog())->write("Administrator updated account details for user " . $targetId);
                        header("Location: index.php?page=role-management&updated=1");
                        exit;
                    }
                    $edit = ["id" => $targetId, "full_name" => trim((string)($_POST["full_name"] ?? "")), "email" => trim((string)($_POST["email"] ?? "")), "role" => trim((string)($_POST["role"] ?? ""))];
                }
            }
            $rows = $this->db->managedUsers();
            if (isset($_GET["edit"])) {
                foreach ($rows as $row) {
                    if ((int)$row["id"] === (int)$_GET["edit"]) { $edit = $row; break; }
                }
            }
            $resultTitle = "Manage User Roles";
            return;
        }

        if ($page === "reports-analytics") {
            $rows = $this->db->adminReportSummary();
            $reportType = (string)($_GET["report_type"] ?? "");
            $reportRows = $this->db->adminReportRows($reportType);
            $resultTitle = match ($reportType) {
                "lost" => "Lost Items Report",
                "found" => "Found Items Report",
                "claims" => "Claims Report",
                "unclaimed" => "Unclaimed Items Report",
                default => ""
            };
            return;
        }
    }
}

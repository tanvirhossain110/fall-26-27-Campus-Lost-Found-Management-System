<?php
// controllers/StudentFacultyController.php
require_once __DIR__ . "/CommonController.php";

class StudentFacultyController
{
    private $currentUserId   = "U-003";
    private $currentUserName = "Rahim Uddin";
    private $currentUserPhone= "01711000003";

    private $lostItems = [
        ["id"=>"L-001","reporterId"=>"U-003","reporterName"=>"Muhtasim Sami",
         "itemName"=>"Black backpack","category"=>"Bags","location"=>"Library 5th floor",
         "dateLost"=>"2026-11-01","description"=>"Black Nike backpack with a laptop inside.","status"=>"Open"],
    ];

    private $foundItems = [
        ["id"=>"F-001","finderId"=>"U-004","finderName"=>"Wahidul Alam",
         "itemName"=>"Black bag","category"=>"Bags","location"=>"Cafeteria Annex 1",
         "dateFound"=>"2026-11-02","description"=>"Black bag with a laptop charger inside.",
         "handedToOfficer"=>true,"status"=>"Available"],
    ];

    private $claimRequests = [
        ["id"=>"C-001","claimantId"=>"U-004","claimantName"=>"Wahidul Alam",
         "foundId"=>"F-001","foundName"=>"Black bag",
         "proof"=>"It has my initials KH on the inner pocket.","contact"=>"01711000004",
         "collectWhere"=>"Lost & Found Office","status"=>"Pending","date"=>"2026-11-03"],
    ];

    private $editLostIndex = -1;
    private $editFoundIndex = -1;

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION["sf_lostItems"]))     $_SESSION["sf_lostItems"]     = $this->lostItems;
        if (!isset($_SESSION["sf_foundItems"]))    $_SESSION["sf_foundItems"]    = $this->foundItems;
        if (!isset($_SESSION["sf_claimRequests"])) $_SESSION["sf_claimRequests"] = $this->claimRequests;
        if (!isset($_SESSION["sf_editLost"]))      $_SESSION["sf_editLost"]      = -1;
    }

    private function isMine($record) { return ($record["reporterId"] ?? $record["finderId"] ?? "") === $this->currentUserId; }

    private function findFoundItem($id)
    {
        foreach ($_SESSION["sf_foundItems"] as $item)
            if ($item["id"] === $id) return $item;
        return null;
    }

    private function whyNotClaimable($foundId)
    {
        $item = $this->findFoundItem($foundId);
        if ($item === null) return "Item not found";
        if ($item["status"] === "Claimed") return "Already claimed";
        if ($item["status"] === "Claim Pending") return "Another claim is being checked";
        foreach ($_SESSION["sf_claimRequests"] as $claim) {
            if ($claim["foundId"] === $foundId && $claim["claimantId"] === $this->currentUserId)
                return "You already claimed this item";
        }
        return "";
    }

    // ---------- LOST ----------
    public function renderLost()
    {
        $keyword      = $_POST["lostSearch"] ?? ($_GET["lostSearch"] ?? "");
        $statusFilter = $_POST["lostStatusFilter"] ?? ($_GET["lostStatusFilter"] ?? "All");

        $rows = ""; $shown = 0; $mine = 0;
        foreach ($_SESSION["sf_lostItems"] as $i => $item) {
            if ($this->isMine($item)) $mine++;

            $matchKw = CommonController::containsText($item["itemName"], $keyword)
                    || CommonController::containsText($item["location"], $keyword)
                    || CommonController::containsText($item["id"], $keyword);
            $matchStatus = ($statusFilter === "All" || $item["status"] === $statusFilter);

            if ($this->isMine($item) && $matchKw && $matchStatus) {
                $color = "orange";
                if ($item["status"] === "Matched") $color = "blue";
                elseif ($item["status"] === "Claimed") $color = "green";

                $actions = "&mdash;";
                if ($item["status"] === "Open") {
                    $actions = "<button type='button' class='btn btn-small' onclick='editLost($i)'>Edit</button>"
                             . "<button type='button' class='btn btn-small btn-danger' onclick='deleteLost($i)'>Delete</button>";
                }
                $rows .= "<tr><td>{$item['id']}</td>"
                      . "<td><strong>" . htmlspecialchars($item["itemName"]) . "</strong><br>"
                      . "<span class='hint'>" . htmlspecialchars($item["description"]) . "</span></td>"
                      . "<td>{$item['category']}</td><td>{$item['location']}</td>"
                      . "<td>{$item['dateLost']}</td>"
                      . "<td><span class='badge $color'>{$item['status']}</span></td>"
                      . "<td>$actions</td></tr>";
                $shown++;
            }
        }
        if ($shown === 0)
            $rows = "<tr><td colspan='7' class='empty-row'>No lost reports match your search.</td></tr>";

        return ["rows"=>$rows, "count"=>"Showing $shown of your $mine reports"];
    }

    public function saveLost()
    {
        $errors = [];
        $itemName   = trim($_POST["lostItemName"] ?? "");
        $category   = $_POST["lostCategory"] ?? "";
        $location   = trim($_POST["lostLocation"] ?? "");
        $dateLost   = $_POST["lostDate"] ?? "";
        $description= trim($_POST["lostDescription"] ?? "");

        if (strlen($itemName) < 2) $errors["lostItemName"] = "Item name must be at least 2 characters.";
        if ($category === "")      $errors["lostCategory"] = "Please choose a category.";
        if (strlen($location) < 3) $errors["lostLocation"] = "Please write where you lost it.";
        if ($dateLost === "")      $errors["lostDate"]     = "Please choose the date.";
        elseif (CommonController::daysBetween(CommonController::todayString(), $dateLost) > 0)
            $errors["lostDate"] = "The date cannot be in the future.";
        if (strlen($description) < 10)
            $errors["lostDescription"] = "Please write at least 10 characters.";
        elseif (strlen($description) > 200)
            $errors["lostDescription"] = "Please keep it under 200 characters.";

        if (!empty($errors)) { $_SESSION["lostErrors"] = $errors; return false; }

        $edit = $_SESSION["sf_editLost"];
        if ($edit === -1) {
            $newReport = [
                "id" => CommonController::nextId("L", $_SESSION["sf_lostItems"]),
                "reporterId" => $this->currentUserId, "reporterName" => $this->currentUserName,
                "itemName" => $itemName, "category" => $category, "location" => $location,
                "dateLost" => $dateLost, "description" => $description, "status" => "Open",
            ];
            $_SESSION["sf_lostItems"][] = $newReport;
            $_SESSION["lostMessage"] = ["text"=>"Lost report <strong>{$newReport['id']}</strong> for <strong>$itemName</strong> was submitted.","type"=>"success"];
        } else {
            $_SESSION["sf_lostItems"][$edit] = array_merge($_SESSION["sf_lostItems"][$edit], [
                "itemName"=>$itemName,"category"=>$category,"location"=>$location,
                "dateLost"=>$dateLost,"description"=>$description,
            ]);
            $_SESSION["lostMessage"] = ["text"=>"Lost report <strong>" . $_SESSION["sf_lostItems"][$edit]["id"] . "</strong> was updated.","type"=>"success"];
            $_SESSION["sf_editLost"] = -1;
        }
        return true;
    }

    public function editLost($index) { $_SESSION["sf_editLost"] = $index; }

    public function deleteLost($index)
    {
        $item = $_SESSION["sf_lostItems"][$index];
        $_SESSION["sf_lostItems"] = CommonController::removeAt($_SESSION["sf_lostItems"], $index);
        $_SESSION["lostMessage"] = ["text"=>"Lost report <strong>{$item['id']}</strong> was deleted.","type"=>"info"];
        $_SESSION["sf_editLost"] = -1;
    }

    // ---------- FOUND ----------
    public function renderFound()
    {
        $keyword  = $_POST["foundSearch"] ?? ($_GET["foundSearch"] ?? "");
        $category = $_POST["foundCategoryFilter"] ?? ($_GET["foundCategoryFilter"] ?? "All");

        $rows = ""; $shown = 0;
        foreach ($_SESSION["sf_foundItems"] as $i => $item) {
            $matchKw = CommonController::containsText($item["itemName"], $keyword)
                    || CommonController::containsText($item["location"], $keyword)
                    || CommonController::containsText($item["id"], $keyword);
            $matchCat = ($category === "All" || $item["category"] === $category);
            if ($matchKw && $matchCat) {
                $color = "green";
                if ($item["status"] === "Claim Pending") $color = "orange";
                elseif ($item["status"] === "Claimed")   $color = "grey";

                $action = "&mdash;";
                if (($item["finderId"] ?? "") === $this->currentUserId) {
                    $action = "<button type='button' class='btn btn-small btn-danger' onclick='deleteFound($i)'>Delete</button>";
                }

                $rows .= "<tr><td>{$item['id']}</td>"
                      . "<td><strong>" . htmlspecialchars($item["itemName"]) . "</strong><br>"
                      . "<span class='hint'>" . htmlspecialchars($item["description"]) . "</span></td>"
                      . "<td>{$item['category']}</td><td>{$item['location']}</td>"
                      . "<td>{$item['dateFound']}</td>"
                      . "<td><span class='badge $color'>{$item['status']}</span></td>"
                      . "<td>$action</td></tr>";
                $shown++;
            }
        }
        if ($shown === 0)
            $rows = "<tr><td colspan='7' class='empty-row'>No found items match your search.</td></tr>";

        return ["rows"=>$rows, "count"=>"Showing $shown of " . count($_SESSION["sf_foundItems"]) . " found items"];
    }

    public function saveFound()
    {
        $errors = [];
        $itemName    = trim($_POST["foundItemName"] ?? "");
        $category    = $_POST["foundCategory"] ?? "";
        $location    = trim($_POST["foundLocation"] ?? "");
        $dateFound   = $_POST["foundDate"] ?? "";
        $description = trim($_POST["foundDescription"] ?? "");
        $handed      = $_POST["handedToOfficer"] ?? "";

        if (strlen($itemName) < 2)  $errors["foundItemName"] = "Item name must be at least 2 characters.";
        if ($category === "")       $errors["foundCategory"] = "Please choose a category.";
        if (strlen($location) < 3)  $errors["foundLocation"] = "Please write where you found it.";
        if ($dateFound === "")      $errors["foundDate"]     = "Please choose the date.";
        elseif (CommonController::daysBetween(CommonController::todayString(), $dateFound) > 0)
            $errors["foundDate"] = "The date cannot be in the future.";
        if (strlen($description) < 10)
            $errors["foundDescription"] = "Please write at least 10 characters.";
        elseif (strlen($description) > 200)
            $errors["foundDescription"] = "Please keep it under 200 characters.";

        if (!empty($errors)) { $_SESSION["foundErrors"] = $errors; return false; }

        $newItem = [
            "id" => CommonController::nextId("F", $_SESSION["sf_foundItems"]),
            "finderId" => $this->currentUserId, "finderName" => $this->currentUserName,
            "itemName" => $itemName, "category" => $category, "location" => $location,
            "dateFound" => $dateFound, "description" => $description,
            "handedToOfficer" => ($handed === "Yes"), "status" => "Available",
        ];
        $_SESSION["sf_foundItems"][] = $newItem;
        $_SESSION["foundMessage"] = ["text"=>"Found item <strong>{$newItem['id']}</strong> for <strong>$itemName</strong> was posted.","type"=>"success"];
        return true;
    }

    public function deleteFound($index)
    {
        $item = $_SESSION["sf_foundItems"][$index];
        if ($item["status"] !== "Available") {
            $_SESSION["foundMessage"] = [
                "text"=>"<strong>" . htmlspecialchars($item["itemName"]) . "</strong> cannot be deleted: a claim is in progress.",
                "type"=>"error"
            ];
            return false;
        }
        $_SESSION["sf_foundItems"] = CommonController::removeAt($_SESSION["sf_foundItems"], $index);
        $_SESSION["foundMessage"] = ["text"=>"Found item <strong>{$item['id']}</strong> was deleted.","type"=>"info"];
        return true;
    }

    // ---------- CLAIMS ----------
    public function renderClaimItems()
    {
        $keyword  = $_POST["claimSearch"] ?? ($_GET["claimSearch"] ?? "");
        $category = $_POST["claimCategoryFilter"] ?? ($_GET["claimCategoryFilter"] ?? "All");

        $rows = ""; $shown = 0;
        foreach ($_SESSION["sf_foundItems"] as $item) {
            $matchKw = CommonController::containsText($item["itemName"], $keyword)
                    || CommonController::containsText($item["category"], $keyword)
                    || CommonController::containsText($item["location"], $keyword);
            $matchCat = ($category === "All" || $item["category"] === $category);
            if ($matchKw && $matchCat) {
                $reason = $this->whyNotClaimable($item["id"]);
                if ($reason === "") {
                    $action = "<button type='button' class='btn btn-small btn-success' onclick=\"selectClaimItem('"
                            . $item["id"] . "')\">Claim</button>";
                } else {
                    $action = "<span class='badge red'>$reason</span>";
                }
                $rows .= "<tr><td>{$item['id']}</td>"
                      . "<td><strong>" . htmlspecialchars($item["itemName"]) . "</strong></td>"
                      . "<td>{$item['category']}</td><td>{$item['location']}</td>"
                      . "<td>{$item['dateFound']}</td><td>$action</td></tr>";
                $shown++;
            }
        }
        if ($shown === 0)
            $rows = "<tr><td colspan='6' class='empty-row'>No found items match your search.</td></tr>";

        // Drop-down options (claimable items only)
        $options = "<option value=''>-- Select Found Item --</option>";
        foreach ($_SESSION["sf_foundItems"] as $item) {
            if ($this->whyNotClaimable($item["id"]) === "") {
                $options .= "<option value='{$item['id']}'>{$item['id']} - "
                          . htmlspecialchars($item["itemName"]) . " ({$item['location']})</option>";
            }
        }
        return ["rows"=>$rows, "options"=>$options,
                "count"=>"Showing $shown of " . count($_SESSION["sf_foundItems"]) . " found items"];
    }

    public function saveClaim()
    {
        $errors = [];
        $foundId      = $_POST["claimItem"] ?? "";
        $proof        = trim($_POST["claimProof"] ?? "");
        $contact      = trim($_POST["claimContact"] ?? "");
        $collectWhere = $_POST["collectWhere"] ?? "";

        if ($foundId === "") {
            $errors["claimItem"] = "Please choose a found item.";
        } else {
            $reason = $this->whyNotClaimable($foundId);
            if ($reason !== "") $errors["claimItem"] = $reason;
        }
        if (strlen($proof) < 15)
            $errors["claimProof"] = "Please describe proof of ownership (at least 15 characters).";
        elseif (strlen($proof) > 300)
            $errors["claimProof"] = "Please keep it under 300 characters.";
        if (!CommonController::isDigitsOnly($contact) || strlen($contact) !== 11 || substr($contact, 0, 2) !== "01")
            $errors["claimContact"] = "Contact must be 11 digits and start with 01.";
        if ($collectWhere === "")
            $errors["collectWhere"] = "Please choose how you will collect it.";

        if (!empty($errors)) { $_SESSION["claimErrors"] = $errors; return false; }

        $item = $this->findFoundItem($foundId);
        $newClaim = [
            "id" => CommonController::nextId("C", $_SESSION["sf_claimRequests"]),
            "claimantId" => $this->currentUserId, "claimantName" => $this->currentUserName,
            "foundId" => $item["id"], "foundName" => $item["itemName"],
            "proof" => $proof, "contact" => $contact, "collectWhere" => $collectWhere,
            "status" => "Pending", "date" => CommonController::todayString(),
        ];
        $_SESSION["sf_claimRequests"][] = $newClaim;

        // Update item status
        foreach ($_SESSION["sf_foundItems"] as $i => $fi) {
            if ($fi["id"] === $item["id"]) $_SESSION["sf_foundItems"][$i]["status"] = "Claim Pending";
        }

        $_SESSION["claimMessage"] = ["text"=>"Claim <strong>{$newClaim['id']}</strong> for <strong>{$item['itemName']}</strong> was sent for verification.","type"=>"success"];
        return true;
    }

    public function renderMyClaims()
    {
        $rows = ""; $shown = 0;
        foreach ($_SESSION["sf_claimRequests"] as $claim) {
            if ($claim["claimantId"] === $this->currentUserId) {
                $color = "orange";
                if ($claim["status"] === "Approved") $color = "green";
                elseif ($claim["status"] === "Rejected") $color = "red";

                $rows .= "<tr><td>{$claim['id']}</td><td>{$claim['foundName']}</td>"
                      . "<td>{$claim['date']}</td>"
                      . "<td><span class='badge $color'>{$claim['status']}</span></td></tr>";
                $shown++;
            }
        }
        if ($shown === 0)
            $rows = "<tr><td colspan='4' class='empty-row'>You have no claim requests.</td></tr>";
        return ["rows"=>$rows, "count"=>"$shown claim request(s)"];
    }

    // ---------- MATCHES ----------
    private function findMatchesFor($lostItem)
    {
        $matches = [];
        foreach ($_SESSION["sf_foundItems"] as $found) {
            if ($found["status"] !== "Available") continue;
            $sameCategory = ($found["category"] === $lostItem["category"]);
            $lostWords = explode(" ", strtolower($lostItem["itemName"]));
            $foundText = strtolower($found["itemName"] . " " . $found["description"]);
            $sameWord = false;
            foreach ($lostWords as $word) {
                if (strlen($word) >= 3 && strpos($foundText, $word) !== false) $sameWord = true;
            }
            if ($sameCategory && $sameWord) $matches[] = $found;
        }
        return $matches;
    }

    public function renderMatches()
    {
        $html = ""; $total = 0;
        foreach ($_SESSION["sf_lostItems"] as $item) {
            if (!$this->isMine($item) || $item["status"] !== "Open") continue;
            $matches = $this->findMatchesFor($item);
            if (count($matches) > 0) {
                $total += count($matches);
                $html .= "<p><strong>" . htmlspecialchars($item["itemName"]) . "</strong> (report {$item['id']}) may match:</p>";
                foreach ($matches as $m) {
                    $html .= "<p>&mdash; <span class='badge blue'>{$m['id']}</span> "
                           . htmlspecialchars($m["itemName"]) . " found at {$m['location']} on {$m['dateFound']}</p>";
                }
            }
        }
        return ($total === 0)
            ? "No possible matches found yet. We will keep looking."
            : $html;
    }
}

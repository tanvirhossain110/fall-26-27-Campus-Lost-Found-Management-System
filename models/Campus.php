<?php
require_once __DIR__ . "/../helpers/validation.php";

class Campus
{
    private mysqli $conn;
    public function __construct(mysqli $conn) { $this->conn = $conn; }

    private function query(string $sql, string $types = "", array $values = [])
    {
        $stmt = mysqli_prepare($this->conn, $sql);
        if ($types !== "") {
            $bind = [$stmt, $types];
            foreach ($values as $key => $value) {
                $bind[] = &$values[$key];
            }
            call_user_func_array("mysqli_stmt_bind_param", $bind);
        }
        mysqli_stmt_execute($stmt);
        return mysqli_stmt_get_result($stmt);
    }
    public function rows(string $sql, string $types = "", array $values = []): array
    {
        return mysqli_fetch_all($this->query($sql, $types, $values), MYSQLI_ASSOC);
    }
    public function execute(string $sql, string $types = "", array $values = []): int
    {
        $this->query($sql, $types, $values);
        return mysqli_insert_id($this->conn);
    }
    public function options(string $type): array
    {
        $sql = match ($type) {
            "category" => "SELECT name AS value, name AS label FROM categories ORDER BY name",
            "location" => "SELECT name AS value, name AS label FROM locations ORDER BY name",
            "found_item" => "SELECT f.id AS value, CONCAT('FND-',LPAD(f.id,6,'0'),' - ',f.item) AS label FROM found_items f WHERE f.status <> 'Collected' ORDER BY f.id DESC",
            "claim" => "SELECT id AS value, CONCAT('CLM-',LPAD(id,6,'0'),' - ',status) AS label FROM claims ORDER BY id DESC",
            "approved_claim" => "SELECT id AS value, CONCAT('CLM-',LPAD(id,6,'0'),' - ',status) AS label FROM claims WHERE status='Approved' ORDER BY id DESC",
            "role" => "SELECT 'Student' AS value,'Student' AS label UNION SELECT 'Faculty','Faculty' UNION SELECT 'Officer','Officer' UNION SELECT 'Verifier','Verifier' UNION SELECT 'Admin','Admin'",
            default => "SELECT '' AS value, '' AS label WHERE 1=0"
        };
        return $this->rows($sql);
    }
    public function save(array $module, array $in, int $uid, string $role): string
    {
        $table = $module["table"];
        $id = (int)($in["id"] ?? 0);
        $fields = $module["fields"];
        if ($table === "users" && $id === $uid && isset($in["role"]) && trim((string)$in["role"]) !== $role) {
            return "You cannot change your own administrator role while signed in.";
        }
        if (isset($in["delete"])) {
            if ($table === "users" && $id === $uid) { return "You cannot delete your own account while logged in."; }
            try {
                if (($role === "Student" || $role === "Faculty") && in_array($table, ["lost_items", "found_items"], true)) {
                    $this->execute("DELETE FROM $table WHERE id=? AND user_id=?", "ii", [$id, $uid]);
                } else {
                    $this->execute("DELETE FROM $table WHERE id=?", "i", [$id]);
                }
            } catch (mysqli_sql_exception $e) { return "This record cannot be deleted because another record is using it."; }
            return "";
        }
        $names = [];
        $values = [];
        $types = "";
        foreach ($fields as $name => $type) {
            $value = trim($in[$name] ?? "");
            // Store officer-issued collection codes in one consistent format.
            if ($table === "appointments" && $name === "claim_pass_code") {
                $value = strtoupper(preg_replace('/\\s+/', '', $value));
                if (!validationPassCode($value)) {
                    return "Claim Pass Code must contain 5-30 letters, numbers or hyphens.";
                }
            }
            if ($value === "" && !($type === "password" && $id > 0)) { return "All required fields must be completed."; }
            if ($type === "email" && !validationEmail($value)) { return "Enter a valid email address."; }
            if ($name === "phone" && !validationBangladeshPhone($value)) { return "Enter a valid 11-digit Bangladesh mobile number."; }
            if ($type === "role" && !validationChoice($value, ["Student","Faculty","Officer","Verifier","Admin"])) { return "Select a valid role."; }
            if ($type === "date" && !validationDate($value)) { return "Enter a valid date."; }
            if ($type === "time" && !validationTime($value)) { return "Enter a valid time."; }
            if ($type === "text" && !validationTextLength($value, 1, 150)) { return "Text fields must contain 1-150 characters."; }
            if ($type === "textarea" && !validationTextLength($value, 1, 2000)) { return "Description must contain 1-2000 characters."; }
            if ($type === "found_item" || $name === "found_id") {
                $selected = filter_var($value, FILTER_VALIDATE_INT);
                if (!$selected || $selected < 1 || !$this->rows("SELECT id FROM found_items WHERE id=? AND status <> 'Collected'", "i", [$selected])) { return "Select a valid found item."; }
            }
            if ($type === "claim" || $type === "approved_claim") {
                $selected = filter_var($value, FILTER_VALIDATE_INT);
                $statusSql = $type === "approved_claim" ? " AND status='Approved'" : "";
                if (!$selected || $selected < 1 || !$this->rows("SELECT id FROM claims WHERE id=?" . $statusSql, "i", [$selected])) { return "Select a valid claim."; }
            }
            if ($type === "category" && !$this->rows("SELECT name FROM categories WHERE name=?", "s", [$value])) { return "Select a valid category."; }
            if ($type === "location" && !$this->rows("SELECT name FROM locations WHERE name=?", "s", [$value])) { return "Select a valid campus location."; }
            if ($type === "password") {
                if ($value === "" && $id > 0) { continue; }
                if (strlen($value) < 6) { return "Password must contain at least 6 characters."; }
                $value = password_hash($value, PASSWORD_DEFAULT);
            }
            $names[] = $name; $values[] = $value; $types .= "s";
        }
        if ($table === "users" && isset($in["email"])) {
            $email = trim((string)$in["email"]);
            $duplicateEmail = $this->rows("SELECT id FROM users WHERE email=? AND id<>? LIMIT 1", "si", [$email, $id]);
            if ($duplicateEmail) { return "This email address is already used by another account."; }
        }
        if ($table === "appointments") {
            $foundId = (int)($in["found_id"] ?? 0);
            $availableItem = $this->rows(
                "SELECT id FROM found_items WHERE id=? AND status <> 'Collected' LIMIT 1",
                "i",
                [$foundId]
            );
            if ($foundId < 1 || !$availableItem) {
                return "Select a valid Found Item Unique ID that has not been collected.";
            }
            $duplicate = $this->rows(
                "SELECT id FROM appointments WHERE claim_pass_code=? AND id<>? LIMIT 1",
                "si",
                [$values[array_search("claim_pass_code", $names, true)] ?? ($in["claim_pass_code"] ?? ""), $id]
            );
            if ($duplicate) {
                return "This Claim Pass Code is already in use. Enter a different unique code.";
            }
        }
        try {
            if ($id > 0) {
                $sets = [];
                foreach ($names as $name) { $sets[] = "$name=?"; }
                $values[] = $id; $types .= "i";
                if (($role === "Student" || $role === "Faculty") && in_array($table, ["lost_items", "found_items"], true)) {
                    $values[] = $uid; $types .= "i";
                    $this->execute("UPDATE $table SET " . implode(",", $sets) . " WHERE id=? AND user_id=?", $types, $values);
                } else {
                    $this->execute("UPDATE $table SET " . implode(",", $sets) . " WHERE id=?", $types, $values);
                }
            } else {
                if ($table === "lost_items" || $table === "found_items") { $names[] = "user_id"; $values[] = $uid; $types .= "i"; } elseif ($table !== "users") { $names[] = "created_by"; $values[] = $uid; $types .= "i"; }
                $marks = array_fill(0, count($names), "?");
                $this->execute("INSERT INTO $table (" . implode(",", $names) . ") VALUES (" . implode(",", $marks) . ")", $types, $values);
            }
        } catch (mysqli_sql_exception $e) { return "Could not save. Check duplicate or invalid values."; }
        return "";
    }
    public function submitClaim(int $userId, array $in): string
    {
        $foundId = filter_var($in["found_id"] ?? null, FILTER_VALIDATE_INT);
        $proof = trim((string)($in["proof"] ?? ""));
        if (!$foundId || $foundId < 1 || !validationTextLength($proof, 5, 2000)) {
            return "Select an item and enter ownership proof (at least 5 characters).";
        }
        $available = $this->rows("SELECT id FROM found_items WHERE id=? AND status='In Storage'", "i", [$foundId]);
        if (!$available) {
            return "The selected found item is no longer available.";
        }
        $this->execute("INSERT INTO claims (user_id,found_id,proof,status) VALUES (?,?,?,'Pending')", "iis", [$userId, $foundId, $proof]);
        return "";
    }

    public function allocateStorage(int $userId, array $in): string
    {
        $foundId = filter_var($in["found_id"] ?? null, FILTER_VALIDATE_INT);
        $location = trim((string)($in["storage_location"] ?? ""));
        $shelf = trim((string)($in["shelf"] ?? ""));
        if (!$foundId || $foundId < 1 || !validationTextLength($location, 1, 150) || !validationTextLength($shelf, 1, 100)) {
            return "Complete all storage allocation fields with valid values.";
        }
        $item = $this->rows("SELECT id FROM found_items WHERE id=? AND status <> 'Collected'", "i", [$foundId]);
        if (!$item) { return "Select a valid found item that has not been collected."; }
        $this->execute("INSERT INTO storage_allocations (found_id,storage_location,shelf,allocated_by) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE storage_location=VALUES(storage_location),shelf=VALUES(shelf),allocated_by=VALUES(allocated_by)", "issi", [$foundId, $location, $shelf, $userId]);
        return "";
    }

    public function saveVerificationChecklist(int $userId, array $in): string
    {
        $claimId = filter_var($in["claim_id"] ?? null, FILTER_VALIDATE_INT);
        $brand = trim((string)($in["brand"] ?? ""));
        $colour = trim((string)($in["colour"] ?? ""));
        $serial = trim((string)($in["serial_number"] ?? ""));
        $marks = trim((string)($in["special_marks"] ?? ""));
        if (!$claimId || $claimId < 1 || !validationTextLength($brand,1,120) || !validationTextLength($colour,1,80) || !validationTextLength($serial,1,120) || !validationTextLength($marks,1,1000)) {
            return "Complete every ownership verification field with valid values.";
        }
        $claim = $this->rows("SELECT id FROM claims WHERE id=? AND status='Pending'", "i", [$claimId]);
        if (!$claim) { return "Select a valid pending claim."; }
        $this->execute("INSERT INTO verification_checks (claim_id,brand,colour,serial_number,special_marks,verified_by) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE brand=VALUES(brand),colour=VALUES(colour),serial_number=VALUES(serial_number),special_marks=VALUES(special_marks),verified_by=VALUES(verified_by)", "issssi", [$claimId, $brand, $colour, $serial, $marks, $userId]);
        return "";
    }

    public function decideClaim(int $userId, array $in): string
    {
        $claimId = filter_var($in["claim_id"] ?? null, FILTER_VALIDATE_INT);
        $decision = trim((string)($in["decision"] ?? ""));
        $reason = trim((string)($in["reason"] ?? ""));
        if (!$claimId || $claimId < 1 || !validationChoice($decision, ["Approved", "Rejected"]) || !validationTextLength($reason, 3, 2000)) {
            return "Select a claim, choose a decision and enter a valid reason.";
        }
        $pending = $this->rows("SELECT id FROM claims WHERE id=? AND status='Pending'", "i", [$claimId]);
        if (!$pending) { return "Select a valid pending claim."; }
        if ($decision === "Approved") {
            $checked = $this->rows("SELECT id FROM verification_checks WHERE claim_id=?", "i", [$claimId]);
            if (!$checked) { return "Complete the Ownership Verification checklist before approving this claim."; }
        }
        $this->execute("UPDATE claims SET status=?,decision_reason=?,verified_by=?,decided_at=NOW() WHERE id=? AND status='Pending'", "ssii", [$decision, $reason, $userId, $claimId]);
        $this->execute("INSERT INTO decisions (claim_id,decision,reason,created_by) VALUES (?,?,?,?)", "issi", [$claimId, $decision, $reason, $userId]);
        return "";
    }

    public function updateManagedUser(int $currentUserId, array $in): string
    {
        $targetId = filter_var($in["user_id"] ?? null, FILTER_VALIDATE_INT);
        $name = trim((string)($in["full_name"] ?? ""));
        $email = trim((string)($in["email"] ?? ""));
        $role = trim((string)($in["role"] ?? ""));
        if (!$targetId || $targetId < 1 || !validationTextLength($name, 2, 150) || !validationEmail($email) || !validationChoice($role, ["Student","Faculty","Officer","Verifier","Admin"])) {
            return "Enter a valid name, email address and role.";
        }
        if ($targetId === $currentUserId) { return "You cannot change your own administrator role here."; }
        $duplicate = $this->rows("SELECT id FROM users WHERE email=? AND id<>?", "si", [$email, $targetId]);
        if ($duplicate) { return "This email address is already used by another account."; }
        $exists = $this->rows("SELECT id FROM users WHERE id=?", "i", [$targetId]);
        if (!$exists) { return "The selected user does not exist."; }
        $this->execute("UPDATE users SET full_name=?,email=?,role=? WHERE id=?", "sssi", [$name, $email, $role, $targetId]);
        return "";
    }

    public function deleteManagedUser(int $currentUserId, array $in): string
    {
        $targetId = filter_var($in["user_id"] ?? null, FILTER_VALIDATE_INT);
        if (!$targetId || $targetId < 1 || $targetId === $currentUserId) { return "You cannot delete your own administrator account."; }
        try {
            $this->execute("DELETE FROM users WHERE id=?", "i", [$targetId]);
        } catch (mysqli_sql_exception $e) {
            return "This user cannot be deleted because their account has related records.";
        }
        return "";
    }

    public function completeHandover(string $passCode, string $receiver, int $officerId): string
    {
        // Normalize the visitor-entered value in the same way as the officer-issued value.
        $passCode = strtoupper(trim(preg_replace('/\s+/', '', $passCode)));
        if (!validationPassCode($passCode) || !validationTextLength($receiver, 2, 150)) {
            return "Enter a valid Claim Pass Code and receiver name.";
        }

        mysqli_begin_transaction($this->conn);
        try {
            // First locate the exact appointment. The pass code is the connection key.
            $appointments = $this->rows(
                "SELECT a.id AS appointment_id, a.found_id, a.claim_pass_code, f.item
                 FROM appointments a
                 INNER JOIN found_items f ON f.id = a.found_id
                 WHERE UPPER(REPLACE(TRIM(a.claim_pass_code), ' ', '')) = ?
                   AND f.status <> 'Collected'
                 ORDER BY a.id DESC
                 LIMIT 2 FOR UPDATE",
                "s",
                [$passCode]
            );
            if (count($appointments) === 0) {
                mysqli_rollback($this->conn);
                return "This Claim Pass Code was not found in Collection Appointments. Check the code and try again.";
            }
            if (count($appointments) > 1) {
                mysqli_rollback($this->conn);
                return "More than one appointment uses this pass code. Ask the officer to issue a unique code.";
            }

            $appointmentId = (int)$appointments[0]["appointment_id"];
            $foundId = (int)$appointments[0]["found_id"];
            $claims = $this->rows(
                "SELECT id FROM claims WHERE found_id = ? AND status = 'Approved' ORDER BY id DESC LIMIT 2 FOR UPDATE",
                "i",
                [$foundId]
            );
            if (count($claims) === 0) {
                mysqli_rollback($this->conn);
                return "The pass code matches, but this item does not have an approved claim yet.";
            }
            if (count($claims) > 1) {
                mysqli_rollback($this->conn);
                return "This item has multiple approved claims. The verifier must resolve them before handover.";
            }

            $claimId = (int)$claims[0]["id"];
            $this->execute(
                "INSERT INTO handovers (claim_id, appointment_id, receiver, handover_date, officer_id) VALUES (?,?,?,CURDATE(),?)",
                "iisi",
                [$claimId, $appointmentId, $receiver, $officerId]
            );
            $this->execute("UPDATE claims SET status='Collected' WHERE id=? AND status='Approved'", "i", [$claimId]);
            $this->execute("UPDATE found_items SET status='Collected' WHERE id=? AND status <> 'Collected'", "i", [$foundId]);
            mysqli_commit($this->conn);
            return "";
        } catch (mysqli_sql_exception $e) {
            mysqli_rollback($this->conn);
            return "Verification failed. This pass code may already have been used, or the handover could not be completed.";
        }
    }

    public function moduleRows(string $page, array $module, int $uid): array
    {
        if ($page === "manage-found-items") {
            return $this->rows("SELECT id,CONCAT('FND-',LPAD(id,6,'0')) AS unique_id,item,category,location,event_date,details,status,created_at FROM found_items ORDER BY id DESC");
        }
        if ($page === "collection-appointments") {
            return $this->rows("SELECT a.id,a.found_id,CONCAT('FND-',LPAD(f.id,6,'0')) AS found_item_unique_id,a.appointment_name,a.claim_pass_code,a.visit_date,a.visit_time,a.created_at FROM appointments a JOIN found_items f ON f.id=a.found_id WHERE a.created_by=? ORDER BY a.id DESC", "i", [$uid]);
        }
        if ($page === "lost-items" || $page === "found-posts") {
            $table = $module["table"];
            return $this->rows("SELECT * FROM " . $table . " WHERE user_id=? ORDER BY id DESC", "i", [$uid]);
        }
        return $this->rows("SELECT * FROM " . $module["table"] . " ORDER BY id DESC");
    }

    public function myClaims(int $uid): array
    {
        return $this->rows("SELECT c.id,f.item,f.category,c.proof,c.status,c.decision_reason FROM claims c JOIN found_items f ON f.id=c.found_id WHERE c.user_id=? ORDER BY c.id DESC", "i", [$uid]);
    }
    public function availableClaimItems(): array
    {
        return $this->rows("SELECT id,item,category,location,event_date FROM found_items WHERE status='In Storage' ORDER BY id DESC");
    }
    public function matchingItems(int $uid): array
    {
        return $this->rows("SELECT l.id AS lost_id,l.item AS lost_item,f.id AS found_id,f.item AS found_item,f.category,f.location,f.event_date,CASE WHEN l.location=f.location THEN 'Location + Category' ELSE 'Category' END AS match_reason FROM lost_items l JOIN found_items f ON l.category=f.category WHERE l.user_id=? AND f.status='In Storage' ORDER BY l.id DESC", "i", [$uid]);
    }
    public function digitalPasses(int $uid): array
    {
        return $this->rows("SELECT c.id,CONCAT('CLM-',LPAD(c.id,6,'0')) AS claim_code,f.item,f.id AS found_item_id,c.status,c.decision_reason FROM claims c JOIN found_items f ON f.id=c.found_id WHERE c.user_id=? AND c.status IN ('Approved','Collected') ORDER BY c.id DESC", "i", [$uid]);
    }
    public function foundReport(array $filters): array
    {
        $from = trim((string)($filters["from"] ?? ""));
        $to = trim((string)($filters["to"] ?? ""));
        $category = trim((string)($filters["category"] ?? ""));
        $status = trim((string)($filters["status"] ?? ""));
        if (($from !== "" && !validationDate($from)) || ($to !== "" && !validationDate($to)) || ($from !== "" && $to !== "" && $from > $to)) { return []; }
        if ($category !== "" && !$this->rows("SELECT name FROM categories WHERE name=?", "s", [$category])) { return []; }
        if ($status !== "" && !validationChoice($status, ["In Storage", "Collected"])) { return []; }
        return $this->rows("SELECT id,item,category,location,event_date,status FROM found_items WHERE event_date >= COALESCE(NULLIF(?,''),'1000-01-01') AND event_date <= COALESCE(NULLIF(?,''),'9999-12-31') AND category LIKE ? AND status LIKE ? ORDER BY event_date DESC", "ssss", [$from,$to,$category === "" ? "%" : $category,$status === "" ? "%" : $status]);
    }
    public function storageRows(): array
    {
        return $this->rows("SELECT s.id,s.found_id,f.item,s.storage_location,s.shelf,s.allocated_at FROM storage_allocations s JOIN found_items f ON f.id=s.found_id ORDER BY s.id DESC");
    }
    public function handoverHistory(): array
    {
        return $this->rows("SELECT h.id,CONCAT('FND-',LPAD(f.id,6,'0')) AS found_item_unique_id,a.claim_pass_code,f.item,h.receiver,h.handover_date,u.email AS officer FROM handovers h JOIN claims c ON c.id=h.claim_id JOIN found_items f ON f.id=c.found_id JOIN appointments a ON a.id=h.appointment_id JOIN users u ON u.id=h.officer_id ORDER BY h.id DESC");
    }
    public function pendingClaimOptions(): array
    {
        return $this->rows("SELECT c.id,CONCAT('CLM-',LPAD(c.id,6,'0'),' - ',f.item) AS label FROM claims c JOIN found_items f ON f.id=c.found_id WHERE c.status='Pending' ORDER BY c.id");
    }
    public function verificationChecklistRows(): array
    {
        return $this->rows("SELECT v.id,CONCAT('CLM-',LPAD(v.claim_id,6,'0')) AS claim_code,v.brand,v.colour,v.serial_number,v.special_marks,u.email AS verifier FROM verification_checks v JOIN users u ON u.id=v.verified_by ORDER BY v.id DESC");
    }
    public function foundItemOptionsForComparison(): array
    {
        return $this->rows("SELECT id,CONCAT('F',LPAD(id,5,'0'),' - ',item) AS label FROM found_items ORDER BY id DESC");
    }
    public function claimsForFoundItem(int $foundId): array
    {
        return $this->rows("SELECT c.id AS claim_id,u.full_name,u.email,c.proof,c.status,c.decision_reason FROM claims c JOIN users u ON u.id=c.user_id WHERE c.found_id=? ORDER BY c.id", "i", [$foundId]);
    }
    public function allClaimRows(): array
    {
        return $this->rows("SELECT c.id,CONCAT('CLM-',LPAD(c.id,6,'0')) AS claim_code,f.item,u.email AS claimant,c.status,c.decision_reason FROM claims c JOIN found_items f ON f.id=c.found_id JOIN users u ON u.id=c.user_id ORDER BY c.id DESC");
    }
    public function decisionReportRows(): array
    {
        return $this->rows("SELECT status,COUNT(*) AS total FROM claims GROUP BY status ORDER BY status");
    }
    public function locationAnalysisRows(): array
    {
        return $this->rows("SELECT location,COUNT(*) AS lost_reports FROM lost_items GROUP BY location ORDER BY lost_reports DESC");
    }
    public function categoryStatisticsRows(): array
    {
        return $this->rows("SELECT category,SUM(lost_total) AS lost_items,SUM(found_total) AS found_items FROM (SELECT category,COUNT(*) AS lost_total,0 AS found_total FROM lost_items GROUP BY category UNION ALL SELECT category,0,COUNT(*) FROM found_items GROUP BY category) x GROUP BY category ORDER BY category");
    }
    public function unclaimedReportRows(): array
    {
        return $this->rows("SELECT f.id,f.item,f.category,f.location,f.event_date,DATEDIFF(CURDATE(),f.event_date) AS days_unclaimed FROM found_items f WHERE f.status='In Storage' AND f.id NOT IN (SELECT found_id FROM claims WHERE status IN ('Approved','Collected')) ORDER BY f.event_date");
    }
    public function managedUsers(): array
    {
        return $this->rows("SELECT id,full_name,email,role FROM users ORDER BY id");
    }
    public function adminReportSummary(): array
    {
        return $this->rows("SELECT 'Lost Item Reports' AS label,COUNT(*) AS total FROM lost_items UNION ALL SELECT 'Found Item Posts',COUNT(*) FROM found_items UNION ALL SELECT 'Claim Requests',COUNT(*) FROM claims UNION ALL SELECT 'Unclaimed Items',COUNT(*) FROM found_items WHERE status='In Storage' AND id NOT IN (SELECT found_id FROM claims WHERE status IN ('Approved','Collected'))");
    }
    public function adminReportRows(string $reportType): array
    {
        return match ($reportType) {
            "lost" => $this->rows("SELECT id,item,category,location,event_date,status,created_at FROM lost_items ORDER BY created_at DESC"),
            "found" => $this->rows("SELECT id,item,category,location,event_date,status,created_at FROM found_items ORDER BY created_at DESC"),
            "claims" => $this->rows("SELECT c.id,CONCAT('CLM-',LPAD(c.id,6,'0')) AS claim_code,f.item,u.full_name AS claimant,c.status,c.created_at FROM claims c JOIN found_items f ON f.id=c.found_id JOIN users u ON u.id=c.user_id ORDER BY c.created_at DESC"),
            "unclaimed" => $this->rows("SELECT f.id,f.item,f.category,f.location,f.event_date,f.status FROM found_items f WHERE f.status='In Storage' AND f.id NOT IN (SELECT found_id FROM claims WHERE status IN ('Approved','Collected')) ORDER BY f.event_date"),
            default => []
        };
    }

    public function dashboard(string $role, int $uid): array
    {
        if ($role === "Student" || $role === "Faculty") {
            return $this->rows("SELECT 'My Lost Reports' AS label, COUNT(*) AS total FROM lost_items WHERE user_id=? UNION ALL SELECT 'My Claims',COUNT(*) FROM claims WHERE user_id=? UNION ALL SELECT 'Approved Claims',COUNT(*) FROM claims WHERE user_id=? AND status='Approved'", "iii", [$uid,$uid,$uid]);
        }
        if ($role === "Officer") {
            return $this->rows("SELECT 'Found Items' AS label,COUNT(*) AS total FROM found_items UNION ALL SELECT 'Storage Allocations',COUNT(*) FROM storage_allocations UNION ALL SELECT 'Appointments',COUNT(*) FROM appointments UNION ALL SELECT 'Completed Handovers',COUNT(*) FROM handovers");
        }
        if ($role === "Verifier") {
            return $this->rows("SELECT status AS label,COUNT(*) AS total FROM claims GROUP BY status");
        }
        return $this->rows("SELECT 'Users' AS label,COUNT(*) AS total FROM users UNION ALL SELECT 'Lost Items',COUNT(*) FROM lost_items UNION ALL SELECT 'Found Items',COUNT(*) FROM found_items UNION ALL SELECT 'Claims',COUNT(*) FROM claims");
    }
}

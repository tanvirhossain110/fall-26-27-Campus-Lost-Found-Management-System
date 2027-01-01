<?php
$method = $_SERVER["REQUEST_METHOD"];
$title = $config["title"];
$menuPages = $menu["pages"];
$descriptions = [
    "home" => "A quick overview of your Campus Lost & Found activities.",
    "lost-items" => "Report an item you have lost on campus and keep track of your report.",
    "found-posts" => "Post details of an item you found so its owner can identify and claim it.",
    "claims" => "Search available found items and submit ownership proof for a claim.",
    "matching" => "Review found items that match the category and location of your lost reports.",
    "digital-pass" => "View and print the digital pass issued for your approved claim.",
    "manage-found-items" => "Register and maintain found items received by the Lost & Found office.",
    "collection-appointments" => "Schedule collection visits for approved claims.",
    "storage-allocation" => "Assign a storage room and shelf to each found item.",
    "item-handover" => "Verify a digital claim pass and record the item handover.",
    "handover-history" => "Review completed item handovers and their claim details.",
    "found-report" => "Generate a found-item report using date, category and status filters.",
    "evidence-review" => "Review the ownership evidence submitted with each claim.",
    "ownership-checklist" => "Compare item details with the claimant's ownership information.",
    "multiple-claims" => "Compare claimants when more than one person requests the same item.",
    "claim-decisions" => "Approve or reject a claim and record the reason for the decision.",
    "decision-report" => "Review claim decisions grouped by their current status.",
    "disputed-investigation" => "Record investigation findings for disputed ownership claims.",
    "users" => "Create, update and maintain user accounts for the system.",
    "role-management" => "Assign the correct system role to each registered account.",
    "categories" => "Maintain the categories used when reporting lost and found items.",
    "campus-locations" => "Maintain the campus locations available in item forms.",
    "reports-analytics" => "Open the system reports and review the overall activity summary.",
    "location-analysis" => "Identify campus locations with the highest number of lost-item reports.",
    "category-statistics" => "Compare lost and found item totals across categories.",
    "unclaimed-report" => "Find items that are still in storage and have no approved claim.",
    "activity-log" => "Review recent account and system activities.",
    "profile" => "View and update your account information and password."
];
$description = $descriptions[$page] ?? "Manage your Campus Lost & Found records.";

$renderTable = function (array $items, bool $actions = false) use ($page): void {
    if (!$items) {
        echo '<div class="empty-state"><span class="empty-icon">&#128203;</span><strong>No records found</strong><p>There are no records to display here yet.</p></div>';
        return;
    }
    ?>
    <div class="table-wrap">
        <table id="record-table" class="data-table">
            <thead>
                <tr>
                    <?php foreach (array_keys($items[0]) as $column): ?>
                        <?php if ($column !== "password" && !($page === "collection-appointments" && $column === "found_id")): ?>
                            <th><?= htmlspecialchars(ucwords(str_replace("_", " ", (string)$column))) ?></th>
                        <?php endif; ?>
                    <?php endforeach; ?>
                    <?php if ($actions): ?><th class="actions-heading">Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $row): ?>
                    <tr>
                        <?php foreach ($row as $column => $value): ?>
                            <?php if ($column !== "password" && !($page === "collection-appointments" && $column === "found_id")): ?>
                                <td><?= htmlspecialchars((string)($value ?? "—")) ?></td>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if ($actions): ?>
                            <td class="action-cell">
                                <a class="button-link button-small secondary" href="index.php?page=<?= urlencode($page) ?>&amp;edit=<?= (int)$row["id"] ?>">Edit</a>
                                <form method="post" action="index.php?page=<?= urlencode($page) ?>" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                                    <input type="hidden" name="id" value="<?= (int)$row["id"] ?>">
                                    <button class="button-small danger" type="submit" name="delete" value="1">Delete</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php
};

require __DIR__ . "/header.php";
?>

<nav class="app-nav" aria-label="Main navigation">
    <div class="nav-links">
        <?php foreach ($menuPages as $key => $item): ?>
            <?php if ($key !== "profile"): ?>
                <a href="index.php?page=<?= urlencode($key) ?>" class="<?= $page === $key ? "active" : "" ?>"><?= htmlspecialchars($item["title"]) ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
    <div class="nav-account">
        <a class="nav-profile <?= $page === "profile" ? "active" : "" ?>" href="index.php?page=profile">&#128100; <?= htmlspecialchars($menuPages["profile"]["title"] ?? "My Profile") ?></a>
        <a class="nav-logout" href="index.php?page=logout">Logout</a>
    </div>
</nav>

<section class="page-heading">
    <div>
        <span class="eyebrow"><?= htmlspecialchars($menu["title"]) ?> Portal</span>
        <h1><?= htmlspecialchars($title) ?></h1>
        <p><?= htmlspecialchars($description) ?></p>
    </div>
    <div class="heading-date">Welcome back, <strong><?= htmlspecialchars($_SESSION["display_name"] ?? $_SESSION["user"]) ?></strong></div>
</section>

<?php if ($error !== ""): ?>
    <div class="notice notice-error" role="alert"><strong>Please check:</strong> <?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($success !== ""): ?>
    <div class="notice notice-success" role="status"><?= htmlspecialchars($success) ?></div>
<?php endif; ?>

<?php if ($config["type"] === "dashboard"): ?>
    <section class="stat-grid">
        <?php foreach ($rows as $index => $stat): ?>
            <article class="stat-card">
                <span class="stat-number"><?= htmlspecialchars((string)($stat["total"] ?? 0)) ?></span>
                <span class="stat-label"><?= htmlspecialchars($stat["label"] ?? "Records") ?></span>
            </article>
        <?php endforeach; ?>
    </section>

<?php elseif ($config["type"] === "profile"): ?>
    <div class="profile-layout">
        <section class="panel profile-panel">
            <div class="panel-heading">
                <div><span class="eyebrow">Account details</span><h2>Personal Information</h2></div>
                <span class="role-pill"><?= htmlspecialchars($profile["role"] ?? $_SESSION["role"]) ?></span>
            </div>
            <form method="post" action="index.php?page=profile" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                <input type="hidden" name="action" value="update_profile">
                <label>Account ID<input value="USR-<?= str_pad((string)($profile["id"] ?? 0), 5, "0", STR_PAD_LEFT) ?>" readonly></label>
                <label>Full Name<input type="text" name="full_name" value="<?= htmlspecialchars($profile["full_name"] ?? "") ?>" maxlength="120" required></label>
                <label>Email Address<input type="email" name="email" value="<?= htmlspecialchars($profile["email"] ?? "") ?>" required></label>
                <label>Mobile Number<input type="tel" name="phone" value="<?= htmlspecialchars($profile["phone"] ?? "") ?>" placeholder="01XXXXXXXXX" pattern="01[0-9]{9}" maxlength="11" required></label>
                <label>Account Role<input value="<?= htmlspecialchars($profile["role"] ?? $_SESSION["role"]) ?>" readonly></label>
                <label>Member Since<input value="<?= !empty($profile["created_at"]) ? htmlspecialchars(date("d M Y", strtotime($profile["created_at"]))) : "—" ?>" readonly></label>
                <div class="form-actions full-width"><button type="submit">Save Profile Changes</button></div>
            </form>
        </section>
        <section class="panel password-panel">
            <div class="panel-heading"><div><span class="eyebrow">Security</span><h2>Change Password</h2></div><span class="security-mark">&#128274;</span></div>
            <p class="muted-copy">Use your current password to set a new password for this account.</p>
            <form method="post" action="index.php?page=profile" class="form-grid one-column">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                <input type="hidden" name="action" value="change_password">
                <label>Current Password<input type="password" name="current_password" autocomplete="current-password" required></label>
                <label>New Password<input type="password" name="new_password" minlength="6" autocomplete="new-password" required></label>
                <label>Confirm New Password<input type="password" name="confirm_password" minlength="6" autocomplete="new-password" required></label>
                <div class="form-actions"><button type="submit">Update Password</button></div>
            </form>
        </section>
    </div>

<?php elseif ($config["type"] === "crud"): ?>
    <section class="panel">
        <?php
        $recordNames = [
            "users" => "User", "categories" => "Category", "campus-locations" => "Location",
            "lost-items" => "Lost Item Report", "found-posts" => "Found Item",
            "manage-found-items" => "Found Item", "collection-appointments" => "Collection Appointment"
        ];
        $recordName = $recordNames[$page] ?? rtrim($title, "s");
        ?>
        <div class="panel-heading"><div><span class="eyebrow">Record management</span><h2><?= isset($edit["id"]) ? "Edit " . htmlspecialchars($recordName) : "Add New " . htmlspecialchars($recordName) ?></h2></div></div>
        <form method="post" action="index.php?page=<?= urlencode($page) ?>" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
            <input type="hidden" name="id" value="<?= (int)($edit["id"] ?? 0) ?>">
            <?php if ($page === "manage-found-items" && isset($edit["id"])): ?><label>Unique ID<input value="FND-<?= str_pad((string)$edit["id"], 6, "0", STR_PAD_LEFT) ?>" readonly></label><?php endif; ?>
            <?php foreach ($config["fields"] as $name => $type): ?>
                <label>
                    <?= htmlspecialchars(ucwords(str_replace("_", " ", $name))) ?>
                    <?php if (in_array($type, ["category", "location", "role", "found_item", "claim", "approved_claim"], true)): ?>
                        <select name="<?= htmlspecialchars($name) ?>" required>
                            <option value="">Select <?= htmlspecialchars(str_replace("_", " ", $name)) ?></option>
                            <?php foreach (($options[$name] ?? []) as $option): ?>
                                <option value="<?= htmlspecialchars((string)$option["value"]) ?>" <?= (string)($edit[$name] ?? "") === (string)$option["value"] ? "selected" : "" ?>><?= htmlspecialchars($option["label"]) ?></option>
                            <?php endforeach; ?>
                        </select>
                    <?php elseif ($type === "textarea"): ?>
                        <textarea name="<?= htmlspecialchars($name) ?>" rows="4" required><?= htmlspecialchars($edit[$name] ?? "") ?></textarea>
                    <?php else: ?>
                        <input type="<?= $type === "password" ? "password" : htmlspecialchars($type) ?>" name="<?= htmlspecialchars($name) ?>" value="<?= $type === "password" ? "" : htmlspecialchars($edit[$name] ?? "") ?>" <?= $type === "password" && isset($edit["id"]) ? "" : "required" ?> <?= $type === "password" ? "autocomplete='new-password'" : "" ?>>
                        <?php if ($type === "password" && isset($edit["id"])): ?><small class="field-hint">Leave blank to keep the current password.</small><?php endif; ?>
                    <?php endif; ?>
                </label>
            <?php endforeach; ?>
            <div class="form-actions full-width">
                <button type="submit"><?= isset($edit["id"]) ? "Update " . htmlspecialchars($recordName) : "Save " . htmlspecialchars($recordName) ?></button>
                <?php if (isset($edit["id"])): ?><a class="button-link secondary" href="index.php?page=<?= urlencode($page) ?>">Cancel Edit</a><?php endif; ?>
            </div>
        </form>
    </section>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">Saved information</span><h2>Existing Records</h2></div><span class="record-count"><?= count($rows) ?> records</span></div>
        <div class="table-tools"><input type="search" data-table-filter="record-table" placeholder="Search records..."></div>
        <?php $renderTable($rows, true); ?>
    </section>

<?php elseif ($config["type"] === "claims"): ?>
    <section class="panel">
        <div class="panel-heading"><div><span class="eyebrow">Ownership request</span><h2>Submit Claim with Proof</h2></div></div>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
            <label class="full-width">Search Found Items
                <input type="search" id="found-item-search" placeholder="Search by item, category or campus location">
            </label>
            <label class="full-width">Found Item
                <select name="found_id" id="found-item-select" required><option value="">Choose a found item</option><?php foreach ($options["found"] as $item): ?><option value="<?= (int)$item["id"] ?>">F<?= str_pad((string)$item["id"], 5, "0", STR_PAD_LEFT) ?> — <?= htmlspecialchars($item["item"]) ?> · <?= htmlspecialchars($item["category"]) ?> · <?= htmlspecialchars($item["location"]) ?></option><?php endforeach; ?></select>
            </label>
            <label class="full-width">Ownership Proof
                <textarea name="proof" rows="4" placeholder="Describe unique details that can prove the item belongs to you..." required></textarea>
            </label>
            <div class="form-actions full-width"><button type="submit">Submit Claim Request</button></div>
        </form>
    </section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Your submissions</span><h2>My Claim Requests</h2></div></div><?php $renderTable($rows); ?></section>

<?php elseif ($config["type"] === "matching"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Matching results</span><h2>Potential Matching Items</h2></div></div><p class="muted-copy">Items are matched by category. A matching location is shown as an additional clue; please verify the details before submitting a claim.</p><?php $renderTable($rows); ?></section>

<?php elseif ($config["type"] === "digital-pass"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Approved ownership</span><h2>My Digital Claim Passes</h2></div></div>
        <?php if (!$rows): ?><div class="empty-state"><span class="empty-icon">&#127915;</span><strong>No digital passes yet</strong><p>An approved claim pass will appear here after the verifier approves your request.</p></div><?php else: ?>
            <div class="pass-grid">
                <?php foreach ($rows as $pass): ?>
                    <article class="claim-pass">
                        <div class="pass-top"><span class="pass-brand">CAMPUS LOST &amp; FOUND</span><span class="pass-status"><?= htmlspecialchars($pass["status"]) ?></span></div>
                        <h2>Digital Claim Pass</h2>
                        <div class="pass-code"><?= htmlspecialchars($pass["claim_code"]) ?></div>
                        <dl><div><dt>Item</dt><dd><?= htmlspecialchars($pass["item"]) ?></dd></div><div><dt>Item Reference</dt><dd>F<?= str_pad((string)$pass["found_item_id"], 5, "0", STR_PAD_LEFT) ?></dd></div><div><dt>Claimant</dt><dd><?= htmlspecialchars($_SESSION["display_name"] ?? $_SESSION["user"]) ?></dd></div></dl>
                        <button type="button" onclick="window.print()">Print Claim Pass</button>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

<?php elseif ($config["type"] === "found-report"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Report filters</span><h2>Generate Found Item Report</h2></div></div>
        <form method="get" class="filter-grid"><input type="hidden" name="page" value="found-report">
            <label>From Date<input type="date" name="from" value="<?= htmlspecialchars($_GET["from"] ?? "") ?>"></label>
            <label>To Date<input type="date" name="to" value="<?= htmlspecialchars($_GET["to"] ?? "") ?>"></label>
            <label>Category<select name="category"><option value="">All Categories</option><?php foreach ($options["categories"] as $option): ?><option value="<?= htmlspecialchars($option["value"]) ?>" <?= ($_GET["category"] ?? "") === $option["value"] ? "selected" : "" ?>><?= htmlspecialchars($option["label"]) ?></option><?php endforeach; ?></select></label>
            <label>Status<select name="status"><option value="">All Statuses</option><option <?= ($_GET["status"] ?? "") === "In Storage" ? "selected" : "" ?>>In Storage</option><option <?= ($_GET["status"] ?? "") === "Collected" ? "selected" : "" ?>>Collected</option></select></label>
            <div class="form-actions"><button type="submit">Generate Report</button><a class="button-link secondary" href="index.php?page=found-report">Clear Filters</a></div>
        </form>
    </section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Report output</span><h2><?= htmlspecialchars($resultTitle) ?></h2></div><button type="button" class="secondary" onclick="window.print()">Print Report</button></div><?php $renderTable($rows); ?></section>

<?php elseif ($config["type"] === "storage"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Storage management</span><h2>Allocate Storage Location</h2></div></div>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"><label class="full-width">Found Item<select name="found_id" required><option value="">Select an item</option><?php foreach ($options["found"] as $item): ?><option value="<?= (int)$item["value"] ?>"><?= htmlspecialchars($item["label"]) ?></option><?php endforeach; ?></select></label>
            <label>Storage Location<input name="storage_location" placeholder="e.g. Lost & Found Office" required></label><label>Shelf / Box Number<input name="shelf" placeholder="e.g. Shelf A-03" required></label>
            <div class="form-actions full-width"><button type="submit">Save Storage Allocation</button></div>
        </form>
    </section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Storage register</span><h2>Current Storage Allocations</h2></div></div><div class="table-tools"><input type="search" data-table-filter="record-table" placeholder="Search storage allocations..."></div><?php $renderTable($rows); ?></section>

<?php elseif ($config["type"] === "handover"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Collection desk</span><h2>Verify Digital Claim Pass</h2></div></div>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"><label>Claim Pass Code<input name="claim_pass_code" placeholder="Enter the exact code provided by the officer" maxlength="30" autocomplete="off" required><small class="field-hint">Enter the same code saved in Collection Appointment. Letter case does not matter.</small></label><label>Receiver Name<input name="receiver" placeholder="Name of the person receiving the item" required></label><div class="form-actions full-width"><button type="submit">Verify Code &amp; Complete Handover</button></div></form>
    </section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Next step</span><h2>Handover History</h2></div><a class="button-link secondary" href="index.php?page=handover-history">View All Records</a></div><p class="muted-copy">After successful verification, the claim and found-item status are automatically updated to Collected.</p></section>

<?php elseif ($config["type"] === "handover-history"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Completed collections</span><h2>Handover History</h2></div><span class="record-count"><?= count($rows) ?> records</span></div><?php $renderTable($rows); ?></section>

<?php elseif ($config["type"] === "checklist"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Evidence review</span><h2>Ownership Verification Checklist</h2></div></div>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"><label class="full-width">Pending Claim<select name="claim_id" required><option value="">Select a pending claim</option><?php foreach ($options["claims"] as $option): ?><option value="<?= (int)$option["id"] ?>"><?= htmlspecialchars($option["label"]) ?></option><?php endforeach; ?></select></label>
            <label>Brand / Model<input name="brand" placeholder="Brand or model" required></label><label>Colour<input name="colour" placeholder="Item colour" required></label><label>Serial Number<input name="serial_number" placeholder="Serial number or N/A" required></label><label>Special Marks / Unique Details<input name="special_marks" placeholder="Distinctive marks or details" required></label>
            <div class="form-actions full-width"><button type="submit">Save Verification Checklist</button></div>
        </form>
    </section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Saved checks</span><h2>Completed Verification Checklists</h2></div></div><?php $renderTable($rows); ?></section>

<?php elseif ($config["type"] === "comparison"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Claim investigation</span><h2>Compare Multiple Claims</h2></div></div>
        <form method="get" class="filter-grid"><input type="hidden" name="page" value="multiple-claims"><label class="full-width">Found Item<select name="found_id" required><option value="">Select an item to compare claims</option><?php foreach ($options["found"] as $option): ?><option value="<?= (int)$option["id"] ?>" <?= (int)($_GET["found_id"] ?? 0) === (int)$option["id"] ? "selected" : "" ?>><?= htmlspecialchars($option["label"]) ?></option><?php endforeach; ?></select></label><div class="form-actions"><button type="submit">Compare Claimants</button></div></form>
    </section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Comparison result</span><h2>Claims for Selected Found Item</h2></div></div><?php $renderTable($rows); ?></section>

<?php elseif ($config["type"] === "decision"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Final verification</span><h2>Approve or Reject Claim</h2></div></div>
        <form method="post" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>"><label>Pending Claim<select name="claim_id" required><option value="">Select a pending claim</option><?php foreach ($options["claims"] as $option): ?><option value="<?= (int)$option["id"] ?>"><?= htmlspecialchars($option["label"]) ?></option><?php endforeach; ?></select></label><label>Decision<select name="decision" required><option value="">Select decision</option><option value="Approved">Approve</option><option value="Rejected">Reject</option></select></label><label class="full-width">Decision Reason<textarea name="reason" rows="4" placeholder="Explain why the claim is approved or rejected..." required></textarea></label><div class="form-actions full-width"><button type="submit">Submit Decision</button></div></form>
    </section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Decision register</span><h2>All Claim Decisions</h2></div></div><?php $renderTable($rows); ?></section>

<?php elseif ($config["type"] === "role-management"): ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Access control</span><h2>Manage User Roles</h2></div><span class="record-count"><?= count($rows) ?> accounts</span></div>
        <?php if (isset($edit["id"])): ?>
            <form method="post" class="form-grid">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                <input type="hidden" name="user_id" value="<?= (int)$edit["id"] ?>">
                <label>Full Name<input name="full_name" value="<?= htmlspecialchars($edit["full_name"] ?? "") ?>" required></label>
                <label>Email Address<input type="email" name="email" value="<?= htmlspecialchars($edit["email"]) ?>" required></label>
                <label>Role<select name="role" required><?php foreach (["Student", "Faculty", "Officer", "Verifier", "Admin"] as $roleOption): ?><option value="<?= $roleOption ?>" <?= $edit["role"] === $roleOption ? "selected" : "" ?>><?= $roleOption ?></option><?php endforeach; ?></select></label>
                <div class="form-actions"><button type="submit" name="update_role" value="1">Save Role</button><a class="button-link secondary" href="index.php?page=role-management">Cancel</a></div>
            </form>
        <?php endif; ?>
        <?php if (!$rows): ?><div class="empty-state"><strong>No user accounts found</strong></div><?php else: ?>
            <div class="table-wrap"><table class="data-table"><thead><tr><th>User ID</th><th>Full Name</th><th>Email Address</th><th>Current Role</th><th>Actions</th></tr></thead><tbody>
                <?php foreach ($rows as $row): ?><tr><td>USR-<?= str_pad((string)$row["id"], 5, "0", STR_PAD_LEFT) ?></td><td><?= htmlspecialchars($row["full_name"] ?? "") ?></td><td><?= htmlspecialchars($row["email"]) ?></td><td><span class="role-pill"><?= htmlspecialchars($row["role"]) ?></span></td><td class="action-cell">
                    <?php if ((int)$row["id"] === (int)$_SESSION["user_id"]): ?><span class="muted-copy">Current administrator</span><?php else: ?>
                        <a class="button-link button-small secondary" href="index.php?page=role-management&amp;edit=<?= (int)$row["id"] ?>">Edit</a>
                        <form method="post" class="inline-form" onsubmit="return confirm('Delete this user account?')">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION["csrf_token"]) ?>">
                            <input type="hidden" name="user_id" value="<?= (int)$row["id"] ?>">
                            <button type="submit" class="button-small danger" name="delete_user" value="1">Delete</button>
                        </form>
                    <?php endif; ?>
                </td></tr><?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>
    </section>

<?php elseif ($config["type"] === "reports-analytics"): ?>
    <section class="stat-grid report-stat-grid"><?php foreach ($rows as $stat): ?><article class="stat-card"><span class="stat-number"><?= htmlspecialchars((string)$stat["total"]) ?></span><span class="stat-label"><?= htmlspecialchars($stat["label"]) ?></span></article><?php endforeach; ?></section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Generate report</span><h2>Generate System Report</h2></div></div>
        <form method="get" class="filter-grid report-generate-form">
            <input type="hidden" name="page" value="reports-analytics">
            <label>Report Type<select name="report_type" required><option value="">Select report type</option><option value="lost" <?= ($_GET["report_type"] ?? "") === "lost" ? "selected" : "" ?>>Lost Items</option><option value="found" <?= ($_GET["report_type"] ?? "") === "found" ? "selected" : "" ?>>Found Items</option><option value="claims" <?= ($_GET["report_type"] ?? "") === "claims" ? "selected" : "" ?>>Claims</option><option value="unclaimed" <?= ($_GET["report_type"] ?? "") === "unclaimed" ? "selected" : "" ?>>Unclaimed Items</option></select></label>
            <div class="form-actions report-generate-actions"><button type="submit">Generate Report</button><a class="button-link secondary" href="index.php?page=reports-analytics">Clear</a></div>
        </form>
        <?php if (!empty($_GET["report_type"])): ?><div class="panel-heading"><h2><?= htmlspecialchars($resultTitle) ?></h2><button type="button" class="secondary" onclick="window.print()">Print Report</button></div><?php $renderTable($reportRows ?? []); ?><?php endif; ?>
    </section>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Available reports</span><h2>Detailed Reports</h2></div></div><div class="report-link-grid">
        <?php foreach (["location-analysis" => "Lost Item Location Analysis", "category-statistics" => "Category-wise Statistics", "unclaimed-report" => "Unclaimed Item Report", "activity-log" => "System Activity Log"] as $key => $label): ?><a class="report-link-card" href="index.php?page=<?= $key ?>"><strong><?= htmlspecialchars($label) ?></strong><span>Open report &#8594;</span></a><?php endforeach; ?>
    </div></section>

<?php else: ?>
    <section class="panel"><div class="panel-heading"><div><span class="eyebrow">Report output</span><h2><?= htmlspecialchars($resultTitle ?: $title) ?></h2></div><button type="button" class="secondary" onclick="window.print()">Print Report</button></div><?php $renderTable($rows); ?></section>
<?php endif; ?>

<?php require __DIR__ . "/footer.php"; ?>

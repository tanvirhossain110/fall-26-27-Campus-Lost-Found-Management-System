<?php
return [
    "title" => "Admin",
    "pages" => [
        "home" => ["title" => "Dashboard", "type" => "dashboard"],
        "users" => ["title" => "User Management", "type" => "crud", "table" => "users", "fields" => ["full_name" => "text", "email" => "email", "phone" => "text", "role" => "role", "password" => "password"]],
        "role-management" => ["title" => "Role Management", "type" => "role-management"],
        "categories" => ["title" => "Category Management", "type" => "crud", "table" => "categories", "fields" => ["name" => "text"]],
        "campus-locations" => ["title" => "Campus Location Management", "type" => "crud", "table" => "locations", "fields" => ["name" => "text"]],
        "reports-analytics" => ["title" => "Reports & Analytics", "type" => "reports-analytics"],
        "location-analysis" => ["title" => "Lost Item Location Analysis", "type" => "location-analysis"],
        "category-statistics" => ["title" => "Category-wise Statistics", "type" => "category-statistics"],
        "unclaimed-report" => ["title" => "Unclaimed Item Report", "type" => "unclaimed-report"],
        "activity-log" => ["title" => "System Activity Log", "type" => "activity-log"],
        "profile" => ["title" => "Admin Profile", "type" => "profile"]
    ]
];

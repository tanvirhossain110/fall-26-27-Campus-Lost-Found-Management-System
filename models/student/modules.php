<?php
return [
    "title" => "Student / Faculty",
    "pages" => [
        "home" => ["title" => "Dashboard", "type" => "dashboard"],
        "lost-items" => ["title" => "Lost Item Report", "type" => "crud", "table" => "lost_items", "fields" => ["item" => "text", "category" => "category", "location" => "location", "event_date" => "date", "details" => "textarea"]],
        "found-posts" => ["title" => "Found Item Post", "type" => "crud", "table" => "found_items", "fields" => ["item" => "text", "category" => "category", "location" => "location", "event_date" => "date", "details" => "textarea"]],
        "claims" => ["title" => "Search & Claim Request", "type" => "claims"],
        "matching" => ["title" => "Lost Item Matching", "type" => "matching"],
        "digital-pass" => ["title" => "Digital Claim Pass", "type" => "digital-pass"],
        "profile" => ["title" => "My Profile", "type" => "profile"]
    ]
];

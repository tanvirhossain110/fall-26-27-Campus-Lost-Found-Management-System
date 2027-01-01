<?php
return [
    "title" => "Lost & Found Officer",
    "pages" => [
        "home" => ["title" => "Dashboard", "type" => "dashboard"],
        "manage-found-items" => ["title" => "Manage Found Items", "type" => "crud", "table" => "found_items", "fields" => ["item" => "text", "category" => "category", "location" => "location", "event_date" => "date", "details" => "textarea"]],
        "collection-appointments" => ["title" => "Collection Appointments", "type" => "crud", "table" => "appointments", "fields" => ["found_id" => "found_item", "appointment_name" => "text", "claim_pass_code" => "text", "visit_date" => "date", "visit_time" => "time"]],
        "storage-allocation" => ["title" => "Item Storage Allocation", "type" => "storage"],
        "item-handover" => ["title" => "Item Handover", "type" => "handover"],
        "handover-history" => ["title" => "Handover History", "type" => "handover-history"],
        "found-report" => ["title" => "Found Item Report", "type" => "found-report"],
        "profile" => ["title" => "My Profile", "type" => "profile"]
    ]
];

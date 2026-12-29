<?php
// controllers/IndexController.php
require_once __DIR__ . "/CommonController.php";

class IndexController
{
    // model call: FoundItem::allAvailable()
    private $foundItems = [
        ["id"=>"F-001","itemName"=>"Black bag","category"=>"Bags","location"=>"Cafeteria Annex 1",
         "dateFound"=>"2026-11-02","description"=>"Black bag with a laptop charger inside.","status"=>"Available"],
    ];

    public function renderCatalog()
    {
        $keyword  = $_GET["catalogSearch"] ?? "";
        $category = $_GET["catalogCategory"] ?? "All";
        return CommonController::renderCatalog($this->foundItems, $keyword, $category);
    }
}

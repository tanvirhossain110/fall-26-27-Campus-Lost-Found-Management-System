<?php
// controllers/CommonController.php

class CommonController
{
    /* ---------- shared validation helpers ---------- */

    public static function isEmpty($value) { return trim($value) === ""; }

    public static function isValidEmail($email)
    {
        $at  = strpos($email, "@");
        $dot = $at === false ? false : strpos($email, ".", $at);
        if ($at === false || $at < 1) return false;
        if ($dot === false || $dot < $at + 2) return false;
        if ($dot === strlen($email) - 1) return false;
        return true;
    }

    public static function isDigitsOnly($text)
    {
        return $text !== "" && ctype_digit($text);
    }

    public static function containsText($text, $keyword)
    {
        return stripos((string)$text, $keyword) !== false;
    }

    public static function hasDigit($text)
    {
        return preg_match("/[0-9]/", $text) === 1;
    }

    /* ---------- array helpers ---------- */

    public static function findIndexById($list, $id)
    {
        foreach ($list as $i => $item) {
            if ($item["id"] === $id) return $i;
        }
        return -1;
    }

    public static function removeAt($list, $index)
    {
        return array_values(array_merge(
            array_slice($list, 0, $index),
            array_slice($list, $index + 1)
        ));
    }

    public static function nextId($prefix, $list)
    {
        $biggest = 0;
        $digits  = 3;
        foreach ($list as $item) {
            $numText = substr($item["id"], strlen($prefix) + 1);
            $digits  = strlen($numText);
            if ((int)$numText > $biggest) $biggest = (int)$numText;
        }
        $newNumber = (string)($biggest + 1);
        $newNumber = str_pad($newNumber, $digits, "0", STR_PAD_LEFT);
        return $prefix . "-" . $newNumber;
    }

    /* ---------- date helpers ---------- */

    public static function todayString() { return date("Y-m-d"); }

    public static function addDays($dateText, $days)
    {
        $date = new DateTime($dateText);
        $date->modify("+{$days} days");
        return $date->format("Y-m-d");
    }

    public static function daysBetween($firstDate, $secondDate)
    {
        $a = new DateTime($firstDate);
        $b = new DateTime($secondDate);
        return (int)$a->diff($b)->format("%r%a");
    }

    public static function nowString() { return date("Y-m-d H:i"); }

    /* ---------- validation message helpers (return strings; view prints them) ---------- */

    public static function validateEmail($email, $label = "Email")
    {
        if (self::isEmpty($email)) return "$label is required.";
        if (!self::isValidEmail($email)) return "Please enter a valid $label.";
        return "";
    }

    public static function validatePhone($phone)
    {
        if (!self::isDigitsOnly($phone) || strlen($phone) !== 11 || substr($phone, 0, 2) !== "01")
            return "Phone must be 11 digits and start with 01.";
        return "";
    }

    public static function validatePassword($password)
    {
        if (strlen($password) < 8) return "Password must be at least 8 characters.";
        if (!self::hasDigit($password)) return "Password must contain at least one digit.";
        return "";
    }

    /* ---------- catalog render (if used by a public page) ---------- */

    public static function renderCatalog($foundItems, $keyword, $category)
    {
        $rows = ""; $shown = 0;
        foreach ($foundItems as $item) {
            if ($item["status"] !== "Available") continue;
            $matchKw = self::containsText($item["itemName"], $keyword)
                    || self::containsText($item["category"], $keyword)
                    || self::containsText($item["location"], $keyword);
            $matchCat = ($category === "All" || $item["category"] === $category);
            if ($matchKw && $matchCat) {
                $rows .= "<tr>"
                    . "<td><strong>" . htmlspecialchars($item["itemName"]) . "</strong><br>"
                    . "<span class='hint'>" . htmlspecialchars($item["description"]) . "</span></td>"
                    . "<td>" . htmlspecialchars($item["category"]) . "</td>"
                    . "<td>" . htmlspecialchars($item["location"]) . "</td>"
                    . "<td>" . htmlspecialchars($item["dateFound"]) . "</td>"
                    . "<td><span class='badge green'>Available</span></td></tr>";
                $shown++;
            }
        }
        if ($shown === 0)
            $rows = "<tr><td colspan='5' class='empty-row'>No found items match your search.</td></tr>";
        return ["rows" => $rows, "count" => "$shown found item(s)"];
    }
}

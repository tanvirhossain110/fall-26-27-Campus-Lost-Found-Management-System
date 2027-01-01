<?php
class ActivityLog
{
    private string $file = __DIR__ . "/../storage/logs/activity.log";

    public function write(string $line): void
    {
        $directory = dirname($this->file);
        if (!is_dir($directory)) {
            mkdir($directory, 0775, true);
        }
        $file = fopen($this->file, "a");
        if ($file) {
            fwrite($file, date("Y-m-d H:i:s") . " | " . $line . PHP_EOL);
            fclose($file);
        }
    }

    public function latest(): array
    {
        $rows = [];
        if (!file_exists($this->file)) {
            return $rows;
        }
        $file = fopen($this->file, "r");
        if (!$file) {
            return $rows;
        }
        while (($line = fgets($file)) !== false) {
            $rows[] = ["Activity" => trim($line)];
        }
        fclose($file);
        return array_reverse(array_slice($rows, -100));
    }
}

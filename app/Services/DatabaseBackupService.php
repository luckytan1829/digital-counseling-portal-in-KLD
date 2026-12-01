<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use PDO;

class DatabaseBackupService
{
    private PDO $db;
    private string $backupDir;

    public function __construct()
    {
        $this->db = Database::getInstance()->getPdo();
        $this->backupDir = APP_ROOT . '/backups';
        if (!is_dir($this->backupDir)) {
            mkdir($this->backupDir, 0777, true);
        }
    }

    /**
     * Generate SQL dump and save to backups directory.
     */
    public function createBackup(?string $label = null): array
    {
        $timestamp = date('Y-m-d_His');
        $sanitizedLabel = $label ? '_' . preg_replace('/[^a-zA-Z0-9_-]/', '', $label) : '';
        $filename = "backup_digital_guidance_{$timestamp}{$sanitizedLabel}.sql";
        $filepath = $this->backupDir . '/' . $filename;

        $tables = [];
        $stmt = $this->db->query("SHOW TABLES");
        while ($row = $stmt->fetch(PDO::FETCH_NUM)) {
            $tables[] = $row[0];
        }

        $sqlDump = "-- Digital Guidance Counseling Portal - Database Backup Snapshot\n";
        $sqlDump .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
        $sqlDump .= "-- Database: digital_guidance\n";
        $sqlDump .= "SET FOREIGN_KEY_CHECKS=0;\n";
        $sqlDump .= "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n\n";

        foreach ($tables as $t) {
            $create = $this->db->query("SHOW CREATE TABLE `$t`")->fetch(PDO::FETCH_NUM);
            if ($create) {
                $sqlDump .= "-- Table structure for table `$t`\n";
                $sqlDump .= "DROP TABLE IF EXISTS `$t`;\n";
                $sqlDump .= $create[1] . ";\n\n";

                $rows = $this->db->query("SELECT * FROM `$t`")->fetchAll(PDO::FETCH_ASSOC);
                if (!empty($rows)) {
                    $sqlDump .= "-- Dumping data for table `$t` (" . count($rows) . " rows)\n";
                    $cols = array_keys($rows[0]);
                    $colNames = implode('`, `', $cols);
                    foreach ($rows as $r) {
                        $vals = array_map(function($v) {
                            if ($v === null) return 'NULL';
                            return $this->db->quote((string)$v);
                        }, array_values($r));
                        $sqlDump .= "INSERT INTO `$t` (`$colNames`) VALUES (" . implode(', ', $vals) . ");\n";
                    }
                    $sqlDump .= "\n";
                }
            }
        }
        $sqlDump .= "SET FOREIGN_KEY_CHECKS=1;\n";

        file_put_contents($filepath, $sqlDump);

        return [
            'filename' => $filename,
            'filepath' => $filepath,
            'size'     => filesize($filepath),
            'size_fmt' => $this->formatBytes(filesize($filepath)),
            'created'  => date('Y-m-d H:i:s'),
            'tables'   => count($tables)
        ];
    }

    /**
     * List all existing backup snapshot files.
     */
    public function listBackups(): array
    {
        if (!is_dir($this->backupDir)) {
            return [];
        }

        $files = glob($this->backupDir . '/*.sql');
        $backups = [];

        foreach ($files as $f) {
            $filename = basename($f);
            $size = filesize($f);
            $mtime = filemtime($f);

            $backups[] = [
                'filename' => $filename,
                'filepath' => $f,
                'size'     => $size,
                'size_fmt' => $this->formatBytes($size),
                'created'  => date('Y-m-d H:i:s', $mtime),
                'created_fmt' => date('M j, Y g:i A', $mtime),
                'timestamp'=> $mtime
            ];
        }

        // Sort newest first
        usort($backups, fn($a, $b) => $b['timestamp'] - $a['timestamp']);

        return $backups;
    }

    /**
     * Restore database from a specific SQL file.
     */
    public function restoreBackup(string $filename): bool
    {
        $filepath = $this->getBackupPath($filename);
        if (!$filepath || !file_exists($filepath)) {
            throw new \Exception("Backup file not found: " . htmlspecialchars($filename));
        }

        $sql = file_get_contents($filepath);
        if ($sql === false || trim($sql) === '') {
            throw new \Exception("Backup file is empty or unreadable.");
        }

        $this->db->exec("SET FOREIGN_KEY_CHECKS=0;");
        $this->db->exec($sql);
        $this->db->exec("SET FOREIGN_KEY_CHECKS=1;");

        return true;
    }

    /**
     * Delete a backup file.
     */
    public function deleteBackup(string $filename): bool
    {
        $filepath = $this->getBackupPath($filename);
        if ($filepath && file_exists($filepath)) {
            return unlink($filepath);
        }
        return false;
    }

    /**
     * Validate and retrieve secure path for a backup file.
     */
    public function getBackupPath(string $filename): ?string
    {
        $clean = basename($filename);
        if (substr($clean, -4) !== '.sql') {
            return null;
        }
        $path = $this->backupDir . '/' . $clean;
        return file_exists($path) ? $path : null;
    }

    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}

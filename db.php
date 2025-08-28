<?php

function connectDB()
{
    static $db = null;

    if (!$db) {
        try {
            $db = new PDO("sqlite:" . __DIR__ . "/local.db");
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $db->exec("PRAGMA foreign_keys = ON;");
            $db->exec("PRAGMA journal_mode = WAL;");
        } catch (Exception $e) {
            echo "❌ Error: " . $e->getMessage();
            exit;
        }
    }

    return $db;
}

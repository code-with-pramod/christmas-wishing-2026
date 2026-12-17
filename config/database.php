<?php
declare(strict_types=1);

require_once __DIR__ . '/constants.php';

final class Database
{
    private static ?PDO $instance = null;
    private static ?array $config = null;

    public static function getConfig(): array
    {
        if (self::$config === null) {
            $file = CONFIG_PATH . '/config.php';
            self::$config = is_file($file) ? (require $file) : [];
        }
        return self::$config;
    }

    public static function isInstalled(): bool
    {
        $cfg = self::getConfig();
        return is_file(INSTALL_LOCK_FILE) && !empty($cfg['db_name']) && !empty($cfg['db_user']);
    }

    public static function getConnection(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }
        $cfg = self::getConfig();
        $host = $cfg['db_host'] ?? 'localhost';
        $name = $cfg['db_name'] ?? '';
        $user = $cfg['db_user'] ?? '';
        $pass = $cfg['db_pass'] ?? '';
        $charset = $cfg['db_charset'] ?? 'utf8mb4';

        $dsn = "mysql:host={$host};dbname={$name};charset={$charset}";
        try {
            self::$instance = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            return self::$instance;
        } catch (PDOException $e) {
            self::logError('Database connection failed: ' . $e->getMessage());
            http_response_code(503);
            exit('Service temporarily unavailable. Please verify database configuration.');
        }
    }

    public static function logError(string $message): void
    {
        if (!is_dir(LOGS_PATH)) {
            @mkdir(LOGS_PATH, 0755, true);
        }
        $line = '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL;
        @file_put_contents(LOGS_PATH . '/error.log', $line, FILE_APPEND | LOCK_EX);
    }
}

function db(): PDO
{
    return Database::getConnection();
}

#!/bin/sh
set -e

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    php -r '
        $host = getenv("PGHOST_UNPOOLED") ?: getenv("PGHOST") ?: getenv("DB_HOST");
        $port = getenv("DB_PORT") ?: "5432";
        $db   = getenv("PGDATABASE") ?: getenv("DB_DATABASE");
        $user = getenv("PGUSER") ?: getenv("DB_USERNAME");
        $pass = getenv("PGPASSWORD") ?: getenv("DB_PASSWORD");
        $ssl  = getenv("DB_SSLMODE") ?: "require";
        if (!$host || !$db || !$user) {
            exit(0);
        }
        $unpooledUrl = getenv("DATABASE_URL_UNPOOLED") ?: getenv("DATABASE_URL");
        if ($unpooledUrl) {
            putenv("DB_URL={$unpooledUrl}");
        }
        try {
            $pdo = new PDO("pgsql:host={$host};port={$port};dbname={$db};sslmode={$ssl}", $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            ]);
            $pdo->exec("SELECT pg_advisory_lock(725901)");
            passthru("php artisan migrate --force 2>&1", $migrateCode);
            if ($migrateCode === 0 && (getenv("RUN_SEED") ?: "true") === "true") {
                $count = (int) $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
                if ($count === 0) {
                    passthru("php artisan db:seed --force 2>&1");
                } else {
                    passthru("php artisan db:seed --class=UserSeeder --force 2>&1");
                }
            }
            $pdo->exec("SELECT pg_advisory_unlock(725901)");
        } catch (Throwable $e) {
            fwrite(STDERR, "[entrypoint] DB init error: " . $e->getMessage() . "\n");
        }
    '
fi

exec frankenphp run --config /etc/frankenphp/Caddyfile

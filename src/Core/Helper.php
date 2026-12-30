<?php

namespace App\Helpers;

class Helper
{
    public static function Request(): array
    {
        return json_decode(file_get_contents('php://input'), true);
    }

    public static function Response(array $data, int $status = 200): void
    {
        http_response_code($status);
        echo json_encode($data);
    }

    public static function LogMsg(string $message): void
    {
        // funcao para escrever mensagens de log na pasta storage/logs
        $logFile = __DIR__ . '/../../storage/logs/app.log';
        $logMessage = date('Y-m-d H:i:s') . ' - ' . $message . PHP_EOL;
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class SendBackupToTelegram extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:send-telegram';

    // The console command description.
    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send backup file to Telegram after backup creation';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $backupFilePath = storage_path('app/backup-temp/your-backup-file.zip');
        $telegramToken = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        // Ensure the backup file exists
        if (!file_exists($backupFilePath)) {
            $this->error('Backup file does not exist.');
            return;
        }

        // Read the file
        $file = fopen($backupFilePath, 'r');

        // Send the file to Telegram
        $response = Http::attach('document', $file, basename($backupFilePath))
            ->post("https://api.telegram.org/bot$telegramToken/sendDocument", [
                'chat_id' => $chatId,
                'caption' => 'Here is the latest backup file.',
            ]);

        // Check if the file was sent successfully
        if ($response->successful()) {
            $this->info('Backup file sent to Telegram successfully.');
        } else {
            $this->error('Failed to send backup file: ' . $response->body());
        }
    }
}

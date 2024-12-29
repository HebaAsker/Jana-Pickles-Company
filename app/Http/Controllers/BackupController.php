<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

class BackupController extends Controller
{
    public function createBackup(Request $request)
    {
        try {
            // Run the backup command
            Artisan::call('backup:run', ['--only-db' => true]);
            $output = Artisan::output();

            // Get the latest backup file
            $backupFilePath = $this->getLatestBackupFile();

            if (!$backupFilePath) {
                return back()->with('error', __('keywords.backup.no_files_found'));
            }

            // Send backup file via Telegram
            $sendStatus = $this->sendBackupToTelegram($backupFilePath);

            return $sendStatus
                ? back()->with('success', __('keywords.backup.success'))
                : back()->with('error', __('keywords.backup.failed_to_send'));
        } catch (\Exception $e) {
            return back()->with('error', __('keywords.backup.error_creating') . ': ' . $e->getMessage());
        }
    }

    /**
     * Get the path of the latest backup file.
     *
     * @return string|null
     */
    private function getLatestBackupFile()
    {
        $backupDirectory = storage_path('app/Laravel');
        $files = array_diff(scandir($backupDirectory), ['..', '.']);

        if (empty($files)) {
            return null;
        }

        $latestFile = array_reduce($files, function ($carry, $item) use ($backupDirectory) {
            $itemPath = $backupDirectory . '/' . $item;
            return is_null($carry) || filemtime($itemPath) > filemtime($backupDirectory . '/' . $carry) ? $item : $carry;
        });

        return $backupDirectory . '/' . $latestFile;
    }

    /**
     * Send a backup file to Telegram.
     *
     * @param string $backupFilePath
     * @return bool
     */
    private function sendBackupToTelegram($backupFilePath)
    {
        if (!file_exists($backupFilePath)) {
            return false;
        }

        // Check internet connectivity
        if (!checkdnsrr('google.com', 'A')) {
            session()->flash('error', __('keywords.backup.no_internet'));
            return false;
        }

        $telegramToken = env('TELEGRAM_BOT_TOKEN');
        $chatId = env('TELEGRAM_CHAT_ID');

        // Send the file
        $response = Http::attach('document', fopen($backupFilePath, 'r'), basename($backupFilePath))
            ->post("https://api.telegram.org/bot{$telegramToken}/sendDocument", [
                'chat_id' => $chatId,
                'caption' => __('keywords.backup.backup_sent'),
            ]);

        return $response->successful();
    }
}

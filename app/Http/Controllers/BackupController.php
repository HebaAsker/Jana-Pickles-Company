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
            Artisan::call('backup:run', ['--only-db' => true]);
            $output = Artisan::output();
            $backupDirectory = storage_path('app/Laravel');
            $files = scandir($backupDirectory);
            $files = array_diff($files, ['..', '.']);

            if (empty($files)) {
                return back()->with('error', __('keywords.backup.no_files_found'));
            }

            $latestFile = array_reduce($files, function ($carry, $item) use ($backupDirectory) {
                return is_null($carry) || filemtime($backupDirectory . '/' . $item) > filemtime($backupDirectory . '/' . $carry) ? $item : $carry;
            });

            $backupFilePath = $backupDirectory . '/' . $latestFile;
            $telegramToken = env('TELEGRAM_BOT_TOKEN');
            $chatId = env('TELEGRAM_CHAT_ID');
            $ip = file_get_contents('https://api.ipify.org');

            if (file_exists($backupFilePath)) {
                $file = fopen($backupFilePath, 'r');
                if (!checkdnsrr('google.com', 'A')) {
                    return back()->with('error', __('keywords.backup.no_internet'));
                }

                $response = Http::attach('document', $file, basename($backupFilePath))->post("https://api.telegram.org/bot{$telegramToken}/sendDocument", [
                    'chat_id' => $chatId,
                    'caption' => __('keywords.backup.backup_sent'),
                ]);

                if ($response->successful()) {
                    return back()->with('success', __('keywords.backup.success'));
                } else {
                    return back()->with('error', __('keywords.backup.failed_to_send') . ': ' . $response->body());
                }
            } else {
                return back()->with('error', __('keywords.backup.file_not_found'));
            }
        } catch (\Exception $e) {
            return back()->with('error', __('keywords.backup.error_creating') . ': ' . $e->getMessage());
        }
    }
}

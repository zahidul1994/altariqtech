<?php

namespace App\Console\Commands;
use App\Models\Databackup;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;

class DatabaseBackUp extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'work:databasebackup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Database Backup Command';

     public function handle()
    {
         if (!File::isDirectory(public_path()."/storage/dbbackup/")) {
            File::makeDirectory(public_path()."/storage/dbbackup/", 0777, true, true);
        }
        $filename = "backup-" . Carbon::now()->format('Y-m-d') . ".sql";

        $command = "mysqldump --user=" . env('DB_USERNAME') ." --password=" . env('DB_PASSWORD') . " --host=" . env('DB_REAL_HOST') . " --port=" . env('DB_REAL_PORT') . " --skip-ssl=" . env('DB_SSLMODE') . " " . env('DB_DATABASE') . " > " . public_path()."/storage/dbbackup/" . $filename;


        $returnVar = NULL;
        $output  = NULL;

        exec($command, $output, $returnVar);
        $filepath=public_path()."/storage/dbbackup/backup-". Carbon::now()->format('Y-m-d') . ".sql";
       $info=Databackup::where('backup_date', date('Y-m-d'))->first();
       if($info){
        $info->file_size=round(filesize($filepath) / 1024 / 1024, 1);
        $info->save();
        $this->info('Database Backup Done');
       }else{
        $databackup=new Databackup();
        $databackup->backup_date=date('Y-m-d');
        $databackup->file_path=$filepath;
        $databackup->file_size=round(filesize($filepath) / 1024 / 1024, 1);
        $databackup->save();
         $this->info('Database Backup Done');

      }
        Log::info('Database Backup Done at '.date('H:i:s'));

    }
}
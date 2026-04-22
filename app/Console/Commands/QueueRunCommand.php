<?php

namespace App\Console\Commands;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Notifications\OrderDelayNotification;


class QueueRunCommand extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'work:queue-run';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Send notifications for queue run';

  /**
   * Execute the console command.
   */
  public function handle()
  {


    $data = [
      'message' => 'Queue Run Successfully',
    ];
    Log::info('Queue run command executed successfully.');
    User::find(1)->notify(new OrderDelayNotification($data));
  }
}

<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Order;
use Illuminate\Console\Command;
use App\Notifications\OrderDelayNotification;

class OrderDelayCommand extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'work:order-delay';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Send notifications for delayed orders';

  /**
   * Execute the console command.
   */
  public function handle()
  {
    $checkDelayOrders = Order::whereDate('created_at', Carbon::today())->whereDeliveryStatus('Delay')->count(); 
    if($checkDelayOrders < 1){
      return;
    }
    $authInfo = User::whereNotNull('admin_id')->whereStatus(1)->get();
    if ($authInfo) {
      foreach ($authInfo as $info) {
        foreach ($info->getPermissionsViaRoles() as $in) {
          if ($in->name === 'delay-order-list') {
            $data = [
              'message' => '<a class="dropdown-item" target="_blank" href="' . url('/portal/delay-order') . '">' . $info->name . ' Today Has ' . $checkDelayOrders . ' Delayed Orders</a>',
            ];
           $info->notify(new OrderDelayNotification($data));
          }
        }
      }
    }
  }
}

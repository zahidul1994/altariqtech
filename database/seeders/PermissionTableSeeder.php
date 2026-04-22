<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Service\PermissionService;
use Spatie\Permission\Models\Permission;

class PermissionTableSeeder extends Seeder
{


  public function run()
  {
    $permissionServices = PermissionService::menuPermissionNames();
    foreach ($permissionServices as $permissionService) {
      foreach ($permissionService['children'] as $children) {
        $childName = $children['meta'];
        $role = new Permission();
        $info = Permission::whereName($childName)->first();
        if (empty($info)) {
          $role->guard_name = 'web';
          $role->name = $childName;
          $role->save();

          foreach ($children['permissions'] as $per) {
            $role = new Permission();
            $info = Permission::whereName($per)->first();
            if (empty($info)) {
              $role->guard_name = 'web';
              $role->name = $per;
              $role->save();
            }
          }
        }
      }
    }
  }
}

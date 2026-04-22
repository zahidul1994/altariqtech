<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Haruncpi\LaravelIdGenerator\IdGenerator;


class CreateSuperAdmin extends Seeder
{
    
    public function run()
    {
        $info = User::latest()->first();
        if (is_null($info)) {
            $referId = IdGenerator::generate(['table' => 'users', 'field' => 'username', 'length' => 8, 'prefix' => 'Sup', 'reset_on_prefix_change' => true]);
            $superAdmin = new User();
            $superAdmin->name = 'Superadmin';
            $superAdmin->user_type = 'Superadmin';
            $superAdmin->username = $referId;
            $superAdmin->id_number = $referId;
            $superAdmin->phone = '01739898764';
            $superAdmin->language = json_encode(['en', 'bn']);
            $superAdmin->email = 'superadmin@gmail.com';
            $superAdmin->password = Hash::make('superadmin1234');
            $superAdmin->created_user_id = '1';
            $superAdmin->updated_user_id = '1';
            $superAdmin->status = '1';
            if ($superAdmin->save()) {
                $profile = new Profile();
                $profile->user_id = 1;
                $profile->gender = 'Male';
                $profile->save();
                $role = Role::create([
                    'name' => 'Superadmin',
                    'guard_name' => 'web',
                ]);
                
             
                $superAdmin->assignRole('Superadmin');
                $permission = Permission::pluck('name');
                $role = Role::wherename('Superadmin')->first();
                $role->syncPermissions($permission);
                 Schema::dropIfExists('areas');
            Schema::dropIfExists('thanas');
            Schema::dropIfExists('districts');
            Schema::dropIfExists('divisions');
            Schema::dropIfExists('countries');
            DB::unprepared(file_get_contents('database/sql/locations_data.sql'));

            }
        } else {
           
            
            $superAdmin = User::first();
            $superAdmin->assignRole('Superadmin');
            $permission = Permission::pluck('name');
            $role = Role::wherename('Superadmin')->first();
            $role->syncPermissions($permission);
        }
    }
}

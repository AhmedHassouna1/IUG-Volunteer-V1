<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class FullSystemSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create Admin
        $admin = User::create([
            'name' => 'مدير النظام الرئيسي',
            'email' => 'admin@iug.edu',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // 2. Create Supervisor
        $supervisor = User::create([
            'name' => 'د. محمد الأحمد',
            'email' => 'supervisor@iug.edu',
            'password' => Hash::make('password'),
            'role' => 'supervisor',
            'is_active' => true,
        ]);

        // 3. Create Volunteer (Student)
        $volunteer = User::create([
            'name' => 'أحمد خالد علي',
            'email' => 'volunteer@iug.edu',
            'password' => Hash::make('password'),
            'role' => 'volunteer',
            'university_id' => '220190543',
            'is_active' => true,
        ]);

        // 4. Create System Settings
        SystemSetting::updateOrCreate(['key' => 'system_name'], ['value' => 'بوابة VolunGate - الجامعة الإسلامية']);
        SystemSetting::updateOrCreate(['key' => 'primary_color'], ['value' => '#007bff']);
        SystemSetting::updateOrCreate(['key' => 'enable_registration'], ['value' => '1']);

        // 5. Create a Team
        $teamId = DB::table('teams')->insertGetId([
            'name' => 'فريق الإرشاد الأكاديمي',
            'description' => 'تقديم المساعدة للطلاب الجدد وتوجيههم',
            'supervisor_id' => $supervisor->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 6. Link Volunteer to Team (No 'role' column in team_user)
        DB::table('team_user')->insert([
            'team_id' => $teamId,
            'user_id' => $volunteer->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 7. Create Some Tasks (Must include 'assigned_by')
        DB::table('tasks')->insert([
            [
                'title' => 'توجيه طلاب المستوى الأول',
                'description' => 'مساعدة الطلاب الجدد في سحب وإضافة المواد والتعريف بالبوابة الأكاديمية.',
                'status' => 'completed',
                'assigned_by' => $supervisor->id,
                'assigned_to' => $volunteer->id,
                'actual_hours' => 5,
                'created_at' => now()->subDays(5),
                'updated_at' => now(),
            ],
            [
                'title' => 'إعداد كشوفات حضور الأنشطة',
                'description' => 'تنظيم ملفات الإكسل الخاصة بفعالية أسبوع التطوع.',
                'status' => 'in_progress',
                'assigned_by' => $supervisor->id,
                'assigned_to' => $volunteer->id,
                'actual_hours' => 0,
                'created_at' => now()->subDays(1),
                'updated_at' => now(),
            ]
        ]);
        
        // 8. Create Volunteer Hours record for the completed task
        $taskId = DB::table('tasks')->where('title', 'توجيه طلاب المستوى الأول')->first()->id;
        DB::table('volunteer_hours')->insert([
            'user_id' => $volunteer->id,
            'task_id' => $taskId,
            'date' => now()->subDays(2),
            'hours' => 5,
            'notes' => 'تم الإنجاز بتميز',
            'approved_by' => $supervisor->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}

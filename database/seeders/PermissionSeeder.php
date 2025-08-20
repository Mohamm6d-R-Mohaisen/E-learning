<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // make admin pages permissions
        $admin_parents = [
            'admins' => ['view', 'add', 'edit', 'delete'],
            'instructors' => ['view', 'add', 'edit', 'delete'],
            'students' => ['view', 'add', 'edit', 'delete'],
            'roles' => ['view', 'add', 'edit', 'delete'],
            'categories' => ['view', 'add', 'edit', 'delete'],
            'courses' => ['view', 'add', 'edit', 'delete'],
            'lessons' => ['view', 'add', 'edit', 'delete'],
            'comments' => ['view', 'add', 'edit', 'delete'],
            'home' => ['view'],
            'orders' => ['view', 'add', 'edit', 'delete'],
            'payment_ways' => ['view', 'add', 'edit', 'delete'],
            'reviews' => ['view', 'add', 'edit', 'delete'],
            'guest_questions' => ['view', 'add', 'edit', 'delete'],
            'settings' => ['view', 'add', 'edit', 'delete'],
            'sliders' => ['view', 'add', 'edit', 'delete'],
            'pages' => ['view', 'add', 'edit', 'delete'],
            'subscriptions' => ['view', 'add', 'edit', 'delete'],
            'messages' => ['view', 'add', 'edit', 'delete'],
        ];
        foreach ($admin_parents as $parent => $types) {
            foreach ($types as $type) {
                Permission::create(['name_key' => $type, 'guard_name'=>'admin', 'name' => "$type" . "_" . $parent, 'parent' => $parent]);
            }
        }

        // // make instructor pages permissions
        // $instructor_parents = [
        //     'students' => ['view', 'add', 'edit', 'delete'],
        //     'courses' => ['view', 'add', 'edit', 'delete'],
        //     'lessons' => ['view', 'add', 'edit', 'delete'],
        // ];
        // foreach ($instructor_parents as $parent => $types) {
        //     foreach ($types as $type) {
        //         Permission::create(['name_key' => $type, 'guard_name'=>'instructor', 'name' => "$type" . "_" . $parent, 'parent' => $parent]);
        //     }
        // }

        // // make student pages permissions
        // $student_parents = [
        //     'profile' => ['view', 'add', 'edit'],
        // ];
        // foreach ($student_parents as $parent => $types) {
        //     foreach ($types as $type) {
        //         Permission::create(['name_key' => $type, 'guard_name'=>'student', 'name' => "$type" . "_" . $parent, 'parent' => $parent]);
        //     }
        // }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Department;
use App\Models\JobVacancy;

class InternSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //

        Department::insert([
    ['name'=>'IT'],
    ['name'=>'Design'],
    ['name'=>'HR'],
    ]);

JobVacancy::create([
    'department_id'=>1,
    'title'=>'Web Developer Intern',
    'description'=>'Mengerjakan project Laravel Website',
    'quota'=>2
    ]);
    }
}

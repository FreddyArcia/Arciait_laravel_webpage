<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactFormSubjects extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('contact_form_submit_subject')->insert([
            ['subject'=>'Desarrollo de Software', 'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()],
            ['subject'=>'Marketing Digital', 'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()],
            ['subject'=>'Animación Web', 'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()],
            ['subject'=>'Diseño Web', 'created_at'=>Carbon::now(),'updated_at'=>Carbon::now()],
        ]);
    }
}

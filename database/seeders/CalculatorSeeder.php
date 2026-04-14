<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
class CalculatorSeeder extends Seeder
{
     public function run(){
        DB::table('calculators')->insertOrIgnore([
            ['key'=>'mortgage','name'=>'Ипотека','annual_rate'=>9.6,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'auto','name'=>'Автокредит','annual_rate'=>3.5,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'consumer','name'=>'Потребительский кредит','annual_rate'=>14.5,'created_at'=>now(),'updated_at'=>now()],
            ['key'=>'pension','name'=>'Пенсионные накопления','annual_rate'=>null,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}

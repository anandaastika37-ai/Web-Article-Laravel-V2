<?php

namespace Database\Seeders;

use App\Models\category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class categorySeeder extends Seeder{
    public function run(): void{
        $categoryData =["Education" , "National" , "International" , "Politics" , "Business" , "Economy" , "Sports" , "Entertainment" , "Health"];
        foreach($categoryData as $category){
            category::create([
                'name' => $category,
                'slug' => Str::slug($category)
            ]);
        }
    }
}

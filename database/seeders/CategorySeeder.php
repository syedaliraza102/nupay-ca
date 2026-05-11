<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\School;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['name' => 'Tuition Fees', 'type' => Category::TYPE_INCOME, 'description' => 'Term 1-3 school fees'],
        ];

        foreach ($defaults as $def) {
            $exists = Category::query()
                ->whereNull('school_id')
                ->where('is_admin_default', true)
                ->exists();
            if (!$exists) {
                Category::create([
                    'school_id' => null,
                    'name' => $def['name'],
                    'type' => $def['type'],
                    'description' => $def['description'],
                    'is_admin_default' => true,
                    'is_default' => true,
                ]);
            }
        }

        // Copy admin default categories to all existing schools
        $adminDefaults = Category::query()
            ->whereNull('school_id')
            ->where('is_admin_default', true)
            ->get();

        if ($adminDefaults->isNotEmpty()) {
            foreach (School::all() as $school) {
                foreach ($adminDefaults as $cat) {
                    $hasCopy = Category::query()
                        ->where('school_id', $school->id)
                        ->where('is_default', true)
                        ->exists();
                    if (!$hasCopy) {
                        Category::create([
                            'school_id' => $school->id,
                            'name' => $cat->name,
                            'type' => $cat->type,
                            'description' => $cat->description,
                            'is_admin_default' => false,
                            'is_default' => true,
                            'created_by' => null,
                        ]);
                    }
                }
            }
        }
    }
}



<?php

namespace Database\Seeders;

use App\Models\Account;
use App\Models\CostCenter;
use App\Models\Program;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('data/voctech-reference.json')), true);
        foreach ($data['centers'] as $c) {
            CostCenter::firstOrCreate(['code' => $c['code']], ['name' => $c['name']]);
        }
        foreach ($data['programs'] as $p) {
            Program::firstOrCreate(['code' => $p['code']], ['name' => $p['name'], 'cost_center_id' => CostCenter::where('code', $p['center'])->value('id')]);
        }
        foreach ($data['accounts'] as $a) {
            $presentation = $a['presentation'] ?? (preg_match('/non.?current|long.?term|property|accumulated depreciation/i', $a['section']) ? 'noncurrent' : 'current');
            if (in_array($a['cls'], ['Operating Expense', 'Other Expense']) && preg_match('/income tax/i', $a['title'].' '.$a['section'])) {
                $presentation = 'tax';
            }Account::firstOrCreate(['code' => $a['code']], ['title' => $a['title'], 'class' => $a['cls'], 'section' => $a['section'], 'presentation' => $presentation, 'cash' => $a['cash'] === 'Yes', 'active' => $a['active'] === 'Yes']);
        }
    }
}

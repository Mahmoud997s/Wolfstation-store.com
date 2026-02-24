<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post_con_in;
use App\Models\PostOption;
use App\Models\Select;
use App\Models\Plan;
use App\Models\ProductVital;
use App\Models\Post;
use Illuminate\Support\Facades\DB;

class MigrateUnifiedOptions extends Command
{
    protected $signature = 'app:migrate-unified-options';
    protected $description = 'Migrate fragmented product options to product_vitals table';

    public function handle()
    {
        $this->info('Starting migration...');

        // Clean slate (delete instead of truncate to avoid transaction/DDL issues)
        ProductVital::query()->delete();

        // 1. Migrate modern PostOptions (Prioritizing the working system)
        $options = PostOption::with(['options', 'inputs', 'selects'])->get();
        foreach ($options as $option) {
            $payload = [];
            $uiType = $option->type;

            if ($uiType == 'op') $uiType = 'operator';
            if ($uiType == 'options') $uiType = 'radio';
            
            // Collect specific details into payload based on type
            if ($option->options->isNotEmpty()) {
                foreach ($option->options as $o) {
                    $payload[$o->name] = (float)$o->price;
                }
            } elseif ($option->selects->isNotEmpty()) {
                foreach ($option->selects as $s) {
                    $payload[] = $s->name;
                }
            }

            ProductVital::create([
                'post_id' => $option->post_id,
                'parent_id' => $option->depends_on_option_id,
                'ui_type' => $uiType,
                'label' => $option->name,
                'payload' => !empty($payload) ? $payload : null,
                'is_required' => true,
                'is_active' => $option->is_active,
            ]);
        }

        // 2. Migrate post_con_ins (Old Inputs) if they exist
        if (\Schema::hasTable('post_con_ins') && \Schema::hasTable('post_cons')) {
            $inputs = DB::table('post_con_ins')->get();
            foreach ($inputs as $input) {
                $postCon = DB::table('post_cons')->where('post_con_id', $input->post_con_id)->first();
                if ($postCon) {
                    ProductVital::create([
                        'post_id' => $postCon->post_id,
                        'ui_type' => 'input',
                        'label' => $input->placeholder,
                        'payload' => null,
                        'is_required' => true,
                        'is_active' => true,
                    ]);
                }
            }
        }

        // 3. Migrate Selects (Legacy) if they exist
        if (\Schema::hasTable('selects') && \Schema::hasTable('post_cons')) {
            $selects = DB::table('selects')->get();
            foreach ($selects as $s) {
                $postCon = DB::table('post_cons')->where('post_con_id', $s->post_con_id)->first();
                if ($postCon) {
                    ProductVital::create([
                        'post_id' => $postCon->post_id,
                        'ui_type' => 'dropdown',
                        'label' => $s->name,
                        'payload' => null,
                        'is_required' => true,
                        'is_active' => true,
                    ]);
                }
            }
        }

        $this->info('Migration completed successfully!');
    }
}

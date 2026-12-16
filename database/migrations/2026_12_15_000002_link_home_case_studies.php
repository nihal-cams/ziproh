<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_case_studies', function (Blueprint $table) {
            $table->foreignId('case_study_id')->nullable()->constrained()->cascadeOnDelete();
            $table->unique(['home_page_id', 'case_study_id'], 'home_study_placement_unique');
        });
        $this->legacyColumns(true);
    }

    public function down(): void
    {
        // Placements added since the upgrade need a complete standalone preview again.
        foreach (DB::table('home_case_studies')->whereNotNull('case_study_id')->get() as $placement) {
            $study = DB::table('case_studies')->find($placement->case_study_id);
            $highlights = json_decode($study->highlights, true, flags: JSON_THROW_ON_ERROR);
            DB::table('home_case_studies')->where('id', $placement->id)->update([
                'title' => $placement->title ?? $study->title,
                'category_label' => $placement->category_label ?? $study->category_label,
                'description' => $placement->description ?? $study->summary,
                'outcome_1' => $placement->outcome_1 ?? $highlights[0]['text'],
                'outcome_2' => $placement->outcome_2 ?? $highlights[1]['text'],
                'outcome_3' => $placement->outcome_3 ?? $highlights[2]['text'],
                'button_url' => $placement->button_url ?? '/case-studies#'.$study->listing_anchor,
            ]);
        }
        Schema::table('home_case_studies', function (Blueprint $table) {
            $table->dropForeign(['case_study_id']);
            $table->dropUnique('home_study_placement_unique');
            $table->dropColumn('case_study_id');
        });
        $this->legacyColumns(false);
    }

    private function legacyColumns(bool $nullable): void
    {
        Schema::table('home_case_studies', function (Blueprint $table) use ($nullable) {
            foreach (['category_label', 'title', 'outcome_1', 'outcome_2', 'outcome_3'] as $column) {
                $table->string($column)->nullable($nullable)->change();
            }
            $table->text('description')->nullable($nullable)->change();
            $table->text('button_url')->nullable($nullable)->change();
        });
    }
};

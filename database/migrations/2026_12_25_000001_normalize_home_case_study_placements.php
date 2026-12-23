<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const LEGACY = ['category_label', 'title', 'outcome_1', 'outcome_2', 'outcome_3', 'description', 'button_url'];

    public function up(): void
    {
        DB::transaction(function () {
            foreach (DB::table('home_case_studies')->lockForUpdate()->get() as $placement) {
                $query = DB::table('case_studies');
                if ($placement->case_study_id !== null) {
                    $query->where('id', $placement->case_study_id);
                } else {
                    $prefix = '/case-studies#';
                    if (! str_starts_with($placement->button_url ?? '', $prefix)) {
                        throw new RuntimeException("Cannot identify the study for placement {$placement->id}.");
                    }
                    $query->where('listing_anchor', substr($placement->button_url, strlen($prefix)));
                }
                $study = $query->lockForUpdate()->sole();
                foreach ($this->preview($study) as $field => $value) {
                    if ($placement->$field !== null && $placement->$field !== $value) {
                        throw new RuntimeException("Placement {$placement->id} has distinct {$field} content.");
                    }
                }
                if ($placement->case_study_id === null) {
                    DB::table('home_case_studies')->where('id', $placement->id)->update(['case_study_id' => $study->id]);
                }
            }
        });

        Schema::table('home_case_studies', function (Blueprint $table) {
            $table->unsignedBigInteger('case_study_id')->nullable(false)->change();
            $table->dropColumn(self::LEGACY);
        });
    }

    public function down(): void
    {
        Schema::table('home_case_studies', function (Blueprint $table) {
            $table->unsignedBigInteger('case_study_id')->nullable()->change();
            foreach (['category_label', 'title', 'outcome_1', 'outcome_2', 'outcome_3'] as $field) {
                $table->string($field)->nullable();
            }
            $table->text('description')->nullable();
            $table->text('button_url')->nullable();
        });

        DB::transaction(function () {
            foreach (DB::table('home_case_studies')->lockForUpdate()->get() as $placement) {
                $study = DB::table('case_studies')->where('id', $placement->case_study_id)->sole();
                DB::table('home_case_studies')->where('id', $placement->id)->update($this->preview($study));
            }
        });
    }

    private function preview(object $study): array
    {
        $highlights = json_decode($study->highlights, true, flags: JSON_THROW_ON_ERROR);

        return [
            'category_label' => $study->category_label,
            'title' => $study->title,
            'outcome_1' => $highlights[0]['text'],
            'outcome_2' => $highlights[1]['text'],
            'outcome_3' => $highlights[2]['text'],
            'description' => $study->summary,
            'button_url' => '/case-studies#'.$study->listing_anchor,
        ];
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * How strong each drink is, as the site estimates it.
     *
     * The site works these figures out (src/lib/utils/strength.ts) and exports
     * them; nothing here recomputes them. They are stored as columns rather
     * than read out of `source` because `abv` is filtered and sorted on: "under
     * 15%" and "the strongest thing you make" are WHERE and ORDER BY questions.
     */
    public function up(): void
    {
        Schema::table('house_ingredients', function (Blueprint $table) {
            // A percentage, as the export writes it: 57 is 57%. Null is
            // unknown, not zero -- every non-alcoholic ingredient is exported
            // as 0, so a null here is an alcoholic bottle of unknown strength.
            $table->decimal('abv', 4, 1)->nullable()->after('ingredient_type');
        });

        Schema::table('house_cocktails', function (Blueprint $table) {
            // One serving of the main spec, after dilution. Null when the site
            // could not measure the drink at all, which is a different fact
            // from a drink that measured at 0%.
            $table->decimal('abv', 4, 1)->nullable();
            $table->decimal('shots', 4, 1)->nullable();
            $table->decimal('volume_oz', 5, 1)->nullable();

            // The caveats travel with the figures, or Sasha states a ceiling as
            // a fact. Null when the site raised none.
            $table->json('strength_caveats')->nullable();

            $table->index('abv');
        });
    }

    public function down(): void
    {
        Schema::table('house_cocktails', function (Blueprint $table) {
            $table->dropIndex(['abv']);
            $table->dropColumn(['abv', 'shots', 'volume_oz', 'strength_caveats']);
        });

        Schema::table('house_ingredients', function (Blueprint $table) {
            $table->dropColumn('abv');
        });
    }
};

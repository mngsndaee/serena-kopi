
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            if (!Schema::hasColumn('menus', 'price_hot')) {
                $table->unsignedInteger('price_hot')->nullable();
            }

            if (!Schema::hasColumn('menus', 'price_cold')) {
                $table->unsignedInteger('price_cold')->nullable();
            }

            if (!Schema::hasColumn('menus', 'description')) {
                $table->text('description')->nullable();
            }

            if (!Schema::hasColumn('menus', 'is_recommended')) {
                $table->boolean('is_recommended')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('menus', function (Blueprint $table) {
            $columns = [
                'price_hot',
                'price_cold',
                'description',
                'is_recommended',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('menus', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

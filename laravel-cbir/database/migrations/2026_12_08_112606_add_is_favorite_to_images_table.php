public function up(): void
{
    Schema::table('images', function (Blueprint $table) {
        $table->boolean('is_favorite')->default(false);
    });
}

public function down(): void
{
    Schema::table('images', function (Blueprint $table) {
        $table->dropColumn('is_favorite');
    });
}
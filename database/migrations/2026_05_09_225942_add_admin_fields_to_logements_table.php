// database/migrations/xxxx_add_admin_fields_to_logements_table.php
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('logements', function (Blueprint $table) {
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('disponible');
            $table->boolean('is_featured')->default(false)->after('status');
            $table->text('rejection_reason')->nullable()->after('is_featured');
        });
    }

    public function down(): void
    {
        Schema::table('logements', function (Blueprint $table) {
            $table->dropColumn(['status', 'is_featured', 'rejection_reason']);
        });
    }
};
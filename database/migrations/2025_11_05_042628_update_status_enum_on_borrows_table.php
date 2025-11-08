use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE borrows 
            MODIFY status ENUM('Dipinjam', 'Dikembalikan', 'Terlambat') 
            NOT NULL DEFAULT 'Dipinjam'
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE borrows 
            MODIFY status ENUM('borrowed', 'returned', 'overdue') 
            NOT NULL DEFAULT 'borrowed'
        ");
    }
};

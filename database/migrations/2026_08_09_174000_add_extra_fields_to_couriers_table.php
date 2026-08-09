<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        // No-op: couriers table already contains all required columns.
    }

    public function down(): void
    {
        // No-op
    }
};

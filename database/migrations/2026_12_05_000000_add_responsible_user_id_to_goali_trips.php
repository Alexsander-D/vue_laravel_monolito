<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('goali_trips', function (Blueprint $table) {
            $table->foreignId('responsible_user_id')
                ->nullable()
                ->after('responsible')
                ->constrained('users')
                ->nullOnDelete();
        });

        DB::table('goali_trips')
            ->select(['id', 'responsible', 'user_id', 'driver_id'])
            ->whereNotNull('responsible')
            ->orderBy('id')
            ->chunkById(100, function ($trips): void {
                foreach ($trips as $trip) {
                    $userIds = DB::table('users')
                        ->where('name', $trip->responsible)
                        ->limit(2)
                        ->pluck('id');

                    if ($userIds->count() === 1) {
                        DB::table('goali_trips')
                            ->where('id', $trip->id)
                            ->update(['responsible_user_id' => $userIds->first()]);
                    } elseif ($trip->user_id && (int) $trip->user_id !== (int) $trip->driver_id) {
                        DB::table('goali_trips')
                            ->where('id', $trip->id)
                            ->update(['responsible_user_id' => $trip->user_id]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('goali_trips', function (Blueprint $table) {
            $table->dropForeign(['responsible_user_id']);
            $table->dropColumn('responsible_user_id');
        });
    }
};

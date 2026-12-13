<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('api_keys')
            ->select(['id', 'key'])
            ->orderBy('id')
            ->chunkById(100, function ($apiKeys): void {
                foreach ($apiKeys as $apiKey) {
                    if (str_starts_with($apiKey->key, 'sha256:')) {
                        continue;
                    }

                    DB::table('api_keys')
                        ->where('id', $apiKey->id)
                        ->update(['key' => 'sha256:'.hash('sha256', $apiKey->key)]);
                }
            });
    }

    public function down(): void
    {
        throw new LogicException('Hashed API keys cannot be restored to plaintext.');
    }
};

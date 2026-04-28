<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        // Generate and set passwords for clients missing generated_password
        $clients = DB::table('clients')->whereNull('generated_password')->get(['id']);
        foreach ($clients as $client) {
            $plain = bin2hex(random_bytes(4)) . '-' . bin2hex(random_bytes(4));
            DB::table('clients')
                ->where('id', $client->id)
                ->update([
                    'password' => Hash::make($plain),
                    'generated_password' => $plain,
                ]);
        }
    }

    public function down(): void
    {
        // No-op: we cannot recover old passwords; leave as-is
    }
};



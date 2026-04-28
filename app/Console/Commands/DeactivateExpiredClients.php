<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Client;

class DeactivateExpiredClients extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clients:deactivate-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Automatically deactivate clients whose subscription has expired';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredClients = Client::where('status', 'active')
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        $count = 0;
        foreach ($expiredClients as $client) {
            $client->update(['status' => 'inactive']);
            $count++;
            $this->info("Deactivated client: {$client->name} (ID: {$client->id})");
        }

        if ($count > 0) {
            $this->info("Successfully deactivated {$count} expired clients.");
        } else {
            $this->info("No expired clients found.");
        }

        return Command::SUCCESS;
    }
}
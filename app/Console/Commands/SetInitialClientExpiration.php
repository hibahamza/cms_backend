<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Client;

class SetInitialClientExpiration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'clients:set-initial-expiration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set initial expiration date (365 days from now) for clients without expiration date';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $clientsWithoutExpiration = Client::whereNull('expires_at')->get();

        $count = 0;
        foreach ($clientsWithoutExpiration as $client) {
            $client->setInitialExpiration();
            $count++;
            $this->info("Set expiration for client: {$client->name} (ID: {$client->id})");
        }

        if ($count > 0) {
            $this->info("Successfully set initial expiration for {$count} clients.");
        } else {
            $this->info("No clients found without expiration dates.");
        }

        return Command::SUCCESS;
    }
}
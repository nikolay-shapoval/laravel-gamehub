<?php

declare(strict_types=1);

namespace Gamebetr\Gamehub\Commands;

use DBD\GlobalAuth\Traits\Commands\SearchesForDomain;
use Gamebetr\Gamehub\Models\GamehubOperator;
use Illuminate\Console\Command;

class AddOperator extends Command
{
    use SearchesForDomain;

    /**
     * @var string
     */
    protected $signature = 'gamehub:add-operator';

    /**
     * @var string
     */
    protected $description = 'Add a new Gamehub operator.';

    /**
     * @return int
     */
    public function handle()
    {
        $gamehubOperator = new GamehubOperator();
        $domain = $this->findDomain();

        $gamehubOperator->domain_id = $domain->id;

        $gamehubOperator->environment = $this->choice('Select an environment', ['development', 'production']);
        if (! $gamehubOperator->environment) {
            $this->error('Environment is required!');

            return self::INVALID;
        }

        $gamehubOperator->secret_key = $this->ask('Enter Secret Key');
        if (! $gamehubOperator->secret_key) {
            $this->error('Secret Key is required!');

            return self::INVALID;
        }

        $gamehubOperator->salt = $this->ask('Enter Salt');
        if (! $gamehubOperator->salt) {
            $this->error('Salt is required!');

            return self::INVALID;
        }

        $this->table([], [
            ['domain_id', $gamehubOperator->domain_id],
            ['environment', $gamehubOperator->environment],
            ['secret_key', $gamehubOperator->secret_key],
            ['salt', $gamehubOperator->salt],
        ]);

        if (! $this->confirm('Are you sure you want to create this operator?')) {
            $this->error('Cancelled');

            return self::FAILURE;
        }
        $gamehubOperator->save();
        $this->info('Operator is created');

        return self::SUCCESS;
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Controllers\FrontendController;
use Illuminate\Http\Request;

class TestProductApi extends Command
{
    protected $signature = 'test:api {id}';
    protected $description = 'Test Product API';

    public function handle()
    {
        $ctrl = new FrontendController();
        $request = new Request();
        try {
            $resp = $ctrl->product($request, $this->argument('id'));
            $this->info(json_encode($resp->getData(), JSON_PRETTY_PRINT));
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            $this->error($e->getTraceAsString());
        }
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class GetProductUrl extends Command
{
    protected $signature = 'product:url';
    protected $description = 'Get the URL of the latest product';

    public function handle()
    {
        $p = Product::with('category')->latest()->first();
        if ($p) {
            $catSlug = $p->category ? $p->category->slug : 'all';
            $this->info("http://localhost:3000/{$catSlug}/product/{$p->id}");
        } else {
            $this->error("No products found.");
        }
    }
}

<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use App\Models\Event;
use App\Mail\PeringatanDataLama;

#[Signature('app:bersihkan-acara-lama')]
#[Description('Command description')]
class BersihkanAcaraLama extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $acaraLama = Event::where('created_at', '<', now()->subYears(2))->get();

        foreach ($acaraLama as $acara) {
            Mail::to('adistaseptyapkbp@gmail.com')->send(new PeringatanDataLama($acara));
        }
    }
}

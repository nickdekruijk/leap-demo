<?php

namespace App\Providers;

use App\Listeners\RecordDemoChange;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Mail\Markdown;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // The schedule mutex must survive demo:reset wiping the database
        // cache store mid-run, so keep it in the file store
        $this->app->resolving(Schedule::class, fn (Schedule $schedule) => $schedule->useCache('file'));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Escape Markdown in what {{ }} writes into a Markdown mail, so a name typed into a
        // form cannot become a link in a mail sent as this site.
        Markdown::withSecuredEncoding();

        Event::listen(['eloquent.saved: *', 'eloquent.deleted: *'], RecordDemoChange::class);
    }
}

<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Manuscript;
use App\Models\ManuscriptAssignment;
use App\Models\ManuscriptAuthor;
use App\Models\ManuscriptFile;
use App\Models\ManuscriptKeyword;
use App\Models\ManuscriptNote;
use App\Models\ManuscriptReview;
use App\Models\Notification;
use App\Models\Setting;
use App\Models\User;
use App\Observers\ActivityLogObserver;
use App\Repositories\Contracts\ManuscriptRepositoryInterface;
use App\Repositories\ManuscriptRepository;
use App\Services\ManuscriptService;
use App\Services\NotificationService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ManuscriptRepositoryInterface::class, ManuscriptRepository::class);

        $this->app->singleton(NotificationService::class, function ($app) {
            return new NotificationService();
        });

        $this->app->singleton(ManuscriptService::class, function ($app) {
            return new ManuscriptService(
                $app->make(ManuscriptRepositoryInterface::class),
                $app->make(NotificationService::class)
            );
        });
    }

    public function boot(): void
    {
        // Register Activity Log Observer for all models
        User::observe(ActivityLogObserver::class);
        Category::observe(ActivityLogObserver::class);
        Manuscript::observe(ActivityLogObserver::class);
        ManuscriptAuthor::observe(ActivityLogObserver::class);
        ManuscriptKeyword::observe(ActivityLogObserver::class);
        ManuscriptFile::observe(ActivityLogObserver::class);
        ManuscriptReview::observe(ActivityLogObserver::class);
        ManuscriptNote::observe(ActivityLogObserver::class);
        ManuscriptAssignment::observe(ActivityLogObserver::class);
        Notification::observe(ActivityLogObserver::class);
        Setting::observe(ActivityLogObserver::class);
    }
}

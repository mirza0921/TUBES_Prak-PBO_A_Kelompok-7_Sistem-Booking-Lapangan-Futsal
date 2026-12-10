<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use App\Repositories\Contracts\BookingRepositoryInterface;
use App\Repositories\Eloquent\EloquentBookingRepository;
use App\Repositories\Eloquent\CachedBookingRepository;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {
        $this->app->bind(BookingRepositoryInterface::class, function ($app) {
            $eloquent = $app->make(EloquentBookingRepository::class);
            return $app->make(CachedBookingRepository::class, ['inner'=>$eloquent]);
        });
    }
    public function boot(): void {}
}

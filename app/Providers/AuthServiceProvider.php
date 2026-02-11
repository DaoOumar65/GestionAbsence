<?php

namespace App\Providers;

use App\Models\LeaveRequest;
use App\Models\Demandes;
use App\Policies\LeaveRequestPolicy;
use App\Policies\DemandesPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        LeaveRequest::class => LeaveRequestPolicy::class,
        Demandes::class => DemandesPolicy::class,
    ];

    public function boot(): void
    {
        //
    }
}

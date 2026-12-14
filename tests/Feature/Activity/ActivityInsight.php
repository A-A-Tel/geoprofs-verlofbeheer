<?php

namespace Tests\Feature\Activity;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia;
use Tests\TestCase;

class ActivityInsight extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_access_activity_index(): void
    {
        $administrator = User::factory()->administrator()->create();

        $this->actingAs($administrator)
            ->get(route('activities.index'))
            ->assertOk()
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('activity/index')
                ->has('activities')
            );
    }

    public function test_non_administrator_is_redirected_to_dashboard(): void
    {
        $user = User::factory()->employee()->create();

        $this->actingAs($user)
            ->get(route('activities.index'))
            ->assertRedirect(route('dashboard'));
    }

    public function test_activity_index_returns_latest_activities_paginated(): void
    {
        $administrator = User::factory()->administrator()->create();

        $this->actingAs($administrator)
            ->get(route('activities.index'))
            ->assertInertia(fn (AssertableInertia $page) => $page
                ->component('activity/index')
                ->has('activities.data', 10)
                ->where('activities.per_page', 10)
                ->where('activities.total', 13)
            );
    }
}

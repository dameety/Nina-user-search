<?php

use App\Models\Address;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'scout.driver' => 'typesense',
        'scout.prefix' => 'test_',
    ]);
});

function createUsersAndReindex(int $count = 1, array $userAttributes = [], array $addressAttributes = [])
{
    $users = User::factory()
        ->count($count)
        ->has(Address::factory()->state($addressAttributes))
        ->create($userAttributes);

    Artisan::call('scout:flush', ['model' => User::class]);
    Artisan::call('scout:import', ['model' => User::class]);

    return $users;
}

it('returns empty response for short queries', function () {
    $this->getJson(route('users.search', ['q' => 'a']))
        ->assertOk()
        ->assertExactJson([
            'data' => [],
            'facet_counts' => [],
        ])
        ->assertJsonCount(0, 'data');
});

it('returns stable json structure for valid search', function () {
    createUsersAndReindex(10);

    $this->getJson(route('users.search', ['q' => 'user']))
        ->assertOk()
        ->assertJsonStructure([
            'data',
            'facet_counts',
        ]);
});

it('returns a list of users when available', function () {
    createUsersAndReindex(10);

    $this->getJson(route('users.search', ['q' => 'user']))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'first_name', 'last_name', 'email'],
            ],
        ]);
});

it('includes highlights in the search results', function () {
    createUsersAndReindex(1);

    $this->getJson(route('users.search', ['q' => 'user']))
        ->assertOk()
        ->assertJsonStructure([
            'data' => [
                '*' => ['highlights'],
            ],
        ]);
});

it('returns facet counts when no filter is applied', function () {
    createUsersAndReindex(5, [], ['country' => 'United States']);
    createUsersAndReindex(3, [], ['country' => 'Canada']);

    $this->getJson(route('users.search', ['q' => 'user']))
        ->assertOk()
        ->assertJsonStructure([
            'facet_counts' => [
                '*' => ['field_name', 'counts'],
            ],
        ]);
});

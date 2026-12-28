<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected function setUpTraits()
    {
        $uses = array_flip(class_uses_recursive(static::class));

        if (!isset($uses[RefreshDatabase::class])) {
            if (!Schema::hasTable('users')) {
                Artisan::call('migrate', ['--force' => true]);
            }
            if (User::count() === 0) {
                $this->seed();
            }
        }

        return parent::setUpTraits();
    }
}

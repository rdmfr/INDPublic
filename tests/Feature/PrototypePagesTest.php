<?php

namespace Tests\Feature;

use Tests\TestCase;

class PrototypePagesTest extends TestCase
{
    public function test_prototype_pages_are_reachable(): void
    {
        $this->get('/')->assertOk();
        $this->get('/dashboard')->assertOk();
        $this->get('/map')->assertOk();
        $this->get('/reports')->assertOk();
        $this->get('/reports/rep-urban-flood-001')->assertOk();
        $this->get('/regional-analytics')->assertOk();
        $this->get('/issues')->assertOk();
        $this->get('/issues/iss-road-001')->assertOk();
    }
}


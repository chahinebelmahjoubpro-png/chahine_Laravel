<?php

namespace Tests\Feature\Etudiant;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BasicTest extends TestCase
{
    use RefreshDatabase;

    public function test_accueil_est_accessible(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_contact_est_accessible(): void
    {
        $this->get('/contact')->assertOk();
    }
}

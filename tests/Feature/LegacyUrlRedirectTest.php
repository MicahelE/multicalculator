<?php

namespace Tests\Feature;

use Tests\TestCase;

class LegacyUrlRedirectTest extends TestCase
{
    /** Spam-era ?p=XXXXX URLs must be 410 Gone, not merged into the homepage. */
    public function test_legacy_spam_query_is_gone(): void
    {
        $this->get('/?p=971143')->assertStatus(410);
        $this->get('/tip?p=5')->assertStatus(410);
    }

    /** The redirect middleware must not interfere with normal calculator routes. */
    public function test_commission_page_still_loads_normally(): void
    {
        $this->get('/commission')->assertStatus(200);
    }
}

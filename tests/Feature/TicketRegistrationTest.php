<?php

namespace Tests\Feature;

use Tests\TestCase;

class TicketRegistrationTest extends TestCase
{
    public function test_home_page_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('READY TO BE');
        $response->assertDontSee('Payment Method');
    }

    public function test_admin_page_loads_successfully(): void
    {
        $response = $this->get('/admin');

        $response->assertStatus(200);
        $response->assertSee('Ticket Admin');
    }
}

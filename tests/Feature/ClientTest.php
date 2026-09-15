<?php

namespace Tests\Feature;

use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test redirection from root to clients index.
     */
    public function test_root_redirects_to_clients_index(): void
    {
        $response = $this->get('/');
        $response->assertRedirect(route('clients.index'));
    }

    /**
     * Test client list displays empty state message when no clients exist.
     */
    public function test_index_displays_empty_state(): void
    {
        $response = $this->get(route('clients.index'));
        $response->assertStatus(200);
        $response->assertSee('No hay clientes registrados');
    }

    /**
     * Test client creation form displays correctly.
     */
    public function test_create_form_displays(): void
    {
        $response = $this->get(route('clients.create'));
        $response->assertStatus(200);
        $response->assertSee('Registrar Nuevo Cliente');
    }

    /**
     * Test a client can be created successfully.
     */
    public function test_can_create_client(): void
    {
        $clientData = [
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '1234567890',
            'address' => '123 Test Street, City',
        ];

        $response = $this->post(route('clients.store'), $clientData);
        
        $response->assertRedirect(route('clients.index'));
        $response->assertSessionHas('success', 'Cliente creado correctamente.');
        
        $this->assertDatabaseHas('clients', $clientData);
    }

    /**
     * Test validation prevents empty fields and invalid emails.
     */
    public function test_create_validation_rules(): void
    {
        // 1. Empty fields validation
        $response = $this->post(route('clients.store'), [
            'name' => '',
            'email' => '',
            'phone' => '',
            'address' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'address']);
        
        // 2. Invalid email validation
        $response = $this->post(route('clients.store'), [
            'name' => 'John Doe',
            'email' => 'invalid-email-format',
            'phone' => '1234567890',
            'address' => '123 Test Street, City',
        ]);

        $response->assertSessionHasErrors(['email']);
        
        // 3. Duplicate email validation
        Client::create([
            'name' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'phone' => '0987654321',
            'address' => '456 Another St',
        ]);

        $response = $this->post(route('clients.store'), [
            'name' => 'John Doe',
            'email' => 'jane.smith@example.com',
            'phone' => '1234567890',
            'address' => '123 Test St',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    /**
     * Test client detail page.
     */
    public function test_can_view_client_details(): void
    {
        $client = Client::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '1234567890',
            'address' => '123 Test Street, City',
        ]);

        $response = $this->get(route('clients.show', $client->id));
        
        $response->assertStatus(200);
        $response->assertSee('John Doe');
        $response->assertSee('john.doe@example.com');
        $response->assertSee('1234567890');
    }

    /**
     * Test client update page and action.
     */
    public function test_can_update_client(): void
    {
        $client = Client::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '1234567890',
            'address' => '123 Test Street, City',
        ]);

        $response = $this->get(route('clients.edit', $client->id));
        $response->assertStatus(200);

        $updatedData = [
            'name' => 'John Updated',
            'email' => 'john.updated@example.com',
            'phone' => '9876543210',
            'address' => '456 Updated St',
        ];

        $response = $this->put(route('clients.update', $client->id), $updatedData);
        
        $response->assertRedirect(route('clients.index'));
        $response->assertSessionHas('success', 'Cliente actualizado correctamente.');
        
        $this->assertDatabaseHas('clients', $updatedData);
    }

    /**
     * Test client deletion.
     */
    public function test_can_delete_client(): void
    {
        $client = Client::create([
            'name' => 'John Doe',
            'email' => 'john.doe@example.com',
            'phone' => '1234567890',
            'address' => '123 Test Street, City',
        ]);

        $response = $this->delete(route('clients.destroy', $client->id));
        
        $response->assertRedirect(route('clients.index'));
        $response->assertSessionHas('success', 'Cliente eliminado correctamente.');
        
        $this->assertDatabaseMissing('clients', [
            'id' => $client->id,
        ]);
    }
}

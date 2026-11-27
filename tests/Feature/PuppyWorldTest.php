<?php

namespace Tests\Feature;

use App\Http\Controllers\PageController;
use App\Models\Enquiry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PuppyWorldTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_five_pages_render_successfully(): void
    {
        $routes = [
            '/' => 'Where Every Paw Deserves a',
            '/about' => 'Built on Patience, Affection',
            '/services' => 'Thoughtful Services for',
            '/gallery' => 'Real Companions,',
            '/contact' => 'We Would Love to Welcome',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee($expectedText, false);
            $response->assertSee('+91 9711441767', false);
            $response->assertSee('6/12 Subhash Nagar', false);
        }
    }

    public function test_services_page_lists_all_six_services(): void
    {
        $response = $this->get('/services');
        $response->assertStatus(200);

        foreach (PageController::businessData()['services'] as $service) {
            $response->assertSee($service['title']);
        }
    }

    public function test_all_referenced_images_exist_in_public_assets(): void
    {
        $data = PageController::businessData();

        $this->assertFileExists(public_path('assets/images/logo.png'));

        foreach ($data['services'] as $service) {
            $this->assertFileExists(public_path($service['image']));
        }

        foreach ($data['gallery'] as $item) {
            $this->assertFileExists(public_path($item['image']));
        }
    }

    public function test_contact_form_validation_errors(): void
    {
        $response = $this->post('/contact', [
            'customer_name' => '',
            'phone_number' => 'abc',
            'service_interested_in' => 'Invalid Service',
            'message' => '',
        ]);

        $response->assertSessionHasErrors([
            'customer_name',
            'phone_number',
            'service_interested_in',
            'message',
        ]);
    }

    public function test_contact_form_stores_enquiry_in_database(): void
    {
        $response = $this->post('/contact', [
            'customer_name' => 'Rohan Sharma',
            'phone_number' => '+91 9811122233',
            'email' => 'rohan@example.com',
            'pet_name' => 'Coco',
            'service_interested_in' => 'Pet Bathing',
            'message' => 'Looking to book a bath session for my Golden Retriever puppy.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('enquiries', [
            'customer_name' => 'Rohan Sharma',
            'phone_number' => '+91 9811122233',
            'pet_name' => 'Coco',
            'service_interested_in' => 'Pet Bathing',
        ]);

        $this->assertSame(1, Enquiry::count());
    }
}

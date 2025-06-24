<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Http\UploadedFile;


class PartnerVerificationTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */
    public function testStep1()
    {
        // Mock a user and partner
        $user = factory(User::class)->create();
        $partner = factory(Partner::class)->create(['user_id' => $user->id]);
    
        $response = $this->actingAs($user)->postJson('/partner-verification', [
            'step' => 1,
            'category_id' => 2, // Change this based on what you want to test
        ]);
    
        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                 ]);
    }
    
    public function testStep2SelfService()
    {
        $user = factory(User::class)->create();
        $partner = factory(Partner::class)->create(['user_id' => $user->id]);
    
        $response = $this->actingAs($user)->postJson('/partner-verification', [
            'step' => 2,
            'account_type' => 'mobile', // Change to 'saloon' or 'both' for different tests
        ]);
    
        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                 ]);
    
        $partner = $partner->fresh();
        $this->assertEquals(1, $partner->is_self_service_provider);  // Verify the database changes
    }
    
    public function testStep3AddressCreation()
    {
        $user = factory(User::class)->create();
        $partner = factory(Partner::class)->create(['user_id' => $user->id]);
    
        $response = $this->actingAs($user)->postJson('/partner-verification', [
            'step' => 3,
            'address' => '123 Test St',
            'latitude' => 12.34,
            'longitude' => 56.78,
        ]);
    
        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                 ]);
    
        $this->assertDatabaseHas('addresses', [
            'name' => '123 Test St',
            'latitude' => 12.34,
            'longitude' => 56.78,
        ]);
    }

public function testStep10PriceListUpload()
{
    $user = factory(User::class)->create();
    $partner = factory(Partner::class)->create(['user_id' => $user->id]);

    $response = $this->actingAs($user)->postJson('/partner-verification', [
        'step' => 10,
        'price_list' => UploadedFile::fake()->image('price_list.jpg'),
    ]);

    $response->assertStatus(200)
             ->assertJson([
                 'success' => true,
             ]);

    $this->assertDatabaseHas('partners', [
        'price_list' => 'uploads/price_list/price_list.jpg', // Make sure this matches the file path
    ]);
}

    
}

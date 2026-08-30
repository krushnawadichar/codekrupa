<?php

namespace Tests\Feature;

use App\Models\Blog;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebsiteFeatureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_home_page_displays_updated_phone_number_and_connect_us_button(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('8767152209');
        $response->assertSee('Connect Us');
        $response->assertSee('Blogs');
        $response->assertDontSee('Call Now');
    }

    public function test_services_page_can_be_rendered(): void
    {
        $response = $this->get('/services');

        $response->assertStatus(200);
        $response->assertSee('Engineering Services');
        $response->assertSee('Custom Software Development');
        $response->assertSee('Enterprise ERP Development');
        $response->assertSee('8767152209');
    }

    public function test_portfolio_page_can_be_rendered(): void
    {
        $response = $this->get('/portfolio');

        $response->assertStatus(200);
        $response->assertSee('Digital Case Studies');
        $response->assertSee('FinCore Enterprise Cloud');
        $response->assertSee('8767152209');
    }

    public function test_about_page_can_be_rendered(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('About CodeKrupa Technologies');
        $response->assertSee('Nagpur');
        $response->assertSee('8767152209');
    }

    public function test_contact_page_can_be_rendered(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('Contact Our');
        $response->assertSee('Send Us a Project Message');
        $response->assertSee('8767152209');
    }

    public function test_inquiry_form_submission_saves_to_database(): void
    {
        $response = $this->post('/inquiries', [
            'name' => 'Amit Verma',
            'email' => 'amit@example.com',
            'phone' => '8767152209',
            'company' => 'Verma Enterprises',
            'message' => 'Need custom ERP software for warehouse management.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('inquiries', [
            'name' => 'Amit Verma',
            'email' => 'amit@example.com',
            'phone' => '8767152209',
            'status' => 'new',
        ]);
    }

    public function test_public_blogs_page_can_be_rendered(): void
    {
        $response = $this->get('/blogs');

        $response->assertStatus(200);
        $response->assertSee('Tech Insights');
        $response->assertSee('Why Custom Software is Essential');
    }

    public function test_single_blog_page_can_be_rendered(): void
    {
        $blog = Blog::published()->first();

        $response = $this->get('/blogs/' . $blog->slug);

        $response->assertStatus(200);
        $response->assertSee($blog->title);
        $response->assertSee('Connect Us');
        $response->assertSee('8767152209');
    }

    public function test_admin_dashboard_requires_authentication(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect('/login');
    }

    public function test_admin_can_view_inquiries_and_update_status(): void
    {
        $admin = User::first();
        $inquiry = Inquiry::first();

        $response = $this->actingAs($admin)->get('/admin/inquiries');
        $response->assertStatus(200);
        $response->assertSee($inquiry->name);

        $patchResponse = $this->actingAs($admin)->patch("/admin/inquiries/{$inquiry->id}/status", [
            'status' => 'contacted',
        ]);

        $patchResponse->assertRedirect();
        $this->assertDatabaseHas('inquiries', [
            'id' => $inquiry->id,
            'status' => 'contacted',
        ]);
    }

    public function test_admin_can_create_edit_and_delete_blog(): void
    {
        Storage::fake('public');
        $admin = User::first();

        // 1. Create blog
        $file = UploadedFile::fake()->image('test_blog.jpg');
        $storeResponse = $this->actingAs($admin)->post('/admin/blogs', [
            'title' => 'AI Powered Cloud ERP',
            'category' => 'Cloud & AI',
            'excerpt' => 'How AI is revolutionizing business workflows.',
            'content' => 'Full detailed article content about AI-powered Cloud ERP architectures.',
            'status' => 'published',
            'featured_image' => $file,
        ]);

        $storeResponse->assertRedirect('/admin/blogs');
        $this->assertDatabaseHas('blogs', [
            'title' => 'AI Powered Cloud ERP',
            'slug' => 'ai-powered-cloud-erp',
            'category' => 'Cloud & AI',
        ]);

        $createdBlog = Blog::where('slug', 'ai-powered-cloud-erp')->first();

        // 2. Edit blog
        $updateResponse = $this->actingAs($admin)->put("/admin/blogs/{$createdBlog->id}", [
            'title' => 'AI Powered Cloud ERP - Updated',
            'category' => 'Enterprise Solutions',
            'excerpt' => 'Updated excerpt content.',
            'content' => 'Updated full article content.',
            'status' => 'published',
        ]);

        $updateResponse->assertRedirect('/admin/blogs');
        $this->assertDatabaseHas('blogs', [
            'id' => $createdBlog->id,
            'title' => 'AI Powered Cloud ERP - Updated',
        ]);

        // 3. Delete blog
        $deleteResponse = $this->actingAs($admin)->delete("/admin/blogs/{$createdBlog->id}");
        $deleteResponse->assertRedirect('/admin/blogs');
        $this->assertDatabaseMissing('blogs', [
            'id' => $createdBlog->id,
        ]);
    }
}

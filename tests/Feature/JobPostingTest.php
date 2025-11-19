<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Job;

class JobPostingTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function authenticated_user_can_access_job_creation_form()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/jobs/create');

        $response->assertStatus(200);
        $response->assertViewIs('jobs.create');
    }

    /** @test */
    public function guest_cannot_access_job_creation_form()
    {
        $response = $this->get('/jobs/create');

        $response->assertRedirect('/login');
    }

    /** @test */
    public function user_can_post_a_job_with_valid_data()
    {
        $user = User::factory()->create();

        $jobData = [
            'title' => 'Laravel Developer Needed',
            'description' => 'We need an experienced Laravel developer for our project.',
            'budget' => 1500.00,
            'category' => 'Web Development'
        ];

        $response = $this->actingAs($user)->post('/jobs', $jobData);

        $response->assertRedirect('/my-jobs');
        $response->assertSessionHas('success', 'Job posted successfully!');

        $this->assertDatabaseHas('jobs', [
            'user_id' => $user->id,
            'title' => 'Laravel Developer Needed',
            'description' => 'We need an experienced Laravel developer for our project.',
            'budget' => 1500.00,
            'category' => 'Web Development'
        ]);
    }

    /** @test */
    public function user_cannot_post_job_with_invalid_data()
    {
        $user = User::factory()->create();

        $invalidJobData = [
            'title' => '', // Required field empty
            'description' => str_repeat('a', 1001), // Too long
            'budget' => -100, // Negative budget
            'category' => str_repeat('a', 101) // Too long
        ];

        $response = $this->actingAs($user)->post('/jobs', $invalidJobData);

        $response->assertSessionHasErrors(['title', 'description', 'budget', 'category']);
        $this->assertDatabaseMissing('jobs', ['user_id' => $user->id]);
    }

    /** @test */
    public function user_can_view_their_posted_jobs()
    {
        $user = User::factory()->create();
        $job = Job::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->get('/my-jobs');

        $response->assertStatus(200);
        $response->assertViewIs('jobs.my');
        $response->assertViewHas('jobs');
        $response->assertSee($job->title);
    }

    /** @test */
    public function user_sees_empty_state_when_no_jobs_posted()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/my-jobs');

        $response->assertStatus(200);
        $response->assertSee("You haven&#039;t posted any jobs yet.");
    }

    /** @test */
    public function job_creation_requires_authentication()
    {
        $jobData = [
            'title' => 'Test Job',
            'description' => 'Test Description',
            'budget' => 1000,
            'category' => 'Testing'
        ];

        $response = $this->post('/jobs', $jobData);

        $response->assertRedirect('/login');
        $this->assertDatabaseMissing('jobs', ['title' => 'Test Job']);
    }

    /** @test */
    public function job_budget_is_optional()
    {
        $user = User::factory()->create();

        $jobData = [
            'title' => 'Job Without Budget',
            'description' => 'This job has no budget specified.',
            'category' => 'General'
        ];

        $response = $this->actingAs($user)->post('/jobs', $jobData);

        $response->assertRedirect('/my-jobs');
        $this->assertDatabaseHas('jobs', [
            'user_id' => $user->id,
            'title' => 'Job Without Budget',
            'budget' => null
        ]);
    }
}

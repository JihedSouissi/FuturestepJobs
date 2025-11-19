<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Job;
use App\Models\User;

class JobTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function job_belongs_to_user()
    {
        $user = User::factory()->create();
        $job = Job::factory()->create(['user_id' => $user->id]);

        $this->assertInstanceOf(User::class, $job->user);
        $this->assertEquals($user->id, $job->user->id);
    }

    /** @test */
    public function job_has_correct_fillable_fields()
    {
        $job = new Job();

        $expectedFillable = ['user_id', 'title', 'description', 'budget', 'category'];

        $this->assertEquals($expectedFillable, $job->getFillable());
    }

    /** @test */
    public function job_can_be_created_with_valid_data()
    {
        $user = User::factory()->create();

        $jobData = [
            'user_id' => $user->id,
            'title' => 'Test Job Title',
            'description' => 'Test job description',
            'budget' => 1000.50,
            'category' => 'Web Development'
        ];

        $job = Job::create($jobData);

        $this->assertInstanceOf(Job::class, $job);
        $this->assertEquals('Test Job Title', $job->title);
        $this->assertEquals('Test job description', $job->description);
        $this->assertEquals(1000.50, $job->budget);
        $this->assertEquals('Web Development', $job->category);
    }

    /** @test */
    public function job_budget_can_be_null()
    {
        $user = User::factory()->create();

        $job = Job::factory()->create([
            'user_id' => $user->id,
            'budget' => null
        ]);

        $this->assertNull($job->budget);
    }

    /** @test */
    public function job_category_can_be_null()
    {
        $user = User::factory()->create();

        $job = Job::factory()->create([
            'user_id' => $user->id,
            'category' => null
        ]);

        $this->assertNull($job->category);
    }

    /** @test */
    public function job_uses_correct_table_name()
    {
        $job = new Job();
        $this->assertEquals('jobs', $job->getTable());
    }

    /** @test */
    public function job_has_timestamps()
    {
        $user = User::factory()->create();
        $job = Job::factory()->create(['user_id' => $user->id]);

        $this->assertNotNull($job->created_at);
        $this->assertNotNull($job->updated_at);
    }

    /** @test */
    public function job_can_be_found_by_user()
    {
        $user = User::factory()->create();
        $job1 = Job::factory()->create(['user_id' => $user->id]);
        $job2 = Job::factory()->create(['user_id' => $user->id]);

        $userJobs = Job::where('user_id', $user->id)->get();

        $this->assertCount(2, $userJobs);
        $this->assertTrue($userJobs->contains('id', $job1->id));
        $this->assertTrue($userJobs->contains('id', $job2->id));
    }

    /** @test */
    public function job_casts_budget_to_decimal()
    {
        $user = User::factory()->create();

        // Test with integer budget
        $job1 = Job::factory()->create([
            'user_id' => $user->id,
            'budget' => 1000
        ]);

        $this->assertIsFloat($job1->budget);
        $this->assertEquals(1000.0, $job1->budget);

        // Test with string budget
        $job2 = Job::factory()->create([
            'user_id' => $user->id,
            'budget' => '1500.75'
        ]);

        $this->assertIsFloat($job2->budget);
        $this->assertEquals(1500.75, $job2->budget);
    }
}

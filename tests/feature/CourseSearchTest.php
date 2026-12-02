<?php

namespace Tests\Feature;

use App\Models\Course;
use Database\Seeders\CourseSearchSeeder;
use Database\Seeders\CourseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withSession(['login' => true, 'username' => 'Admin Test', 'role' => 'admin']);
    }

    private function seedSearchCourses(): void
    {
        $this->seed([CourseSeeder::class, CourseSearchSeeder::class]);
    }

    public function test_course_search_seed_provides_twenty_one_courses_with_mixed_statuses_idempotently(): void
    {
        $this->seedSearchCourses();

        $this->assertDatabaseCount('courses', 21);
        $this->assertDatabaseHas('courses', ['code' => 'WEB-016', 'status' => 'open']);
        $this->assertDatabaseHas('courses', ['code' => 'WEB-018', 'status' => 'closed']);
        $this->assertDatabaseHas('courses', ['code' => 'WEB-020', 'status' => 'draft']);

        $this->seed(CourseSearchSeeder::class);
        $this->assertDatabaseCount('courses', 21);
    }

    public function test_search_with_no_matches_shows_empty_state_without_error(): void
    {
        $this->seedSearchCourses();

        $this->get(route('courses.index', ['q' => 'tidak-ada-xyz-999']))
            ->assertOk()
            ->assertSee('Tidak ada kursus yang sesuai pencarian atau filter.')
            ->assertDontSee('Web Accessibility');
    }

    public function test_unique_code_search_returns_exactly_one_course(): void
    {
        $this->seedSearchCourses();

        $this->get(route('courses.index', ['q' => 'WEB-016']))
            ->assertOk()
            ->assertSee('Web Modern Dasar')
            ->assertDontSee('WEB-017')
            ->assertDontSee('pagination');
    }

    public function test_more_than_ten_courses_are_paginated_ten_per_page(): void
    {
        $this->seedSearchCourses();

        $response = $this->get(route('courses.index'))->assertOk();

        $this->assertSame(10, substr_count($response->getContent(), 'class="badge text-bg-'));
        $response->assertSee('Menampilkan 1 - 10 dari 21 kursus');
        $response->assertSee('page=2', false);
    }

    public function test_search_keyword_with_spaces_is_preserved_and_matches_name(): void
    {
        $this->seedSearchCourses();

        $this->get(route('courses.index', ['q' => 'Web Modern']))
            ->assertOk()
            ->assertSee('Web Modern Dasar')
            ->assertDontSee('JavaScript Interaktif')
            ->assertSee('value="Web Modern"', false);
    }

    public function test_status_filter_and_page_two_keep_search_and_filter_query_parameters(): void
    {
        $this->seedSearchCourses();

        $this->get(route('courses.index', ['q' => 'KRS', 'status' => 'open', 'page' => 2]))
            ->assertOk()
            ->assertSee('Web Dasar')
            ->assertDontSee('Analisis Data dengan SQL')
            ->assertSee('value="KRS"', false)
            ->assertSee('option value="open" selected', false)
            ->assertSee('q=KRS&amp;status=open&amp;page=1', false);
    }

    public function test_unknown_status_is_ignored_instead_of_filtering_all_results_away(): void
    {
        $this->seedSearchCourses();

        $this->get(route('courses.index', ['status' => 'unknown']))
            ->assertOk()
            ->assertSee('Menampilkan 1 - 10 dari 21 kursus');
    }

    public function test_get_search_form_and_partial_results_are_available_without_javascript(): void
    {
        $this->seedSearchCourses();

        $this->get(route('courses.index'))
            ->assertOk()
            ->assertSee('method="GET"', false)
            ->assertSee('name="q"', false)
            ->assertSee('name="status"', false)
            ->assertSee('Reset');

        $this->get(route('courses.index', ['q' => 'WEB-016']))
            ->assertOk()->assertSee('Web Modern Dasar');

        $this->get(route('courses.index', ['q' => 'WEB-016', 'partial' => 1]))
            ->assertOk()
            ->assertSee('id="course-results"', false)
            ->assertSee('Web Modern Dasar')
            ->assertDontSee('navbar-brand');
    }
}

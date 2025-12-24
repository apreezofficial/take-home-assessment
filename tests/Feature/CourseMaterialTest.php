<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\CourseMaterial;
use Illuminate\Support\Facades\Storage;

class CourseMaterialTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_upload_course_material()
    {
        Storage::fake('s3');

        $response = $this->post('/courses/1/materials/upload', [
            'file' => UploadedFile::fake()->create('lecture.mp4', 100, 'video/mp4'),
        ]);

        $response->assertStatus(201);
        Storage::disk('s3')->assertExists('1/courses/1/materials/lecture.mp4');
    }

    /** @test */
    public function it_validates_file_upload()
    {
        $response = $this->post('/courses/1/materials/upload', [
            'file' => UploadedFile::fake()->create('invalid_file.txt', 10, 'text/plain'),
        ]);

        $response->assertStatus(422);
        $this->assertEquals('The file must be a file of type: pdf, docx, pptx, mp4, zip.', $response->json('errors.file.0'));
    }

    /** @test */
    public function it_can_list_course_materials()
    {
        CourseMaterial::factory()->create(['course_id' => 1]);

        $response = $this->get('/courses/1/materials');

        $response->assertStatus(200);
        $response->assertJsonStructure([
            '*' => ['id', 'name', 'url'],
        ]);
    }

    /** @test */
    public function it_can_download_course_material()
    {
        $material = CourseMaterial::factory()->create(['course_id' => 1]);

        $response = $this->get('/materials/' . $material->id . '/download');

        $response->assertStatus(200);
        $this->assertEquals('application/octet-stream', $response->headers->get('Content-Type'));
    }

    /** @test */
    public function it_can_delete_course_material()
    {
        $material = CourseMaterial::factory()->create(['course_id' => 1]);

        $response = $this->delete('/materials/' . $material->id);

        $response->assertStatus(204);
        $this->assertDatabaseMissing('course_materials', ['id' => $material->id]);
    }
}
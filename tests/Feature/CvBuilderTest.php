<?php

namespace Tests\Feature;

use App\Services\CvSampleDataService;
use Tests\TestCase;

class CvBuilderTest extends TestCase
{
    public function test_builder_page_renders_successfully(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('CVForge');
        $response->assertSee('Download PDF');
    }

    public function test_sample_endpoint_returns_complete_cv_structure(): void
    {
        $response = $this->getJson('/cv/sample');

        $response->assertOk();
        $response->assertJsonStructure([
            'design' => ['template', 'accent_color', 'font'],
            'personal' => ['full_name', 'headline', 'email', 'phone', 'summary'],
            'experiences',
            'educations',
            'skills',
            'projects',
            'certifications',
            'languages',
        ]);
    }

    public function test_export_pdf_rejects_invalid_template_or_missing_name(): void
    {
        $response = $this->postJson('/cv/export-pdf', [
            'design' => [
                'template' => 'non-existent-template',
                'accent_color' => 'invalid-color',
                'font' => 'sans',
            ],
            'personal' => [
                'full_name' => '',
            ],
        ]);

        $response->assertUnprocessable();
        $response->assertJsonValidationErrors([
            'design.template',
            'design.accent_color',
            'personal.full_name',
        ]);
    }

    public function test_export_pdf_generates_valid_pdf_for_all_three_templates(): void
    {
        $sample = app(CvSampleDataService::class)->sample();

        foreach (['ats-classic', 'modern-two-column', 'minimalist-executive'] as $template) {
            $payload = $sample;
            $payload['design']['template'] = $template;

            $response = $this->postJson('/cv/export-pdf', $payload);

            $response->assertOk();
            $response->assertHeader('content-type', 'application/pdf');
            $this->assertStringStartsWith('%PDF-', $response->getContent());
        }
    }
}

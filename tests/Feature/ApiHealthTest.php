<?php
namespace Tests\Feature;
use Tests\TestCase;
class ApiHealthTest extends TestCase {
 public function test_fields_endpoint_returns_json(): void {
  $this->getJson('/api/v1/fields')->assertOk()->assertJsonStructure(['success','message','data']);
 }
}

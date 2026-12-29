<?php

namespace Midnite81\JsonParser\Tests;

use Midnite81\JsonParser\Exceptions\JsonException;
use Midnite81\JsonParser\JsonParse;
use PHPUnit\Framework\TestCase;

class JsonParseTest extends TestCase
{
    public function test_it_can_encode_valid_json(): void
    {
        $array = [
            'message' => 'hello world',
        ];

        $json = JsonParse::encode($array);

        $this->assertJson($json);
    }

    public function test_it_throws_an_error_when_encoding(): void
    {
        $this->expectException(JsonException::class);

        JsonParse::encode(['message' => INF]);
    }

    public function test_it_can_decode_valid_json_as_object(): void
    {
        $jsonString = '{"message":"Hello World"}';

        $decoded = JsonParse::decode($jsonString);

        $this->assertIsObject($decoded);
        $this->assertObjectHasProperty('message', $decoded);
    }

    public function test_it_can_decode_valid_json_as_array(): void
    {
        $jsonString = '{"message":"Hello World"}';

        $decoded = JsonParse::decode($jsonString, true);

        $this->assertIsArray($decoded);
        $this->assertArrayHasKey('message', $decoded);
    }

    public function test_it_can_pretify_json(): void
    {
        $jsonString = '{"message":"Hello World"}';

        $result = JsonParse::decodePretty($jsonString);

        $expected = "{\n    \"message\": \"Hello World\"\n}";

        $this->assertIsString($result);
        $this->assertEquals($expected, $result);
    }

    public function test_it_can_throw_generic_error_on_decode(): void
    {
        $this->expectException(JsonException::class);

        $jsonString = '{"message":"Hello ';

        JsonParse::decode($jsonString, true);
    }
}

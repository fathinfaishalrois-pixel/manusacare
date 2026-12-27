<?php

namespace Tests\Unit;

use App\Support\IdentityInput;
use PHPUnit\Framework\TestCase;

class IdentityInputTest extends TestCase
{
    public function test_empty_phone_values_normalize_to_null(): void
    {
        $this->assertNull(IdentityInput::normalizePhone(null));
        $this->assertNull(IdentityInput::normalizePhone(''));
        $this->assertNull(IdentityInput::normalizePhone(" \t "));
    }

    public function test_local_phone_number_keeps_indonesian_zero_prefix(): void
    {
        $this->assertSame('081234567890', IdentityInput::normalizePhone('0812 3456-7890'));
    }

    public function test_plus_sixty_two_phone_prefix_normalizes_to_zero(): void
    {
        $this->assertSame('081234567890', IdentityInput::normalizePhone('+62 812-3456-7890'));
    }

    public function test_sixty_two_phone_prefix_without_plus_normalizes_to_zero(): void
    {
        $this->assertSame('081234567890', IdentityInput::normalizePhone('62 812-3456-7890'));
    }

    public function test_eight_prefixed_phone_number_gets_a_leading_zero(): void
    {
        $this->assertSame('081234567890', IdentityInput::normalizePhone('81234567890'));
    }
}

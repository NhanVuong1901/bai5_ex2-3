<?php

use PHPUnit\Framework\TestCase;
require_once __DIR__ . '/../src/Calculator.php';

class CalculatorTest extends TestCase
{
    private $calc;

    protected function setUp(): void {
        $this->calc = new Calculator();
    }

    /* ---------- ADD TESTS (10) ---------- */
    public function testAddPositiveNumbers() {
        $this->assertEquals(8, $this->calc->add(5, 3));
    }
    public function testAddNegativeNumbers() {
        $this->assertEquals(-8, $this->calc->add(-5, -3));
    }
    public function testAddZero() {
        $this->assertEquals(5, $this->calc->add(5, 0));
    }
    public function testAddMixedSigns() {
        $this->assertEquals(2, $this->calc->add(5, -3));
    }
    public function testAddDecimals() {
        $this->assertEquals(5.5, $this->calc->add(2.5, 3.0));
    }
    public function testAddLargeNumbers() {
        $this->assertEquals(2000000, $this->calc->add(1000000, 1000000));
    }
    public function testAddNegativeAndPositive() {
        $this->assertEquals(0, $this->calc->add(-5, 5));
    }
    public function testAddTwoZeros() {
        $this->assertEquals(0, $this->calc->add(0, 0));
    }
    public function testAddFloatPrecision() {
        $this->assertEqualsWithDelta(0.3, $this->calc->add(0.1, 0.2), 0.0001);
    }
    public function testAddBoundaryValues() {
        $this->assertEquals(PHP_INT_MAX - 1, $this->calc->add(PHP_INT_MAX - 2, 1));
    }

    /* ---------- SUBTRACT TESTS (10) ---------- */
    public function testSubtractPositive() {
        $this->assertEquals(2, $this->calc->subtract(5, 3));
    }
    public function testSubtractNegative() {
        $this->assertEquals(-2, $this->calc->subtract(-5, -3));
    }
    public function testSubtractZero() {
        $this->assertEquals(5, $this->calc->subtract(5, 0));
    }
    public function testSubtractMixedSigns() {
        $this->assertEquals(8, $this->calc->subtract(5, -3));
    }
    public function testSubtractDecimals() {
        $this->assertEquals(2.5, $this->calc->subtract(5.5, 3.0));
    }
    public function testSubtractLargeNumbers() {
        $this->assertEquals(0, $this->calc->subtract(1000000, 1000000));
    }
    public function testSubtractNegativeResult() {
        $this->assertEquals(-2, $this->calc->subtract(3, 5));
    }
    public function testSubtractTwoZeros() {
        $this->assertEquals(0, $this->calc->subtract(0, 0));
    }
    public function testSubtractFloatPrecision() {
        $this->assertEqualsWithDelta(0.1, $this->calc->subtract(0.3, 0.2), 0.0001);
    }
    public function testSubtractBoundaryValues() {
        $this->assertEquals(1, $this->calc->subtract(PHP_INT_MAX, PHP_INT_MAX - 1));
    }

    /* ---------- MULTIPLY TESTS (10) ---------- */
    public function testMultiplyPositive() {
        $this->assertEquals(15, $this->calc->multiply(5, 3));
    }
    public function testMultiplyNegative() {
        $this->assertEquals(15, $this->calc->multiply(-5, -3));
    }
    public function testMultiplyMixedSigns() {
        $this->assertEquals(-15, $this->calc->multiply(5, -3));
    }
    public function testMultiplyZero() {
        $this->assertEquals(0, $this->calc->multiply(5, 0));
    }
    public function testMultiplyByOne() {
        $this->assertEquals(5, $this->calc->multiply(5, 1));
    }
    public function testMultiplyDecimals() {
        $this->assertEquals(7.5, $this->calc->multiply(2.5, 3.0));
    }
    public function testMultiplyLargeNumbers() {
        $this->assertEquals(1000000000000, $this->calc->multiply(1000000, 1000000));
    }
    public function testMultiplyNegativeByZero() {
        $this->assertEquals(0, $this->calc->multiply(-10, 0));
    }
    public function testMultiplyFloatPrecision() {
        $this->assertEqualsWithDelta(0.06, $this->calc->multiply(0.2, 0.3), 0.0001);
    }
    public function testMultiplyBoundaryValues() {
        $this->assertEquals(PHP_INT_MAX, $this->calc->multiply(PHP_INT_MAX, 1));
    }

    /* ---------- DIVIDE TESTS (10) ---------- */
    public function testDividePositive() {
        $this->assertEquals(2, $this->calc->divide(6, 3));
    }
    public function testDivideNegative() {
        $this->assertEquals(2, $this->calc->divide(-6, -3));
    }
    public function testDivideMixedSigns() {
        $this->assertEquals(-2, $this->calc->divide(6, -3));
    }
    public function testDivideDecimals() {
        $this->assertEquals(2.5, $this->calc->divide(5, 2));
    }
    public function testDivideByOne() {
        $this->assertEquals(5, $this->calc->divide(5, 1));
    }
    public function testDivideResultFraction() {
        $this->assertEquals(0.5, $this->calc->divide(1, 2));
    }
    public function testDivideLargeNumbers() {
        $this->assertEquals(1, $this->calc->divide(1000000, 1000000));
    }
    public function testDivideFloatPrecision() {
        $this->assertEqualsWithDelta(0.3333, $this->calc->divide(1, 3), 0.0001);
    }
    public function testDivideNegativeByPositive() {
        $this->assertEquals(-2, $this->calc->divide(-6, 3));
    }
    public function testDivideByZeroThrowsException() {
        $this->expectException(InvalidArgumentException::class);
        $this->calc->divide(5, 0);
    }

    /* ---------- SQRT TESTS (10) ---------- */
    public function testSqrtOfPerfectSquare() {
        $this->assertEquals(3, $this->calc->sqrt(9));
    }
    public function testSqrtOfZero() {
        $this->assertEquals(0, $this->calc->sqrt(0));
    }
    public function testSqrtOfOne() {
        $this->assertEquals(1, $this->calc->sqrt(1));
    }
    public function testSqrtOfNonPerfectSquare() {
        $this->assertEqualsWithDelta(4.472, $this->calc->sqrt(20), 0.001);
    }
    public function testSqrtOfDecimal() {
        $this->assertEqualsWithDelta(1.414, $this->calc->sqrt(2), 0.001);
    }
    public function testSqrtOfLargeNumber() {
        $this->assertEquals(1000, $this->calc->sqrt(1000000));
    }
    public function testSqrtOfFloat() {
        $this->assertEqualsWithDelta(1.732, $this->calc->sqrt(3.0), 0.001);
    }
    public function testSqrtNegativeThrowsException() {
        $this->expectException(InvalidArgumentException::class);
        $this->calc->sqrt(-9);
    }
    public function testSqrtBoundarySmall() {
        $this->assertEqualsWithDelta(0.316, $this->calc->sqrt(0.1), 0.001);
    }
    public function testSqrtBoundaryLarge() {
        $this->assertEqualsWithDelta(31622.776, $this->calc->sqrt(1000000000), 0.001);
    }

    /* ---------- SQUARE TESTS (10) ---------- */
    public function testSquarePositive() {
        $this->assertEquals(9, $this->calc->square(3));
    }
    public function testSquareNegative() {
        $this->assertEquals(9, $this->calc->square(-3));
    }
    public function testSquareZero() {
        $this->assertEquals(0, $this->calc->square(0));
    }
    public function testSquareDecimal() {
        $this->assertEqualsWithDelta(2.25, $this->calc->square(1.5), 0.001);
    }
    public function testSquareLargeNumber() {
        $this->assertEquals(1000000, $this->calc->square(1000));
    }
    public function testSquareFloat() {
        $this->assertEqualsWithDelta(0.25, $this->calc->square(0.5), 0.001);
    }
    public function testSquareNegativeDecimal() {
        $this->assertEqualsWithDelta(6.25, $this->calc->square(-2.5), 0.001);
    }
    public function testSquareBoundarySmall() {
        $this->assertEqualsWithDelta(0.0001, $this->calc->square(0.01), 0.0001);
    }
    public function testSquareBoundaryLarge() {
        $this->assertEquals(1000000000000, $this->calc->square(1000000));
    }
    public function testSquareIntegerPrecision() {
        $this->assertEquals(16, $this->calc->square(4));
    }
}

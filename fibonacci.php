<?php
/**
 * Fibonacci sequence
 *
 * File: fibonacci.php
 * Category: Sequence / iteration
 * Goal: Generate the first N numbers of the Fibonacci sequence.
 * Approach: iterative and generator-based
 * Key idea: Each value is based on the sum of the previous two values.
 * Complexity: Time O(n). Space O(n) for the array version; O(1) extra memory for the generator version.
 * Notes: Useful for comparing eager array generation with lazy generation using a Generator.
 * Reference: https://en.wikipedia.org/wiki/Fibonacci_sequence
 *
 * @throws InvalidArgumentException When the requested count is not a positive integer.
 */

/**
 * Returns the first N Fibonacci numbers as a full array.
 *
 * @param int $count Number of values to generate.
 * @return array<int, int>
 * @throws InvalidArgumentException When $count is not a positive integer.
 */
function fibonacciArray(int $count): array {
    if ($count <= 0) {
        throw new InvalidArgumentException("Count must be a positive integer.");
    }

    $sequence = [];

    for ($i = 0; $i < $count; $i++) {
        if ($i === 0) {
            $sequence[] = 0;
        } elseif ($i === 1) {
            $sequence[] = 1;
        } else {
            $sequence[] = $sequence[$i - 1] + $sequence[$i - 2];
        }
    }

    return $sequence;
}

/**
 * Yields the first N Fibonacci numbers one at a time.
 *
 * @param int $count Number of values to generate.
 * @return Generator<int, int, mixed, void>
 * @throws InvalidArgumentException When $count is not a positive integer.
 */
function fibonacciGenerator(int $count): Generator {
    if ($count <= 0) {
        throw new InvalidArgumentException("Count must be a positive integer.");
    }

    $previous = 0;
    $current = 1;

    for ($i = 1; $i <= $count; $i++) {
        yield $previous;
        [$previous, $current] = [$current, $previous + $current];
    }
}

$start = microtime(true);
echo "Array version: ", implode(", ", fibonacciArray(10)), PHP_EOL;
$end = microtime(true);
echo "- Time taken: ", ($end - $start), " seconds", PHP_EOL;
echo "- Memory used: ", memory_get_peak_usage(), " bytes", PHP_EOL;

memory_reset_peak_usage();

$start = microtime(true);
echo "Generator version: ", implode(", ", iterator_to_array(fibonacciGenerator(10))), PHP_EOL;
$end = microtime(true);
echo "- Time taken: ", ($end - $start), " seconds", PHP_EOL;
echo "- Memory used: ", memory_get_peak_usage(), " bytes", PHP_EOL;

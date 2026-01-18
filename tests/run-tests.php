<?php
/**
 * Test Runner Script
 *
 * Runs the complete test suite with reporting and coverage
 */

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/bootstrap.php';

// Define test suites
$testSuites = [
    'unit' => [
        'title' => 'Unit Tests',
        'path' => 'tests/Unit',
        'description' => 'Test individual components in isolation',
    ],
    'integration' => [
        'title' => 'Integration Tests',
        'path' => 'tests/Integration',
        'description' => 'Test component interactions and workflows',
    ],
    'feature' => [
        'title' => 'Feature Tests',
        'path' => 'tests/Feature',
        'description' => 'Test end-to-end user features',
    ],
    'performance' => [
        'title' => 'Performance Tests',
        'path' => 'tests/Performance',
        'description' => 'Test application performance under load',
    ],
];

// Parse command line arguments
$options = getopt('s:c:v:h', ['suite:', 'coverage', 'verbose', 'help']);

if (isset($options['h']) || isset($options['help'])) {
    showHelp();
    exit(0);
}

$suite = $options['s'] ?? $options['suite'] ?? 'all';
$coverage = isset($options['c']) || isset($options['coverage']);
$verbose = isset($options['v']) || isset($options['verbose']);

echo "Real Estate Admin Portal - Test Suite Runner\n";
echo "==============================================\n\n";

// Validate test suite
if ($suite !== 'all' && !isset($testSuites[$suite])) {
    echo "Error: Unknown test suite '{$suite}'\n\n";
    showAvailableSuites();
    exit(1);
}

// Run tests
try {
    if ($suite === 'all') {
        runAllTests($testSuites, $coverage, $verbose);
    } else {
        runTestSuite($testSuites[$suite], $coverage, $verbose);
    }

    echo "\n✅ All tests completed successfully!\n";

} catch (Exception $e) {
    echo "\n❌ Test execution failed: " . $e->getMessage() . "\n";
    exit(1);
}

function runAllTests(array $testSuites, bool $coverage, bool $verbose): void
{
    $totalResults = [
        'tests' => 0,
        'passed' => 0,
        'failed' => 0,
        'skipped' => 0,
        'time' => 0,
    ];

    foreach ($testSuites as $suiteName => $suiteConfig) {
        echo "Running {$suiteConfig['title']}...\n";
        echo str_repeat('-', 50) . "\n";

        $results = runTestSuite($suiteConfig, $coverage, $verbose);
        $totalResults['tests'] += $results['tests'];
        $totalResults['passed'] += $results['passed'];
        $totalResults['failed'] += $results['failed'];
        $totalResults['skipped'] += $results['skipped'];
        $totalResults['time'] += $results['time'];

        echo "\n";
    }

    showSummary($totalResults);
}

function runTestSuite(array $suiteConfig, bool $coverage, bool $verbose): array
{
    $startTime = microtime(true);

    // Build PHPUnit command
    $command = [
        'vendor/bin/phpunit',
        '--bootstrap=tests/bootstrap.php',
        '--testdox',
    ];

    if ($verbose) {
        $command[] = '--verbose';
    }

    if ($coverage) {
        $command[] = '--coverage-html=tests/reports/coverage';
        $command[] = '--coverage-text';
    }

    $command[] = $suiteConfig['path'];

    // Execute tests
    $fullCommand = implode(' ', $command);
    echo "Executing: {$fullCommand}\n\n";

    $output = [];
    $returnCode = 0;
    exec($fullCommand, $output, $returnCode);

    $executionTime = microtime(true) - $startTime;

    // Parse results
    $results = parseTestOutput($output);

    // Display results
    if ($verbose) {
        echo implode("\n", $output) . "\n";
    }

    echo sprintf(
        "%s Results: %d tests, %d passed, %d failed, %d skipped (%.2fs)\n",
        $suiteConfig['title'],
        $results['tests'],
        $results['passed'],
        $results['failed'],
        $results['skipped'],
        $executionTime
    );

    if ($results['failed'] > 0) {
        echo "❌ Some tests failed in {$suiteConfig['title']}\n";
    } else {
        echo "✅ All tests passed in {$suiteConfig['title']}\n";
    }

    return array_merge($results, ['time' => $executionTime]);
}

function parseTestOutput(array $output): array
{
    $results = [
        'tests' => 0,
        'passed' => 0,
        'failed' => 0,
        'skipped' => 0,
    ];

    foreach ($output as $line) {
        if (preg_match('/Tests: (\d+),/', $line, $matches)) {
            $results['tests'] = (int) $matches[1];
        }
        if (preg_match('/Passed: (\d+),/', $line, $matches)) {
            $results['passed'] = (int) $matches[1];
        }
        if (preg_match('/Failed: (\d+),/', $line, $matches)) {
            $results['failed'] = (int) $matches[1];
        }
        if (preg_match('/Skipped: (\d+),/', $line, $matches)) {
            $results['skipped'] = (int) $matches[1];
        }
    }

    return $results;
}

function showSummary(array $results): void
{
    echo "\n" . str_repeat('=', 60) . "\n";
    echo "TEST SUITE SUMMARY\n";
    echo str_repeat('=', 60) . "\n";
    echo sprintf("Total Tests:     %d\n", $results['tests']);
    echo sprintf("Passed:          %d\n", $results['passed']);
    echo sprintf("Failed:          %d\n", $results['failed']);
    echo sprintf("Skipped:         %d\n", $results['skipped']);
    echo sprintf("Success Rate:    %.1f%%\n", $results['tests'] > 0 ? ($results['passed'] / $results['tests']) * 100 : 0);
    echo sprintf("Total Time:      %.2fs\n", $results['time']);

    if ($results['failed'] === 0) {
        echo "\n🎉 All tests passed! Ready for deployment.\n";
    } else {
        echo "\n⚠️  Some tests failed. Please review and fix before deployment.\n";
    }
}

function showHelp(): void
{
    echo "Test Suite Runner for Real Estate Admin Portal\n\n";
    echo "Usage: php tests/run-tests.php [options]\n\n";
    echo "Options:\n";
    echo "  -s, --suite <suite>    Run specific test suite (unit, integration, feature, performance)\n";
    echo "  -c, --coverage         Generate code coverage reports\n";
    echo "  -v, --verbose          Show detailed test output\n";
    echo "  -h, --help            Show this help message\n\n";

    showAvailableSuites();
}

function showAvailableSuites(): void
{
    echo "Available test suites:\n";
    echo "  all          Run all test suites\n";
    echo "  unit         Unit tests (individual components)\n";
    echo "  integration Integration tests (component interactions)\n";
    echo "  feature      Feature tests (end-to-end features)\n";
    echo "  performance  Performance tests (load and stress testing)\n\n";
}
?>



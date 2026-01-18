# Testing Suite

This directory contains the comprehensive testing suite for the Real Estate Admin Portal. The testing suite is organized into multiple categories and provides thorough coverage of the application.

## Test Structure

```
tests/
├── bootstrap.php              # Test environment setup
├── config.php                 # Test configuration
├── DatabaseTestCase.php       # Base class for database tests
├── run-tests.php              # Test runner script
├── README.md                  # This file
├── Unit/                      # Unit tests
│   ├── Utilities/            # Utility class tests
│   │   ├── ValidatorTest.php
│   │   ├── SecurityTest.php
│   │   └── FileUploadTest.php
│   └── Models/               # Model unit tests
│       └── BaseModelTest.php
├── Integration/               # Integration tests
│   ├── Controllers/          # Controller integration tests
│   │   ├── AuthControllerTest.php
│   │   └── ReportsControllerTest.php
│   └── Models/               # Model integration tests
│       └── RBACIntegrationTest.php
├── Feature/                   # End-to-end feature tests
├── Performance/               # Performance and load tests
│   └── PerformanceTest.php
└── reports/                   # Test reports and coverage
```

## Test Categories

### 1. Unit Tests (`tests/Unit/`)

Test individual components in isolation:

- **Utilities**: Validator, Security, FileUpload classes
- **Models**: BaseModel and core model functionality
- **Core Classes**: Database, Router, Session management

### 2. Integration Tests (`tests/Integration/`)

Test component interactions and workflows:

- **Controllers**: Auth, Reports, and other controller workflows
- **Models**: RBAC (Role-Based Access Control) functionality
- **Database**: Complex queries and relationships

### 3. Feature Tests (`tests/Feature/`)

End-to-end user feature testing:

- Complete user workflows
- API endpoints
- User interface interactions

### 4. Performance Tests (`tests/Performance/`)

Load and performance testing:

- Database query performance
- Memory usage monitoring
- Concurrent operations simulation
- Response time validation

## Running Tests

### Run All Tests

```bash
php tests/run-tests.php
```

### Run Specific Test Suite

```bash
# Unit tests only
php tests/run-tests.php --suite unit

# Integration tests only
php tests/run-tests.php --suite integration

# Performance tests only
php tests/run-tests.php --suite performance
```

### Run with Coverage

```bash
php tests/run-tests.php --coverage
```

### Run with Verbose Output

```bash
php tests/run-tests.php --verbose
```

### Using PHPUnit Directly

```bash
# Run all tests
vendor/bin/phpunit

# Run specific test class
vendor/bin/phpunit tests/Unit/Utilities/ValidatorTest.php

# Run with coverage
vendor/bin/phpunit --coverage-html=tests/reports/coverage
```

## Test Configuration

### Database Setup

Tests use a separate test database (`realestate_test`). The test configuration is defined in:

- `phpunit.xml`: PHPUnit configuration
- `tests/config.php`: Test-specific settings
- `tests/bootstrap.php`: Test environment initialization

### Environment Variables

Set these environment variables for testing:

```bash
DB_HOST=localhost
DB_NAME=realestate_test
DB_USER=root
DB_PASS=
DB_CHARSET=utf8mb4
APP_ENV=testing
```

## Test Helpers

### Database Test Case

The `DatabaseTestCase` class provides:

- Automatic database setup and teardown
- Transaction rollback after each test
- Helper methods for creating test data
- Database assertion methods

### Test Data Factories

Helper functions for creating test data:

- `createTestUser()`: Generate test user data
- `createTestProperty()`: Generate test property data
- `createTestLead()`: Generate test lead data
- `createTestInvoice()`: Generate test invoice data

### Custom Assertions

Additional assertion methods:

- `assertDatabaseHas()`: Assert record exists in database
- `assertDatabaseMissing()`: Assert record doesn't exist
- `assertDatabaseCount()`: Assert record count in table

## Code Coverage

Code coverage reports are generated in `tests/reports/coverage/`:

- HTML reports: `tests/reports/coverage/index.html`
- Text summary: `tests/reports/coverage/coverage.txt`
- Clover XML: `tests/reports/coverage/clover.xml`

## CI/CD Integration

Tests are automatically run via GitHub Actions (`.github/workflows/ci.yml`):

- **Test**: Runs all test suites
- **Lint**: Code style and static analysis
- **Security**: Security vulnerability checks
- **Deploy**: Automated deployment on passing tests

## Performance Benchmarks

### Acceptable Response Times

- **Unit Tests**: < 100ms per test
- **Database Queries**: < 1 second for complex queries
- **Report Generation**: < 3 seconds for large datasets
- **Bulk Operations**: < 5 seconds for 1000 records
- **API Responses**: < 500ms for simple operations

### Memory Usage Limits

- **Test Execution**: < 50MB additional memory
- **Large Datasets**: < 100MB for 1000+ records
- **Report Generation**: < 200MB for complex reports

## Best Practices

### Writing Tests

1. **Test Isolation**: Each test should be independent
2. **Descriptive Names**: Use clear, descriptive test method names
3. **Arrange-Act-Assert**: Follow the AAA pattern
4. **Test Data**: Use factories for consistent test data
5. **Assertions**: Use appropriate assertions for each scenario

### Database Testing

1. **Transactions**: Use transactions to isolate database changes
2. **Cleanup**: Clean up test data after tests
3. **Fixtures**: Use consistent test data fixtures
4. **Assertions**: Use database-specific assertions when possible

### Performance Testing

1. **Benchmarks**: Set realistic performance expectations
2. **Load Simulation**: Test under realistic load conditions
3. **Memory Monitoring**: Monitor memory usage in long-running tests
4. **Timeouts**: Set appropriate timeouts for performance tests

## Troubleshooting

### Common Issues

1. **Database Connection**: Ensure test database exists and is accessible
2. **Memory Issues**: Increase PHP memory limit for large test suites
3. **Timeout Issues**: Increase test timeouts for performance tests
4. **Permission Issues**: Ensure proper file permissions for test directories

### Debug Mode

Enable debug output:

```bash
php tests/run-tests.php --verbose
```

Check PHPUnit logs:

```bash
tail -f tests/logs/phpunit.log
```

## Contributing

When adding new tests:

1. Follow the existing directory structure
2. Use appropriate test categories (Unit/Integration/Feature/Performance)
3. Include comprehensive test coverage
4. Add performance benchmarks for new features
5. Update this README if adding new test categories

## Test Reports

Test reports are generated in `tests/reports/`:

- **JUnit XML**: `tests/reports/junit.xml` (for CI/CD)
- **TestDox**: `tests/reports/testdox.html` (human-readable)
- **Coverage**: `tests/reports/coverage/` (HTML reports)
- **Performance**: Custom performance metrics in test output



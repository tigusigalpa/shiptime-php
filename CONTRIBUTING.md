# Contributing to ShipTime PHP

First off, thank you for considering contributing to ShipTime PHP! It's people like you that make this library better for everyone.

## Code of Conduct

This project and everyone participating in it is governed by our Code of Conduct. By participating, you are expected to uphold this code.

## How Can I Contribute?

### Reporting Bugs

Before creating bug reports, please check the existing issues as you might find out that you don't need to create one. When you are creating a bug report, please include as many details as possible:

* Use a clear and descriptive title
* Describe the exact steps which reproduce the problem
* Provide specific examples to demonstrate the steps
* Describe the behavior you observed after following the steps
* Explain which behavior you expected to see instead and why
* Include code samples and error messages

### Suggesting Enhancements

Enhancement suggestions are tracked as GitHub issues. When creating an enhancement suggestion, please include:

* Use a clear and descriptive title
* Provide a step-by-step description of the suggested enhancement
* Provide specific examples to demonstrate the steps
* Describe the current behavior and explain which behavior you expected to see instead
* Explain why this enhancement would be useful

### Pull Requests

* Fill in the required template
* Do not include issue numbers in the PR title
* Follow the PHP coding standards (PSR-12)
* Include thoughtfully-worded, well-structured tests
* Document new code with PHPDoc comments
* End all files with a newline
* Ensure all tests pass

## Development Setup

1. Fork the repository
2. Clone your fork: `git clone https://github.com/your-username/shiptime-php.git`
3. Install dependencies: `composer install`
4. Create a branch: `git checkout -b my-feature-branch`
5. Make your changes
6. Run tests: `composer test`
7. Commit your changes: `git commit -am 'Add some feature'`
8. Push to the branch: `git push origin my-feature-branch`
9. Submit a pull request

## Coding Standards

This project follows PSR-12 coding standards. Please ensure your code adheres to these standards.

### PHP Version

This package requires PHP 8.1 or higher. Please ensure your code is compatible with PHP 8.1+.

### Type Declarations

* Use strict typing: `declare(strict_types=1);`
* Use scalar type hints for all parameters
* Use return type declarations for all methods
* Use typed properties where possible

### Documentation

* All classes, methods, and properties must have PHPDoc comments
* Include `@param`, `@return`, and `@throws` tags where applicable
* Provide clear descriptions of what the code does

## Testing

* Write tests for all new features
* Ensure all tests pass before submitting a PR
* Aim for high code coverage
* Use descriptive test method names

Run tests:
```bash
composer test
```

Run tests with coverage:
```bash
composer test:coverage
```

## Git Commit Messages

* Use the present tense ("Add feature" not "Added feature")
* Use the imperative mood ("Move cursor to..." not "Moves cursor to...")
* Limit the first line to 72 characters or less
* Reference issues and pull requests liberally after the first line

## Questions?

Feel free to open an issue with your question or contact the maintainers directly.

Thank you for contributing! 🎉

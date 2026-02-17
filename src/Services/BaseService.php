<?php

declare(strict_types=1);

namespace Tigusigalpa\ShipTime\Services;

use GuzzleHttp\Client as HttpClient;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Exception\ServerException;
use Psr\Http\Message\ResponseInterface;
use Tigusigalpa\ShipTime\Exceptions\AuthenticationException;
use Tigusigalpa\ShipTime\Exceptions\ConflictException;
use Tigusigalpa\ShipTime\Exceptions\ForbiddenException;
use Tigusigalpa\ShipTime\Exceptions\NotFoundException;
use Tigusigalpa\ShipTime\Exceptions\ServerErrorException;
use Tigusigalpa\ShipTime\Exceptions\ShipTimeException;
use Tigusigalpa\ShipTime\Exceptions\ValidationException;

/**
 * Base service class with common HTTP methods and error handling
 */
abstract class BaseService
{
    /**
     * @param HttpClient $httpClient
     */
    public function __construct(
        protected readonly HttpClient $httpClient
    ) {
    }

    /**
     * Make a GET request
     *
     * @param string $uri
     * @param array<string, mixed> $query
     * @return array<string, mixed>
     * @throws ShipTimeException
     */
    protected function get(string $uri, array $query = []): array
    {
        try {
            $response = $this->httpClient->get($uri, [
                'query' => $query,
            ]);

            return $this->parseResponse($response);
        } catch (ClientException | ServerException $e) {
            $this->handleException($e);
        }
    }

    /**
     * Make a POST request
     *
     * @param string $uri
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     * @throws ShipTimeException
     */
    protected function post(string $uri, array $data = []): array
    {
        try {
            $response = $this->httpClient->post($uri, [
                'json' => $data,
            ]);

            return $this->parseResponse($response);
        } catch (ClientException | ServerException $e) {
            $this->handleException($e);
        }
    }

    /**
     * Make a DELETE request
     *
     * @param string $uri
     * @return array<string, mixed>
     * @throws ShipTimeException
     */
    protected function delete(string $uri): array
    {
        try {
            $response = $this->httpClient->delete($uri);

            return $this->parseResponse($response);
        } catch (ClientException | ServerException $e) {
            $this->handleException($e);
        }
    }

    /**
     * Get raw response (for binary data like PDFs)
     *
     * @param string $uri
     * @return string
     * @throws ShipTimeException
     */
    protected function getRaw(string $uri): string
    {
        try {
            $response = $this->httpClient->get($uri);
            return (string) $response->getBody();
        } catch (ClientException | ServerException $e) {
            $this->handleException($e);
        }
    }

    /**
     * Parse JSON response
     *
     * @param ResponseInterface $response
     * @return array<string, mixed>
     */
    protected function parseResponse(ResponseInterface $response): array
    {
        $body = (string) $response->getBody();
        
        if (empty($body)) {
            return [];
        }

        $decoded = json_decode($body, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [];
        }

        return $decoded ?? [];
    }

    /**
     * Handle HTTP exceptions and convert to ShipTime exceptions
     *
     * @param ClientException|ServerException $exception
     * @return never
     * @throws ShipTimeException
     */
    protected function handleException(ClientException|ServerException $exception): never
    {
        $statusCode = $exception->getResponse()->getStatusCode();
        $body = (string) $exception->getResponse()->getBody();
        
        $message = $this->extractErrorMessage($body) ?? $exception->getMessage();

        match (true) {
            $statusCode === 400 => throw new ValidationException($message, $statusCode, $exception),
            $statusCode === 401 => throw new AuthenticationException($message, $statusCode, $exception),
            $statusCode === 403 => throw new ForbiddenException($message, $statusCode, $exception),
            $statusCode === 404 => throw new NotFoundException($message, $statusCode, $exception),
            $statusCode === 409 => throw new ConflictException($message, $statusCode, $exception),
            $statusCode >= 500 => throw new ServerErrorException($message, $statusCode, $exception),
            default => throw new ShipTimeException($message, $statusCode, $exception),
        };
    }

    /**
     * Extract error message from response body
     *
     * @param string $body
     * @return string|null
     */
    protected function extractErrorMessage(string $body): ?string
    {
        $decoded = json_decode($body, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        if (isset($decoded['messages']) && is_array($decoded['messages'])) {
            return implode(', ', $decoded['messages']);
        }

        if (isset($decoded['message'])) {
            return $decoded['message'];
        }

        return null;
    }
}

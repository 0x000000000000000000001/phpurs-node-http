<?php
declare(strict_types=1);

namespace Node\HTTP;

// Runtime classes stay in this FFI module so generated modules remain
// self-contained. Local servers use the registry; remote requests use sockets.

if (!\class_exists(HttpEmitter::class, false)) {
    class HttpEmitter
    {
        /** @var array<string, list<callable>> */
        public array $listeners = [];

        /** @var array<string, list<callable>> */
        public array $onceListeners = [];

        public function on(string $event, callable $callback): self
        {
            $this->listeners[$event][] = $callback;
            return $this;
        }

        public function once(string $event, callable $callback): self
        {
            $this->onceListeners[$event][] = $callback;
            return $this;
        }

        public function off(string $event, callable $callback): self
        {
            foreach (['listeners', 'onceListeners'] as $slot) {
                if (isset($this->{$slot}[$event])) {
                    $this->{$slot}[$event] = \array_values(
                        \array_filter(
                            $this->{$slot}[$event],
                            static fn(callable $listener): bool => $listener !== $callback,
                        ),
                    );
                }
            }
            return $this;
        }

        public function removeListener(string $event, callable $callback): self
        {
            return $this->off($event, $callback);
        }

        public function emit(string $event, mixed ...$args): bool
        {
            foreach ($this->listeners[$event] ?? [] as $callback) {
                $callback(...$args);
            }
            $once = $this->onceListeners[$event] ?? [];
            $this->onceListeners[$event] = [];
            foreach ($once as $callback) {
                $callback(...$args);
            }
            return true;
        }
    }
}

if (!\class_exists(HttpMessage::class, false)) {
    class HttpMessage extends HttpEmitter
    {
        public \stdClass $headers;

        /** @var list<string> */
        public array $rawHeaders = [];

        public mixed $socket = null;

        public function __construct()
        {
            $this->headers = new \stdClass();
        }

        public function setHeader(string $key, mixed $value): void
        {
            $this->headers->{\strtolower($key)} = $value;
        }

        public function appendHeader(string $key, mixed $value): void
        {
            $lower = \strtolower($key);
            $values = \is_array($value) ? $value : [$value];
            if (\property_exists($this->headers, $lower)) {
                $current = \is_array($this->headers->{$lower})
                    ? $this->headers->{$lower}
                    : [$this->headers->{$lower}];
                $this->headers->{$lower} = \array_merge($current, $values);
            } else {
                $this->headers->{$lower} = $values;
            }
        }

        public function getHeader(string $key): mixed
        {
            $lower = \strtolower($key);
            return \property_exists($this->headers, $lower) ? $this->headers->{$lower} : null;
        }

        public function getHeaders(): \stdClass
        {
            return $this->headers;
        }

        /** @return list<string> */
        public function getHeaderNames(): array
        {
            return \array_keys(\get_object_vars($this->headers));
        }

        public function hasHeader(string $key): bool
        {
            return \property_exists($this->headers, \strtolower($key));
        }

        public function removeHeader(string $key): void
        {
            unset($this->headers->{\strtolower($key)});
        }

        public function addTrailers(array|object $headers): void
        {
            foreach ((array) $headers as $key => $value) {
                $this->setHeader((string) $key, $value);
            }
        }
    }
}

if (!\class_exists(HttpIncomingMessage::class, false)) {
    class HttpIncomingMessage extends HttpMessage
    {
        public string $url = '/';
        public string $method = 'GET';
        public string $httpVersion = '1.1';
        public bool $complete = true;
        public int $statusCode = 200;
        public string $statusMessage = 'OK';
        public string $body = '';

        public function pipe(mixed $destination): mixed
        {
            if ($this->body !== '' && \is_object($destination)) {
                if (\method_exists($destination, 'write')) {
                    $destination->write($this->body);
                } elseif (isset($destination->write) && \is_callable($destination->write)) {
                    ($destination->write)($this->body);
                }
            }
            if (\is_object($destination) && \method_exists($destination, 'end')) {
                $destination->end();
            }
            return $destination;
        }

        public function read(): mixed
        {
            return null;
        }

        public function pause(): void {}

        public function resume(): void {}

        public function destroy(): void {}
    }
}

if (!\class_exists(HttpOutgoingMessage::class, false)) {
    class HttpOutgoingMessage extends HttpMessage
    {
        public mixed $sendBody = null;
        public mixed $sendEnd = null;
        public bool $headersSent = false;

        public function write(mixed $data): bool
        {
            if (\is_callable($this->sendBody)) {
                ($this->sendBody)((string) $data);
            }
            return true;
        }

        public function end(mixed $data = null): self
        {
            if ($data !== null) {
                $this->write($data);
            }
            if (\is_callable($this->sendEnd)) {
                $callback = $this->sendEnd;
                $this->sendEnd = null;
                $callback();
            }
            return $this;
        }

        public function flushHeaders(): void {}
    }
}

if (!\class_exists(HttpServerResponse::class, false)) {
    class HttpServerResponse extends HttpOutgoingMessage
    {
        public int $statusCode = 200;
        public string $statusMessage = 'OK';
        public bool $sendDate = true;
        public bool $strictContentLength = false;
        public mixed $req = null;
        public string $responseBody = '';

        public function setStatusCode(int $code): void
        {
            $this->statusCode = $code;
        }

        public function writeHead(int $code, array|object $headers = []): void
        {
            $this->statusCode = $code;
            foreach ((array) $headers as $key => $value) {
                $this->setHeader((string) $key, $value);
            }
        }

        public function writeEarlyHints(mixed $hints): void {}

        public function writeProcessing(): void {}
    }
}

if (!\class_exists(HttpSocket::class, false)) {
    class HttpSocket extends HttpEmitter
    {
        public mixed $writeSink = null;
        public mixed $endSink = null;

        public function write(mixed $data): bool
        {
            if (\is_callable($this->writeSink)) {
                ($this->writeSink)((string) $data);
            }
            return true;
        }

        public function end(mixed $data = null): self
        {
            if ($data !== null) {
                $this->write($data);
            }
            if (\is_callable($this->endSink)) {
                $callback = $this->endSink;
                $this->endSink = null;
                $callback();
            }
            return $this;
        }

        public function destroy(): void
        {
            $this->emit('close');
        }

        public function pause(): void {}

        public function resume(): void {}

        public function read(): mixed
        {
            return null;
        }
    }
}

if (!\class_exists(HttpServer::class, false)) {
    class HttpServer extends HttpEmitter
    {
        /** @var array<int, HttpServer> */
        public static array $registry = [];

        public bool $secure = false;
        public int $headersTimeout = 60000;
        public int $maxHeadersCount = 2000;
        public float $requestTimeout = 300000.0;
        public int $maxRequestsPerSocket = 0;
        public float $timeout = 0.0;
        public float $keepAliveTimeout = 5000.0;
        public mixed $httpListen = null;

        public function __construct(bool $secure = false)
        {
            $this->secure = $secure;
            $this->httpListen = function (object $options): void {
                $this->doListen($options);
            };
        }

        public function doListen(object $options): void
        {
            $port = (int) ($options->port ?? 0);
            self::$registry[$port] = $this;
            if (\class_exists(\Revolt\EventLoop::class)) {
                \Revolt\EventLoop::queue(function (): void {
                    $this->emit('listening');
                });
            } else {
                $this->emit('listening');
            }
        }

        public function closeAllConnections(): void {}

        public function close(): void
        {
            foreach (self::$registry as $port => $server) {
                if ($server === $this) {
                    unset(self::$registry[$port]);
                }
            }
            $this->emit('close');
        }
    }
}

if (!\class_exists(HttpClientRequest::class, false)) {
    class HttpClientRequest extends HttpOutgoingMessage
    {
        public string $path = '/';
        public string $method = 'GET';
        public string $host = 'localhost';
        public string $protocol = 'http:';
        public bool $reusedSocket = false;
        public ?object $options = null;
        public bool $started = false;
        public string $bodyData = '';

        public function write(mixed $data): bool
        {
            $chunk = (string) $data;
            $this->bodyData .= $chunk;
            if (\is_callable($this->sendBody)) {
                ($this->sendBody)($chunk);
            }
            return true;
        }

        public function end(mixed $data = null): self
        {
            if ($data !== null) {
                $this->write($data);
            }
            $this->start();
            return $this;
        }

        public function start(): void
        {
            if ($this->started) {
                return;
            }
            $this->started = true;
            HttpRuntime::perform($this);
        }
    }
}

if (!\class_exists(HttpRuntime::class, false)) {
    class HttpRuntime
    {
        public static function parseUrl(mixed $url): ?array
        {
            $raw = \is_object($url) && isset($url->href) ? (string) $url->href : (string) $url;
            $parts = @\parse_url($raw);
            return \is_array($parts) ? $parts : null;
        }

        /** @return array{0: string, 1: list<string>, 2: string} */
        private static function splitMessage(string $text): array
        {
            $separator = \strpos($text, "\r\n\r\n");
            $head = $separator === false ? $text : \substr($text, 0, $separator);
            $body = $separator === false ? '' : \substr($text, $separator + 4);
            $lines = \explode("\r\n", $head);
            $firstLine = \array_shift($lines) ?? '';
            return [$firstLine, $lines, $body];
        }

        /**
         * @param list<string> $lines
         * @return array{0: \stdClass, 1: list<string>}
         */
        private static function parseHeaders(array $lines): array
        {
            $headers = new \stdClass();
            $rawHeaders = [];
            foreach ($lines as $line) {
                $separator = \strpos($line, ':');
                if ($separator === false) {
                    continue;
                }
                $name = \substr($line, 0, $separator);
                $value = \ltrim(\substr($line, $separator + 1));
                $rawHeaders[] = $name;
                $rawHeaders[] = $value;
                $key = \strtolower($name);
                if ($key === 'set-cookie') {
                    $existing = \property_exists($headers, $key) ? (array) $headers->{$key} : [];
                    $headers->{$key} = \array_merge($existing, [$value]);
                } elseif (\property_exists($headers, $key)) {
                    $headers->{$key} .= ', ' . $value;
                } else {
                    $headers->{$key} = $value;
                }
            }
            return [$headers, $rawHeaders];
        }

        /** @return array<string, mixed> */
        public static function parseRequest(string $text): array
        {
            [$requestLine, $headerLines, $body] = self::splitMessage($text);
            [$headers, $rawHeaders] = self::parseHeaders($headerLines);
            $components = \explode(' ', $requestLine);
            $method = $components[0] !== '' ? $components[0] : 'GET';
            $url = $components[1] ?? '/';
            $httpVersion = isset($components[2]) ? \str_replace('HTTP/', '', $components[2]) : '1.1';
            return [
                'method' => $method,
                'url' => $url,
                'httpVersion' => $httpVersion,
                'headers' => $headers,
                'rawHeaders' => $rawHeaders,
                'body' => $body,
            ];
        }

        /** @return array<string, mixed> */
        public static function parseResponse(string $text): array
        {
            [$statusLine, $headerLines, $body] = self::splitMessage($text);
            [$headers] = self::parseHeaders($headerLines);
            $status = 200;
            $statusMessage = 'OK';
            if (\preg_match('/^HTTP\/[0-9.]+ ([0-9]+)(?: (.*))?$/', $statusLine, $matches) === 1) {
                $status = (int) $matches[1];
                $statusMessage = $matches[2] ?? '';
            }
            return [
                'status' => $status,
                'statusMessage' => $statusMessage,
                'headers' => $headers,
                'body' => $body,
            ];
        }

        private static function serializeHeader(string $name, mixed $value): string
        {
            $text = '';
            foreach (\is_array($value) ? $value : [$value] as $item) {
                $text .= "{$name}: {$item}\r\n";
            }
            return $text;
        }

        public static function makeRequestMessage(array $parsed, HttpSocket $socket): HttpIncomingMessage
        {
            $request = new HttpIncomingMessage();
            $request->url = $parsed['url'];
            $request->method = $parsed['method'];
            $request->httpVersion = $parsed['httpVersion'];
            $request->headers = $parsed['headers'];
            $request->rawHeaders = $parsed['rawHeaders'];
            $request->body = $parsed['body'];
            $request->socket = $socket;
            return $request;
        }

        public static function makeResponseMessage(array $parsed): HttpIncomingMessage
        {
            $response = new HttpIncomingMessage();
            $response->statusCode = $parsed['status'];
            $response->statusMessage = $parsed['statusMessage'];
            $response->headers = $parsed['headers'];
            $response->body = $parsed['body'];
            return $response;
        }

        public static function isUpgrade(\stdClass $headers): bool
        {
            $connection = \strtolower((string) ($headers->connection ?? ''));
            return isset($headers->upgrade) && \str_contains($connection, 'upgrade');
        }

        public static function buildResponseText(HttpServerResponse $response): string
        {
            $status = $response->statusCode;
            $message = $response->statusMessage !== '' ? $response->statusMessage : 'OK';
            $text = "HTTP/1.1 {$status} {$message}\r\n";
            $hasLength = false;
            foreach (\get_object_vars($response->headers) as $key => $value) {
                if (\strtolower($key) === 'content-length') {
                    $hasLength = true;
                }
                $text .= self::serializeHeader($key, $value);
            }
            if (!$hasLength) {
                $text .= 'Content-Length: ' . \strlen($response->responseBody) . "\r\n";
            }
            $text .= "Connection: close\r\n\r\n";
            $text .= $response->responseBody;
            return $text;
        }

        public static function dispatch(HttpServer $server, string $requestText): string
        {
            $parsed = self::parseRequest($requestText);
            $socket = new HttpSocket();
            $request = self::makeRequestMessage($parsed, $socket);

            if (self::isUpgrade($parsed['headers'])) {
                $buffer = '';
                $socket->writeSink = static function (string $data) use (&$buffer): void {
                    $buffer .= $data;
                };
                $server->emit('upgrade', $request, $socket, '');
                return $buffer;
            }

            $response = new HttpServerResponse();
            $response->req = $request;
            $response->responseBody = '';
            $response->sendBody = static function (string $data) use ($response): void {
                $response->responseBody .= $data;
            };
            $server->emit('request', $request, $response);
            return self::buildResponseText($response);
        }

        public static function buildRequestText(HttpClientRequest $request): string
        {
            $options = $request->options ?? new \stdClass();
            $protocol = (string) ($options->protocol ?? $request->protocol);
            $host = (string) ($options->hostname ?? ($options->host ?? $request->host));
            $port = (int) ($options->port ?? ($protocol === 'https:' ? 443 : 80));
            $path = (string) ($options->path ?? $request->path);
            $method = (string) ($options->method ?? $request->method);
            $defaultPort = $protocol === 'https:' ? 443 : 80;
            $hostHeader = $port === $defaultPort ? $host : "{$host}:{$port}";
            $text = "{$method} {$path} HTTP/1.1\r\nHost: {$hostHeader}\r\n";
            if (!\property_exists($request->headers, 'connection')) {
                $text .= "Connection: close\r\n";
            }
            foreach (\get_object_vars($request->headers) as $key => $value) {
                if (\strtolower($key) === 'host') {
                    continue;
                }
                $text .= self::serializeHeader($key, $value);
            }
            if ($request->bodyData !== '') {
                $text .= 'Content-Length: ' . \strlen($request->bodyData) . "\r\n";
            }
            $text .= "\r\n" . $request->bodyData;
            return $text;
        }

        public static function perform(HttpClientRequest $request): void
        {
            $options = $request->options ?? new \stdClass();
            $protocol = (string) ($options->protocol ?? $request->protocol);
            $host = (string) ($options->hostname ?? ($options->host ?? $request->host));
            $port = (int) ($options->port ?? ($protocol === 'https:' ? 443 : 80));
            $text = self::buildRequestText($request);

            $local = null;
            if (
                ($host === 'localhost' || $host === '127.0.0.1') &&
                isset(HttpServer::$registry[$port])
            ) {
                $local = HttpServer::$registry[$port];
            }

            if ($local !== null) {
                $responseText = self::dispatch($local, $text);
            } else {
                $responseText = self::remoteRequest($text, $protocol, $host, $port, $options);
                if ($responseText === null) {
                    return;
                }
            }

            $parsedResponse = self::parseResponse($responseText);
            $response = self::makeResponseMessage($parsedResponse);
            if ($parsedResponse['status'] === 101) {
                $response->socket = new HttpSocket();
            }

            if (\class_exists(\Revolt\EventLoop::class)) {
                \Revolt\EventLoop::queue(static function () use ($request, $response): void {
                    $request->emit('response', $response);
                });
            } else {
                $request->emit('response', $response);
            }
        }

        public static function remoteRequest(
            string $text,
            string $protocol,
            string $host,
            int $port,
            object $options,
        ): ?string {
            $secure = $protocol === 'https:';
            $ssl = [];
            if (isset($options->rejectUnauthorized) && $options->rejectUnauthorized === false) {
                $ssl = ['verify_peer' => false, 'verify_peer_name' => false];
            }
            $context = \stream_context_create($ssl === [] ? [] : ['ssl' => $ssl]);
            $remote = ($secure ? 'ssl://' : 'tcp://') . $host . ':' . $port;
            $errno = 0;
            $errstr = '';
            $client = @\stream_socket_client(
                $remote,
                $errno,
                $errstr,
                15,
                \STREAM_CLIENT_CONNECT,
                $context,
            );
            if ($client === false) {
                \fwrite(\STDERR, "HTTP request to {$remote} failed: {$errstr}\n");
                return null;
            }
            \fwrite($client, $text);
            $responseText = \stream_get_contents($client);
            \fclose($client);
            return $responseText === false ? null : $responseText;
        }

        public static function requestFromUrl(mixed $url, ?object $options = null): HttpClientRequest
        {
            $parts = self::parseUrl($url) ?? [];
            $base = $options === null ? new \stdClass() : $options;
            if (!isset($base->protocol)) {
                $base->protocol = ($parts['scheme'] ?? 'http') . ':';
            }
            if (!isset($base->hostname) && !isset($base->host)) {
                $base->hostname = $parts['host'] ?? 'localhost';
            }
            if (!isset($base->port)) {
                $base->port = $parts['port'] ?? ($base->protocol === 'https:' ? 443 : 80);
            }
            if (!isset($base->path)) {
                $base->path =
                    ($parts['path'] ?? '/') . (isset($parts['query']) ? '?' . $parts['query'] : '');
            }
            return self::makeRequest($base);
        }

        public static function makeRequest(object $options): HttpClientRequest
        {
            $request = new HttpClientRequest();
            $request->options = $options;
            $request->protocol = (string) ($options->protocol ?? 'http:');
            $request->host = (string) ($options->hostname ?? ($options->host ?? 'localhost'));
            $request->path = (string) ($options->path ?? '/');
            $request->method = (string) ($options->method ?? 'GET');
            if (isset($options->headers)) {
                foreach ((array) $options->headers as $key => $value) {
                    $request->setHeader((string) $key, $value);
                }
            }
            return $request;
        }
    }
}

const maxHeaderSize = 16384;

function createServer(): HttpServer
{
    return new HttpServer(false);
}

function createServerOptsImpl(object $options): HttpServer
{
    return new HttpServer(false);
}

function requestStrImpl(string $url): HttpClientRequest
{
    return HttpRuntime::requestFromUrl($url);
}

function requestUrlImpl(mixed $url): HttpClientRequest
{
    return HttpRuntime::requestFromUrl($url);
}

function requestStrOptsImpl(string $url, object $options): HttpClientRequest
{
    return HttpRuntime::requestFromUrl($url, $options);
}

function requestUrlOptsImpl(mixed $url, object $options): HttpClientRequest
{
    return HttpRuntime::requestFromUrl($url, $options);
}

function requestOptsImpl(object $options): HttpClientRequest
{
    return HttpRuntime::makeRequest($options);
}

function getStrImpl(string $url): HttpClientRequest
{
    $request = HttpRuntime::requestFromUrl($url);
    $request->end();
    return $request;
}

function getUrlImpl(mixed $url): HttpClientRequest
{
    $request = HttpRuntime::requestFromUrl($url);
    $request->end();
    return $request;
}

function getStrOptsImpl(string $url, object $options): HttpClientRequest
{
    $request = HttpRuntime::requestFromUrl($url, $options);
    $request->end();
    return $request;
}

function getUrlOptsImpl(mixed $url, object $options): HttpClientRequest
{
    $request = HttpRuntime::requestFromUrl($url, $options);
    $request->end();
    return $request;
}

function getOptsImpl(object $options): HttpClientRequest
{
    $request = HttpRuntime::makeRequest($options);
    $request->end();
    return $request;
}

function setMaxIdleHttpParsersImpl(int $n): void {}

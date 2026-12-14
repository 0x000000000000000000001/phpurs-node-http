<?php
declare(strict_types=1);

namespace Node\HTTP\OutgoingMessage;

function setHeaderImpl(string $key, string $val, object $res): void
{
    $res->setHeader($key, $val);
}

function setHeaderArrImpl(string $key, array $values, object $res): void
{
    $res->setHeader($key, $values);
}

function appendHeaderImpl(string $key, string $value, object $res): void
{
    $res->appendHeader($key, $value);
}

function appendHeadersImpl(string $key, array $values, object $res): void
{
    $res->appendHeader($key, $values);
}

function getHeaderImpl(string $key, object $res): ?string
{
    $value = $res->getHeader($key);
    if ($value === null) {
        return null;
    }
    return \is_array($value) ? \implode(', ', $value) : (string) $value;
}

function getHeaderNamesImpl(string $name, object $res): array
{
    return $res->getHeaderNames();
}

function getHeadersImpl(object $res): object
{
    return $res->getHeaders();
}

function hasHeaderImpl(string $key, object $res): bool
{
    return (bool) $res->hasHeader($key);
}

function headersSentImpl(object $res): bool
{
    return (bool) ($res->headersSent ?? false);
}

function removeHeaderImpl(string $key, object $res): void
{
    $res->removeHeader($key);
}

function addTrailersImpl(object $headers, object $res): void
{
    $res->addTrailers((array) $headers);
}

function flushHeadersImpl(object $res): void
{
    if (\method_exists($res, 'flushHeaders')) {
        $res->flushHeaders();
    }
}

function setTimeoutImpl(float $ms, object $res): void {}

function socketImpl(object $res): mixed
{
    return $res->socket ?? null;
}

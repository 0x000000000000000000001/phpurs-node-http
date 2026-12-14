<?php
declare(strict_types=1);

namespace Node\HTTP\Server;

function bytesParsed(mixed $error): int
{
    return 0;
}

function rawPacket(mixed $error): string
{
    return '';
}

function closeAllConnectionsImpl(object $server): void
{
    if (\method_exists($server, 'closeAllConnections')) {
        $server->closeAllConnections();
    }
}

function closeIdleConnectionsImpl(object $server): void
{
    if (\method_exists($server, 'closeAllConnections')) {
        $server->closeAllConnections();
    }
}

function headersTimeoutImpl(object $server): int
{
    return (int) ($server->headersTimeout ?? 0);
}

function setHeadersTimeoutImpl(int $value, object $server): void
{
    $server->headersTimeout = $value;
}

function maxHeadersCountImpl(object $server): int
{
    return (int) ($server->maxHeadersCount ?? 0);
}

function setMaxHeadersCountImpl(int $value, object $server): void
{
    $server->maxHeadersCount = $value;
}

function requestTimeoutImpl(object $server): float
{
    return (float) ($server->requestTimeout ?? 0);
}

function setRequestTimeoutImpl(float $value, object $server): void
{
    $server->requestTimeout = $value;
}

function maxRequestsPerSocketImpl(object $server): int
{
    return (int) ($server->maxRequestsPerSocket ?? 0);
}

function setMaxRequestsPerSocketImpl(int $value, object $server): void
{
    $server->maxRequestsPerSocket = $value;
}

function timeoutImpl(object $server): float
{
    return (float) ($server->timeout ?? 0);
}

function setTimeoutImpl(float $value, object $server): void
{
    $server->timeout = $value;
}

function keepAliveTimeoutImpl(object $server): float
{
    return (float) ($server->keepAliveTimeout ?? 0);
}

function setKeepAliveTimeoutImpl(float $value, object $server): void
{
    $server->keepAliveTimeout = $value;
}

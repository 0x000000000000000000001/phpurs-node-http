<?php
declare(strict_types=1);

namespace Node\HTTP\IncomingMessage;

function url(object $req): string
{
    return (string) ($req->url ?? '');
}

function method(object $req): string
{
    return (string) ($req->method ?? '');
}

function headersImpl(object $req): object
{
    return $req->headers ?? new \stdClass();
}

function completeImpl(object $req): bool
{
    return (bool) ($req->complete ?? true);
}

function headersDistinct(object $req): \stdClass
{
    $out = new \stdClass();
    foreach ($req->headers ?? [] as $key => $value) {
        $out->{$key} = \is_array($value) ? $value : [$value];
    }
    return $out;
}

function httpVersion(object $req): string
{
    return (string) ($req->httpVersion ?? '1.1');
}

function rawHeaders(object $req): array
{
    return \is_array($req->rawHeaders ?? null) ? $req->rawHeaders : [];
}

function rawTrailersImpl(object $req): ?array
{
    return null;
}

function socketImpl(object $req): mixed
{
    return $req->socket ?? null;
}

function statusCode(object $req): int
{
    return (int) ($req->statusCode ?? 0);
}

function statusMessage(object $req): string
{
    return (string) ($req->statusMessage ?? '');
}

function trailersImpl(object $req): ?object
{
    return null;
}

function trailersDistinctImpl(object $req): ?object
{
    return null;
}

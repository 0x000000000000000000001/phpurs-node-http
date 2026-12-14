<?php
declare(strict_types=1);

namespace Node\HTTP\ServerResponse;

function setStatusCodeImpl(int $code, object $res): void
{
    $res->setStatusCode($code);
}

function req(object $res): mixed
{
    return $res->req;
}

function sendDateImpl(object $res): bool
{
    return (bool) ($res->sendDate ?? true);
}

function setSendDateImpl(bool $value, object $res): void
{
    $res->sendDate = $value;
}

function statusCodeImpl(object $res): int
{
    return (int) ($res->statusCode ?? 200);
}

function statusMessageImpl(object $res): string
{
    return (string) ($res->statusMessage ?? '');
}

function setStatusMessageImpl(string $message, object $res): void
{
    $res->statusMessage = $message;
}

function strictContentLengthImpl(object $res): bool
{
    return (bool) ($res->strictContentLength ?? false);
}

function setStrictContentLengthImpl(bool $value, object $res): void
{
    $res->strictContentLength = $value;
}

function writeEarlyHintsImpl(object $hints, object $res): void {}

function writeEarlyHintsCbImpl(object $hints, callable $cb, object $res): void
{
    $cb();
}

function writeHeadImpl(int $code, object $res): void
{
    $res->writeHead($code);
}

function writeHeadMsgImpl(int $code, string $message, object $res): void
{
    $res->statusMessage = $message;
    $res->writeHead($code);
}

function writeHeadHeadersImpl(int $code, object $headers, object $res): void
{
    $res->writeHead($code, (array) $headers);
}

function writeHeadMsgHeadersImpl(int $code, string $message, object $headers, object $res): void
{
    $res->statusMessage = $message;
    $res->writeHead($code, (array) $headers);
}

function writeProcessingImpl(object $res): void {}

<?php
declare(strict_types=1);

namespace Node\HTTP\ClientRequest;

function path(object $cr): string
{
    return (string) ($cr->path ?? '');
}

function method(object $cr): string
{
    return (string) ($cr->method ?? '');
}

function host(object $cr): string
{
    return (string) ($cr->host ?? '');
}

function protocol(object $cr): string
{
    return (string) ($cr->protocol ?? '');
}

function reusedSocket(object $cr): bool
{
    return (bool) ($cr->reusedSocket ?? false);
}

function setNoDelayImpl(bool $value, object $cr): void {}

function setSocketKeepAliveImpl(bool $enable, float $ms, object $cr): void {}

function setTimeoutImpl(float $ms, object $cr): void {}

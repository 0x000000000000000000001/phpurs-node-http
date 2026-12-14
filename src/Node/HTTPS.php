<?php
declare(strict_types=1);

namespace Node\HTTPS;

// HTTPS shares the HTTP runtime; secure requests simply use the `https:`
// protocol, which selects a TLS client socket for remote hosts.
function newSecureServer(): object
{
    if (\class_exists('\Node\HTTP\Ffi\HttpServer', false)) {
        return new \Node\HTTP\Ffi\HttpServer(true);
    }
    if (\class_exists('\Node\HTTP\HttpServer', false)) {
        return new \Node\HTTP\HttpServer(true);
    }
    throw new \RuntimeException('Node.HTTP HttpServer class is not loaded.');
}

function createSecureServer(): object
{
    return newSecureServer();
}

function createSecureServerOptsImpl(object $opts): object
{
    return newSecureServer();
}

function requestStrImpl(string $url): object
{
    if (\function_exists('\Node\HTTP\Ffi\requestStrImpl')) {
        return \Node\HTTP\Ffi\requestStrImpl($url);
    }
    if (\function_exists('\Node\HTTP\requestStrImpl')) {
        return \Node\HTTP\requestStrImpl($url);
    }
    throw new \RuntimeException('Node.HTTP.requestStrImpl is not available.');
}

function requestUrlImpl(mixed $url): object
{
    if (\function_exists('\Node\HTTP\Ffi\requestUrlImpl')) {
        return \Node\HTTP\Ffi\requestUrlImpl($url);
    }
    if (\function_exists('\Node\HTTP\requestUrlImpl')) {
        return \Node\HTTP\requestUrlImpl($url);
    }
    throw new \RuntimeException('Node.HTTP.requestUrlImpl is not available.');
}

function requestStrOptsImpl(string $url, object $opts): object
{
    if (\function_exists('\Node\HTTP\Ffi\requestStrOptsImpl')) {
        return \Node\HTTP\Ffi\requestStrOptsImpl($url, $opts);
    }
    if (\function_exists('\Node\HTTP\requestStrOptsImpl')) {
        return \Node\HTTP\requestStrOptsImpl($url, $opts);
    }
    throw new \RuntimeException('Node.HTTP.requestStrOptsImpl is not available.');
}

function requestUrlOptsImpl(mixed $url, object $opts): object
{
    if (\function_exists('\Node\HTTP\Ffi\requestUrlOptsImpl')) {
        return \Node\HTTP\Ffi\requestUrlOptsImpl($url, $opts);
    }
    if (\function_exists('\Node\HTTP\requestUrlOptsImpl')) {
        return \Node\HTTP\requestUrlOptsImpl($url, $opts);
    }
    throw new \RuntimeException('Node.HTTP.requestUrlOptsImpl is not available.');
}

function requestOptsImpl(object $opts): object
{
    if (\function_exists('\Node\HTTP\Ffi\requestOptsImpl')) {
        return \Node\HTTP\Ffi\requestOptsImpl($opts);
    }
    if (\function_exists('\Node\HTTP\requestOptsImpl')) {
        return \Node\HTTP\requestOptsImpl($opts);
    }
    throw new \RuntimeException('Node.HTTP.requestOptsImpl is not available.');
}

function getStrImpl(string $url): object
{
    if (\function_exists('\Node\HTTP\Ffi\getStrImpl')) {
        return \Node\HTTP\Ffi\getStrImpl($url);
    }
    if (\function_exists('\Node\HTTP\getStrImpl')) {
        return \Node\HTTP\getStrImpl($url);
    }
    throw new \RuntimeException('Node.HTTP.getStrImpl is not available.');
}

function getUrlImpl(mixed $url): object
{
    if (\function_exists('\Node\HTTP\Ffi\getUrlImpl')) {
        return \Node\HTTP\Ffi\getUrlImpl($url);
    }
    if (\function_exists('\Node\HTTP\getUrlImpl')) {
        return \Node\HTTP\getUrlImpl($url);
    }
    throw new \RuntimeException('Node.HTTP.getUrlImpl is not available.');
}

function getStrOptsImpl(string $url, object $opts): object
{
    if (\function_exists('\Node\HTTP\Ffi\getStrOptsImpl')) {
        return \Node\HTTP\Ffi\getStrOptsImpl($url, $opts);
    }
    if (\function_exists('\Node\HTTP\getStrOptsImpl')) {
        return \Node\HTTP\getStrOptsImpl($url, $opts);
    }
    throw new \RuntimeException('Node.HTTP.getStrOptsImpl is not available.');
}

function getUrlOptsImpl(mixed $url, object $opts): object
{
    if (\function_exists('\Node\HTTP\Ffi\getUrlOptsImpl')) {
        return \Node\HTTP\Ffi\getUrlOptsImpl($url, $opts);
    }
    if (\function_exists('\Node\HTTP\getUrlOptsImpl')) {
        return \Node\HTTP\getUrlOptsImpl($url, $opts);
    }
    throw new \RuntimeException('Node.HTTP.getUrlOptsImpl is not available.');
}

function getOptsImpl(object $opts): object
{
    if (\function_exists('\Node\HTTP\Ffi\getOptsImpl')) {
        return \Node\HTTP\Ffi\getOptsImpl($opts);
    }
    if (\function_exists('\Node\HTTP\getOptsImpl')) {
        return \Node\HTTP\getOptsImpl($opts);
    }
    throw new \RuntimeException('Node.HTTP.getOptsImpl is not available.');
}

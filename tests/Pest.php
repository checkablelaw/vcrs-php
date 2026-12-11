<?php

function vectors(): array
{
    $vectors = [];

    foreach (glob(Steddle\Vcrs\Vcrs::standard('vectors/*/*.json')) as $path) {
        $vectors[basename(dirname($path)).'/'.basename($path, '.json')] = [$path];
    }

    return $vectors;
}

function standardFile(string $path): string
{
    return Steddle\Vcrs\Vcrs::standard($path);
}

function template(string $name): string
{
    return Steddle\Vcrs\Vcrs::standard('templates/'.$name);
}

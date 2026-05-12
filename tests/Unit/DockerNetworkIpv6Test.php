<?php

it('creates standalone docker networks with ipv6 fallback', function () {
    $command = dockerNetworkCreateCommand('coolify');

    expect($command)
        ->toContain("docker network create --ipv6 --attachable 'coolify'")
        ->toContain("|| docker network create --attachable 'coolify'");
});

it('creates swarm docker networks with ipv6 fallback', function () {
    $command = dockerNetworkCreateCommand('coolify-overlay', isSwarm: true);

    expect($command)
        ->toContain("docker network create --driver overlay --ipv6 --attachable 'coolify-overlay'")
        ->toContain("|| docker network create --driver overlay --attachable 'coolify-overlay'");
});

it('escapes docker network names in ipv6 fallback commands', function () {
    $command = dockerNetworkCreateCommand("coolify'network");

    expect($command)
        ->toContain("'coolify'\\''network'")
        ->not->toContain("coolify'network");
});

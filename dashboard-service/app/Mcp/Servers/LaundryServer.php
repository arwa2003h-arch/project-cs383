<?php

namespace App\Mcp\Servers;

use App\Mcp\Prompts\ChooseServicePrompt;
use App\Mcp\Resources\ServicesResource;
use App\Mcp\Tools\CreateOrderTool;
use Laravel\Mcp\Server;
use Laravel\Mcp\Server\Attributes\Instructions;
use Laravel\Mcp\Server\Attributes\Name;
use Laravel\Mcp\Server\Attributes\Version;

#[Name('Fresh Laundry')]
#[Version('1.0.0')]
#[Instructions('Helps Fresh Laundry customers see the laundry services and prices and create orders. The user must send their login token.')]
class LaundryServer extends Server
{
    protected array $tools = [
        CreateOrderTool::class,
    ];

    protected array $resources = [
        ServicesResource::class,
    ];

    protected array $prompts = [
        ChooseServicePrompt::class,
    ];
}
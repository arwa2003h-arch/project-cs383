<?php

namespace App\Mcp\Prompts;

use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Attributes\Description;
use Laravel\Mcp\Server\Prompt;
use Laravel\Mcp\Server\Prompts\Argument;

#[Description('Suggests the best laundry service for what the customer needs.')]
class ChooseServicePrompt extends Prompt
{
    public function handle(Request $request): Response
    {
        $need = $request->get('need');

        return Response::text(
            'Look at the Fresh Laundry services and prices. '
            . 'The customer needs: ' . $need . '. '
            . 'Suggest the best service, show the total price, and ask if they want to create the order.'
        );
    }

    public function arguments(): array
    {
        return [
            new Argument('need', 'What the customer wants to wash, for example: 3 thobes', true),
        ];
    }
}
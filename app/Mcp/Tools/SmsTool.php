<?php

namespace App\Mcp\Tools;

use Illuminate\JsonSchema\JsonSchema;
use Laravel\Mcp\Request;
use Laravel\Mcp\Response;
use Laravel\Mcp\Server\Tool;

class SmsTool extends Tool
{
    /**
     * The tool's description.
     */
    protected string $description = <<<'MARKDOWN'
        Allows sending SMS messages to mobile phone numbers.
    MARKDOWN;

    /**
     * Handle the tool request.
     */
    public function handle(Request $request): Response
    {
        //
        $validated = $request->validate(
            [
                'to' => 'required|string',
                'message' => 'required|string',
            ],
        );

        

        return Response::text($request->user()->email.' pretended to send SMS to '.$validated['to'].': '.$validated['message']);
    }

    /**
     * Get the tool's input schema.
     *
     * @return array<string, \Illuminate\JsonSchema\JsonSchema>
     */
    public function schema(JsonSchema $schema): array
    {
        return [
            'to' => $schema->string()->description('The recipient phone number.')->required(),
            'message' => $schema->string()->description('The SMS message content.')->required(),
        ];
    }
}

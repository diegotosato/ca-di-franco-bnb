<?php

namespace App\Http\Controllers;

use App\Ai\Agents\AgentFranco;
use Illuminate\Http\Request;
use Laravel\Ai\Messages\Message;

class AgentController
{
    public function ask(Request $request)
    {
        $request->validate([
            "user-text" => ['required', 'string'],
            'conversation_id' => ['nullable', 'string', 'max:255'],
        ]);

        $messages = $request->session()->get('chat_history', []);

        $messages[] = [
            'role' => 'user',
            'content' => $request->input('user-text'),
        ];

        $response = (new AgentFranco)
            ->withMessages(
                collect($messages)
                    ->map(fn($message) => new Message(
                        $message['role'],
                        $message['content']
                    ))
                    ->all()
            )
            ->prompt($request->input('user-text'));

        $messages[] = [
            'role' => 'assistant',
            'content' => (string) $response,
        ];

        $request->session()->put('chat_history', $messages);

        dd($messages);

        return back()->with('chat_response', [
            'message' => (string) json_decode($response->{'franco'}),
        ]);
    }
}

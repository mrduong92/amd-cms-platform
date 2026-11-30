<?php

namespace App\Http\Controllers;

use App\Services\ZaloBot;
use Illuminate\Http\Request;

class ZaloWebhookController extends Controller
{
    public function __invoke(Request $request, ZaloBot $bot)
    {
        $secret = (string) config('services.zalo_bot.secret');
        if ($secret === '' || ! hash_equals($secret, (string) $request->header('X-Bot-Api-Secret-Token'))) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }
        $bot->handleUpdate((array) $request->input('result', []));

        return response()->json(['message' => 'Success']);
    }
}

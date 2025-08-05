<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AiLog;

class AIChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $question = $request->input('question');
        $lang = app()->getLocale();

        // AI logic here (stub)
        $answer = $lang == 'bn'
            ? 'এটি একটি ডেমো এআই বটের উত্তর।'
            : 'This is a demo answer from AI bot.';

        AiLog::create([
            'user_ip' => $request->ip(),
            'lang' => $lang,
            'question' => $question,
            'answer' => $answer
        ]);

        return response()->json(['answer' => $answer]);
    }
}

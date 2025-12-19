<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AiSuggestion;
use Carbon\Carbon;

class SuggestionController extends Controller
{
    public function index(Request $request)
    {
        $suggestions = AiSuggestion::where('user_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('suggestions.index', compact('suggestions'));
    }

    public function complete(Request $request, $id)
    {
        $suggestion = AiSuggestion::findOrFail($id);
        
        if ($suggestion->user_id !== $request->user()->id) {
            abort(403);
        }

        $suggestion->update([
            'is_completed' => true,
            'completed_at' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Suggestion marked as completed!');
    }
}
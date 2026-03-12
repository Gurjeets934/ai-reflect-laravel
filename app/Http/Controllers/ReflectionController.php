<?php

namespace App\Http\Controllers;

use App\Models\Reflection;
use Illuminate\Http\Request;

class ReflectionController extends Controller
{
    // Save reflection
   public function store(Request $request)
{
    $request->validate([
        'content' => 'required|string',
        'mood' => 'nullable|string'
    ]);

    $text = strtolower($request->content);

    // Simple AI logic
    $aiMood = "neutral";
    $aiScore = 0;
    $aiAdvice = "Keep reflecting daily.";

    if (str_contains($text, 'happy') || str_contains($text, 'great') || str_contains($text, 'productive')) {
        $aiMood = "positive";
        $aiScore = 8;
        $aiAdvice = "Keep doing what is working well today.";
    }

    if (str_contains($text, 'sad') || str_contains($text, 'tired') || str_contains($text, 'stressed')) {
        $aiMood = "negative";
        $aiScore = 3;
        $aiAdvice = "Take a break, rest and reset your mind.";
    }

    $reflection = Reflection::create([
        'user_id' => auth()->id(),
        'content' => $request->content,
        'mood' => $request->mood,
        'ai_mood' => $aiMood,
        'ai_score' => $aiScore,
        'ai_advice' => $aiAdvice
    ]);

    return response()->json([
        'message' => 'Reflection saved with AI analysis',
        'data' => $reflection
    ]);
}

    public function moodStats()
{
    $userId = auth()->id();

    $positive = Reflection::where('user_id', $userId)
                ->where('ai_mood', 'positive')
                ->count();

    $neutral = Reflection::where('user_id', $userId)
                ->where('ai_mood', 'neutral')
                ->count();

    $negative = Reflection::where('user_id', $userId)
                ->where('ai_mood', 'negative')
                ->count();

    return response()->json([
        'positive' => $positive,
        'neutral' => $neutral,
        'negative' => $negative
    ]);
}

public function weeklyMood()
{
    $userId = auth()->id();

    $reflections = Reflection::where('user_id', $userId)
        ->where('created_at', '>=', now()->subDays(7))
        ->orderBy('created_at')
        ->get(['created_at', 'ai_mood']);

    $result = [];

    foreach ($reflections as $reflection) {
        $date = $reflection->created_at->format('Y-m-d');
        $result[$date] = $reflection->ai_mood;
    }

    return response()->json($result);
}

public function summary()
{
    $userId = auth()->id();

    $positive = Reflection::where('user_id', $userId)
        ->where('ai_mood', 'positive')
        ->count();

    $neutral = Reflection::where('user_id', $userId)
        ->where('ai_mood', 'neutral')
        ->count();

    $negative = Reflection::where('user_id', $userId)
        ->where('ai_mood', 'negative')
        ->count();

    $total = $positive + $neutral + $negative;

    $dominant = "neutral";
    $advice = "Keep reflecting daily.";

    if ($positive >= $neutral && $positive >= $negative) {
        $dominant = "positive";
        $advice = "You seem to be doing well. Keep building positive habits.";
    }

    if ($negative >= $positive && $negative >= $neutral) {
        $dominant = "negative";
        $advice = "This week looks stressful. Consider taking time to rest and reset.";
    }

    return response()->json([
        "dominant_mood" => $dominant,
        "total_reflections" => $total,
        "advice" => $advice
    ]);
}

public function streak()
{
    $userId = auth()->id();

    $dates = Reflection::where('user_id', $userId)
        ->orderBy('created_at', 'desc')
        ->pluck('created_at')
        ->map(function ($date) {
            return $date->format('Y-m-d');
        })
        ->unique()
        ->values();

    $currentStreak = 0;
    $longestStreak = 0;
    $tempStreak = 0;

    $previousDate = null;

    foreach ($dates as $date) {

        if ($previousDate === null) {
            $tempStreak = 1;
        } else {

            $diff = strtotime($previousDate) - strtotime($date);
            $days = $diff / (60 * 60 * 24);

            if ($days == 1) {
                $tempStreak++;
            } else {
                $tempStreak = 1;
            }
        }

        $longestStreak = max($longestStreak, $tempStreak);
        $previousDate = $date;
    }

    $currentStreak = $tempStreak;

    return response()->json([
        "current_streak" => $currentStreak,
        "longest_streak" => $longestStreak
    ]);
}

public function dashboard()
{
    $userId = auth()->id();

    $totalReflections = Reflection::where('user_id', $userId)->count();

    $positive = Reflection::where('user_id', $userId)
        ->where('ai_mood', 'positive')
        ->count();

    $neutral = Reflection::where('user_id', $userId)
        ->where('ai_mood', 'neutral')
        ->count();

    $negative = Reflection::where('user_id', $userId)
        ->where('ai_mood', 'negative')
        ->count();

    $dominantMood = "neutral";

    if ($positive >= $neutral && $positive >= $negative) {
        $dominantMood = "positive";
    }

    if ($negative >= $positive && $negative >= $neutral) {
        $dominantMood = "negative";
    }

    return response()->json([
        "total_reflections" => $totalReflections,
        "dominant_mood" => $dominantMood,
        "mood_stats" => [
            "positive" => $positive,
            "neutral" => $neutral,
            "negative" => $negative
        ]
    ]);
}

    // Get user reflections
    public function index()
    {
        $reflections = Reflection::where('user_id', auth()->id())->latest()->get();

        return response()->json($reflections);
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */

    /**
     * Display the specified resource.
     */
    public function show(Reflection $reflection)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reflection $reflection)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $reflection = Reflection::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

    $reflection->update([
        'content' => $request->content,
        'mood' => $request->mood
    ]);

    return response()->json([
        'message' => 'Reflection updated successfully',
        'reflection' => $reflection
    ]);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $reflection = Reflection::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->firstOrFail();

    $reflection->delete();

    return response()->json([
        'message' => 'Reflection deleted successfully'
    ]);
}
}

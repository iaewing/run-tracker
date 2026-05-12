<?php

namespace App\Services\AI;

use App\Models\{Workout, Athlete, AIInsight};
use Illuminate\Support\Facades\Log;
use OpenAI;
use Anthropic;

class CoachService
{
    private array $providers;
    private string $defaultProvider;

    public function __construct()
    {
        $this->providers = [
            'openai' => new OpenAICoachProvider(),
            'anthropic' => new AnthropicCoachProvider(),
        ];
        
        $this->defaultProvider = config('ai.default_provider', 'openai');
    }

    /**
     * Analyze a workout and provide AI insights
     */
    public function analyzeWorkout(Workout $workout): array
    {
        $provider = $this->getProvider();
        
        try {
            $analysis = $provider->analyzeWorkout($workout);
            
            // Store insights in database
            $this->storeInsights($workout, $analysis);
            
            return $analysis;
        } catch (\Exception $e) {
            Log::error('AI workout analysis failed', [
                'workout_id' => $workout->id,
                'error' => $e->getMessage(),
            ]);
            
            return $this->getFallbackAnalysis($workout);
        }
    }

    /**
     * Generate personalized training recommendations
     */
    public function generateRecommendations(Athlete $athlete): array
    {
        $provider = $this->getProvider();
        
        try {
            $recommendations = $provider->generateRecommendations($athlete);
            
            // Store recommendations
            $this->storeRecommendations($athlete, $recommendations);
            
            return $recommendations;
        } catch (\Exception $e) {
            Log::error('AI recommendations failed', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage(),
            ]);
            
            return $this->getFallbackRecommendations($athlete);
        }
    }

    /**
     * Generate a training plan
     */
    public function generateTrainingPlan(Athlete $athlete, array $goals): array
    {
        $provider = $this->getProvider();
        
        try {
            $plan = $provider->generateTrainingPlan($athlete, $goals);
            
            // Store training plan
            $this->storeTrainingPlan($athlete, $plan);
            
            return $plan;
        } catch (\Exception $e) {
            Log::error('AI training plan generation failed', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage(),
            ]);
            
            return $this->getFallbackTrainingPlan($athlete, $goals);
        }
    }

    /**
     * Provide real-time coaching feedback
     */
    public function provideFeedback(Athlete $athlete, array $currentData): array
    {
        $provider = $this->getProvider();
        
        try {
            return $provider->provideFeedback($athlete, $currentData);
        } catch (\Exception $e) {
            Log::error('AI feedback failed', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage(),
            ]);
            
            return $this->getFallbackFeedback($currentData);
        }
    }

    /**
     * Get performance insights and trends
     */
    public function getPerformanceInsights(Athlete $athlete): array
    {
        $provider = $this->getProvider();
        
        try {
            return $provider->getPerformanceInsights($athlete);
        } catch (\Exception $e) {
            Log::error('AI performance insights failed', [
                'athlete_id' => $athlete->id,
                'error' => $e->getMessage(),
            ]);
            
            return $this->getFallbackInsights($athlete);
        }
    }

    private function getProvider(): CoachProviderInterface
    {
        $providerName = config('ai.provider', $this->defaultProvider);
        
        if (!isset($this->providers[$providerName])) {
            Log::warning("AI provider {$providerName} not found, using default");
            $providerName = $this->defaultProvider;
        }
        
        return $this->providers[$providerName];
    }

    private function storeInsights(Workout $workout, array $analysis): void
    {
        foreach ($analysis['insights'] ?? [] as $insight) {
            AIInsight::create([
                'athlete_id' => $workout->athlete_id,
                'workout_id' => $workout->id,
                'type' => $insight['type'],
                'content' => $insight['content'],
                'confidence' => $insight['confidence'] ?? 0.8,
                'category' => $insight['category'] ?? 'general',
                'data' => $insight['data'] ?? null,
            ]);
        }
    }

    private function storeRecommendations(Athlete $athlete, array $recommendations): void
    {
        // Implementation for storing recommendations
        // This would likely go into a recommendations table
    }

    private function storeTrainingPlan(Athlete $athlete, array $plan): void
    {
        // Implementation for storing training plan
        // This would likely go into a training_plans table
    }

    private function getFallbackAnalysis(Workout $workout): array
    {
        return [
            'insights' => [
                [
                    'type' => 'performance',
                    'content' => 'Great job completing your workout! Your pace was consistent.',
                    'confidence' => 0.7,
                    'category' => 'encouragement',
                ]
            ],
            'metrics' => [
                'overall_score' => $this->calculateBasicScore($workout),
                'improvement_areas' => $this->identifyBasicImprovements($workout),
            ],
        ];
    }

    private function getFallbackRecommendations(Athlete $athlete): array
    {
        return [
            'recommendations' => [
                'Focus on consistency with 3-4 workouts per week',
                'Include one interval session and one long run weekly',
                'Add strength training 2x per week for injury prevention',
            ],
            'next_workout' => [
                'type' => 'easy_run',
                'duration' => '30-40 minutes',
                'intensity' => 'conversational pace',
            ],
        ];
    }

    private function getFallbackTrainingPlan(Athlete $athlete, array $goals): array
    {
        return [
            'plan_name' => 'Basic Running Plan',
            'duration_weeks' => 8,
            'weekly_structure' => [
                'Monday' => 'Rest or cross-training',
                'Tuesday' => 'Easy run (30-45 min)',
                'Wednesday' => 'Intervals or tempo',
                'Thursday' => 'Easy run (30-40 min)',
                'Friday' => 'Rest',
                'Saturday' => 'Long run',
                'Sunday' => 'Recovery run or rest',
            ],
            'progression' => 'Increase long run distance by 10% weekly',
        ];
    }

    private function getFallbackFeedback(array $currentData): array
    {
        $feedback = [];
        
        if (isset($currentData['heart_rate']) && $currentData['heart_rate'] > 180) {
            $feedback[] = [
                'type' => 'warning',
                'message' => 'Your heart rate is quite high. Consider slowing down.',
                'priority' => 'high',
            ];
        }
        
        if (isset($currentData['pace']) && $currentData['pace'] < 6) { // sub-6 min/mile
            $feedback[] = [
                'type' => 'encouragement',
                'message' => 'Great pace! You\'re running strong today.',
                'priority' => 'low',
            ];
        }
        
        return $feedback;
    }

    private function getFallbackInsights(Athlete $athlete): array
    {
        $recentWorkouts = $athlete->workouts()->recent()->get();
        
        if ($recentWorkouts->isEmpty()) {
            return [
                'trend' => 'insufficient_data',
                'message' => 'Complete more workouts to see performance trends.',
            ];
        }
        
        $avgPace = $recentWorkouts->avg('duration_seconds') / $recentWorkouts->avg('distance_meters') * 1609.34;
        
        return [
            'trend' => 'stable',
            'avg_pace' => $this->formatPace($avgPace),
            'weekly_volume' => $recentWorkouts->sum('distance_meters') / 1609.34,
            'recommendation' => 'Continue with consistent training to see improvements.',
        ];
    }

    private function calculateBasicScore(Workout $workout): float
    {
        $score = 50; // Base score
        
        // Add points for duration
        $score += min($workout->duration_seconds / 120, 20); // Max 20 points
        
        // Add points for distance
        $score += min($workout->distance_meters / 500, 20); // Max 20 points
        
        // Add points for heart rate consistency
        if ($workout->avg_heart_rate && $workout->max_heart_rate) {
            $consistency = 1 - (($workout->max_heart_rate - $workout->avg_heart_rate) / $workout->max_heart_rate);
            $score += $consistency * 10; // Max 10 points
        }
        
        return min($score, 100);
    }

    private function identifyBasicImprovements(Workout $workout): array
    {
        $improvements = [];
        
        if ($workout->avg_heart_rate && $workout->avg_heart_rate > 170) {
            $improvements[] = 'Consider building aerobic base with more easy runs';
        }
        
        if ($workout->duration_seconds < 1800) { // Less than 30 minutes
            $improvements[] = 'Try to extend workout duration for better fitness gains';
        }
        
        if ($workout->distance_meters < 1609) { // Less than 1 mile
            $improvements[] = 'Focus on building distance gradually';
        }
        
        return $improvements;
    }

    private function formatPace(float $minutesPerMile): string
    {
        $minutes = floor($minutesPerMile);
        $seconds = round(($minutesPerMile - $minutes) * 60);
        return sprintf('%d:%02d', $minutes, $seconds);
    }
}

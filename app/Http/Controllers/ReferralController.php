<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReferralController extends Controller
{
    public function index()
    {
        $scenarios = [
            [
                'title' => 'Stroke Emergency',
                'condition' => 'Critical neurological case',
                'score' => 95
            ],
            [
                'title' => 'Fracture Case',
                'condition' => 'Orthopedic emergency',
                'score' => 60
            ],
            [
                'title' => 'Pediatric Emergency',
                'condition' => 'Child emergency case',
                'score' => 80
            ],
             [
                'title' => 'Covid 19',
                'condition' => 'healthy emergency case',
                'score' => 90
            ],
             [
                'title' => 'Ebola Emergency',
                'condition' => 'airborne emergency case',
                'score' => 20
            ],
             [
                'title' => 'Rape case',
                'condition' => 'rape case',
                'score' => 50
            ],
               [
                'title' => 'Stroke Emergency',
                'condition' => 'Critical neurological case',
                'score' => 95
            ],
            [
                'title' => 'Fracture Case',
                'condition' => 'Orthopedic emergency',
                'score' => 60
            ],
            [
                'title' => 'Pediatric Emergency',
                'condition' => 'Child emergency case',
                'score' => 80
            ],
             [
                'title' => 'Covid 19',
                'condition' => 'Child emergency case',
                'score' => 90
            ],
            [
                'title' => 'Ebola Emergency',
                'condition' => 'airborne emergency case',
                'score' => 20
            ],
             [
                'title' => 'Rape case',
                'condition' => 'rape case',
                'score' => 50
            ]
        ];

        return view('dashboard', compact('scenarios'));
    }
    public function simulate($id)
    {
        $scenarios = [
            [
                'title' => 'Stroke Emergency',
                'condition' => 'Critical neurological case',
                'score' => 95
            ],
            [
                'title' => 'Fracture Case',
                'condition' => 'Orthopedic emergency',
                'score' => 60
            ],
            [
                'title' => 'Pediatric Emergency',
                'condition' => 'Child emergency case',
                'score' => 80
            ],
             [
                'title' => 'Covid 19',
                'condition' => 'Child emergency case',
                'score' => 90
            ],
            [
                'title' => 'Ebola Emergency',
                'condition' => 'airborne emergency case',
                'score' => 20
            ],
             [
                'title' => 'Rape case',
                'condition' => 'rape case',
                'score' => 50
            ],
               [
                'title' => 'Stroke Emergency',
                'condition' => 'Critical neurological case',
                'score' => 95
            ],
            [
                'title' => 'Fracture Case',
                'condition' => 'Orthopedic emergency',
                'score' => 60
            ],
            [
                'title' => 'Pediatric Emergency',
                'condition' => 'Child emergency case',
                'score' => 80
            ],
             [
                'title' => 'Covid 19',
                'condition' => 'Child emergency case',
                'score' => 90
            ],
            [
                'title' => 'Ebola Emergency',
                'condition' => 'airborne emergency case',
                'score' => 20
            ],
             [
                'title' => 'Rape case',
                'condition' => 'rape case',
                'score' => 50
            ]
        ];

        $scenario = $scenarios[$id] ?? null;

        if (!$scenario) {
            return view('simulate', ['scenario' => null]);
        }

        $decision_log = [];

        $decision_log[] = "Case received: {$scenario['title']}";
        $decision_log[] = "Severity score: {$scenario['score']}";

        if ($scenario['score'] >= 90) {
            $hospital = 'Neurology ICU';
            $decision = 'CRITICAL - Immediate transfer required';
        } elseif ($scenario['score'] >= 70) {
            $hospital = 'General Emergency Unit';
            $decision = 'URGENT - Stabilize and refer';
        } else {
            $hospital = 'Orthopedic Unit';
            $decision = 'MODERATE - Schedule referral';
        }

        $token = 'REF-' . strtoupper(uniqid());
        $decision_log[] = "Token generated: $token";

        return view('simulate', compact(
            'scenario',
            'hospital',
            'decision',
            'decision_log',
            'token'
        ));
    }
}
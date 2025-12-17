<?php

namespace App\Controllers;

use App\Core\BaseController;
use App\Models\Lead;
use App\Models\LeadScore;
use App\Utilities\AIService;

class AIInsightsController extends BaseController
{
    private Lead $leadModel;
    private LeadScore $leadScoreModel;
    private AIService $aiService;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth();
        $this->requireRole([ROLE_ADMIN, ROLE_HEAD_MARKETER, ROLE_MARKETER]);

        $this->leadModel = new Lead();
        $this->leadScoreModel = new LeadScore();
        $this->aiService = new AIService();
    }

    public function index(): void
    {
        $db = $this->leadScoreModel->getDb();

        // Latest score per lead
        $latestScoresSql = "
            SELECT ls.lead_id, ls.score, ls.grade, ls.calculated_at, l.full_name, l.email, l.phone, l.status
            FROM lead_scores ls
            INNER JOIN leads l ON l.id = ls.lead_id
            INNER JOIN (
                SELECT lead_id, MAX(calculated_at) as latest
                FROM lead_scores
                GROUP BY lead_id
            ) t ON t.lead_id = ls.lead_id AND t.latest = ls.calculated_at
        ";
        $latestScores = $db->fetchAll($latestScoresSql);

        // Distribution counts
        $bands = ['hot' => 0, 'warm' => 0, 'cool' => 0, 'cold' => 0];
        $scoreSum = 0;
        $scoreCount = 0;
        foreach ($latestScores as $row) {
            $score = (int) $row['score'];
            $scoreSum += $score;
            $scoreCount++;
            if ($score >= 80) {
                $bands['hot']++;
            } elseif ($score >= 60) {
                $bands['warm']++;
            } elseif ($score >= 40) {
                $bands['cool']++;
            } else {
                $bands['cold']++;
            }
        }
        $avgScore = $scoreCount > 0 ? round($scoreSum / $scoreCount, 1) : 0;

        // Top leads
        $topLeads = $latestScores;
        usort($topLeads, fn($a, $b) => $b['score'] <=> $a['score']);
        $topLeads = array_slice($topLeads, 0, 5);

        // 6-month trend (avg per month)
        $trendSql = "
            SELECT DATE_FORMAT(calculated_at, '%Y-%m') as month, AVG(score) as avg_score, COUNT(*) as scored
            FROM lead_scores
            WHERE calculated_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY month
            ORDER BY month ASC
        ";
        $trend = $db->fetchAll($trendSql);

        // Simple recommendations
        $recommendations = [];
        if ($bands['hot'] > 0) {
            $recommendations[] = [
                'title' => 'Prioritize hot leads',
                'detail' => "{$bands['hot']} hot leads need immediate follow-up.",
                'severity' => 'high'
            ];
        }
        if (!empty($trend)) {
            $last = end($trend);
            $prev = count($trend) > 1 ? $trend[count($trend)-2] : null;
            if ($prev && $last['avg_score'] < $prev['avg_score']) {
                $recommendations[] = [
                    'title' => 'Score trend dipping',
                    'detail' => 'Average lead score declined vs previous month.',
                    'severity' => 'medium'
                ];
            }
        }
        if ($bands['cool'] + $bands['cold'] > 0) {
            $recommendations[] = [
                'title' => 'Re-engage cooler leads',
                'detail' => ($bands['cool'] + $bands['cold']) . ' leads need nurturing campaigns.',
                'severity' => 'low'
            ];
        }

        $this->render('ai-insights/index', [
            'pageTitle' => 'AI Insights',
            'avgScore' => $avgScore,
            'bands' => $bands,
            'topLeads' => $topLeads,
            'trend' => $trend,
            'recommendations' => $recommendations
        ]);
    }
}


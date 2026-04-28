<?php

namespace App\Controllers;

use App\Models\AssetModel;
use App\Models\VulnerabilityModel;
use App\Models\ThreatModel;
use App\Models\ControlsModel;
use App\Models\RiskAnalysisResultModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $assetModel = new AssetModel();
        $vulnModel = new VulnerabilityModel();
        $threatModel = new ThreatModel();
        $controlModel = new ControlsModel();
        $resultModel = new RiskAnalysisResultModel();

        $data = [
            'title' => 'Dashboard - Risk Analysis System',
            'totalAssets' => $assetModel->countAll(),
            'totalVulnerabilities' => $vulnModel->countAll(),
            'totalThreats' => $threatModel->countAll(),
            'totalControls' => $controlModel->countAll(),
            'totalValue' => $assetModel->getTotalValue(),
            'totalAnalyses' => $resultModel->countAll(),
            'recentAnalyses' => $resultModel->getRecentAnalyses(),
            'assetsByType' => [
                'tangible' => $assetModel->where('type', 'tangible')->countAllResults(),
                'intangible' => $assetModel->where('type', 'intangible')->countAllResults()
            ]
        ];

        return view('dashboard/index', $data);
    }
}

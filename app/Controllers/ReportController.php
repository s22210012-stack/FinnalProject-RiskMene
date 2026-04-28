<?php

namespace App\Controllers;

use App\Models\AssetModel;
use App\Models\VulnerabilityModel;
use App\Models\ThreatModel;
use App\Models\ControlsModel;
use App\Models\AssetVulnerabilityMatrixModel;
use App\Models\VulnerabilityThreatMatrixModel;
use App\Models\ThreatControlMatrixModel;
use App\Models\RiskAnalysisResultModel;
use App\Models\LogActivityModel;

class ReportController extends BaseController
{
    protected $assetModel;
    protected $vulnModel;
    protected $threatModel;
    protected $controlModel;
    protected $avMatrixModel;
    protected $vtMatrixModel;
    protected $tcMatrixModel;
    protected $resultModel;
    protected $activityLogModel;

    public function __construct()
    {
        $this->assetModel = new AssetModel();
        $this->vulnModel = new VulnerabilityModel();
        $this->threatModel = new ThreatModel();
        $this->controlModel = new ControlsModel();
        $this->avMatrixModel = new AssetVulnerabilityMatrixModel();
        $this->vtMatrixModel = new VulnerabilityThreatMatrixModel();
        $this->tcMatrixModel = new ThreatControlMatrixModel();
        $this->resultModel = new RiskAnalysisResultModel();
        $this->activityLogModel = new LogActivityModel();
    }

    public function fullAnalysis()
    {
        $impact = $this->calculateImpactAssetVuln();
$threatImportance = $this->calculateThreatImportance();

$controlValue = 
$this -> calculateControlValue ();



// TOTAL IMPACT
$impactTotal = 0;
foreach ($impact['impactData'] ?? [] as $item) {
    $impactTotal += $item['impact'] ?? 0;
}

// TOTAL THREAT
$threatTotal = 0;
foreach ($threatImportance['threatImportance'] ?? [] as $item) {
    $threatTotal += $item['importance'] ?? 0;
}

// =====================
// NORMALISASI
// =====================
$maxImpact = max(array_column($impact['impactData'], 'impact')) ?: 1;
$maxThreat = max(array_column($threatImportance['threatImportance'], 'importance')) ?: 1;

$impactScore = ($impactTotal / $maxImpact) * 100;
$likelihoodScore = ($threatTotal / $maxThreat) * 100;

// 🔥 IMPACT LEVEL
if ($impactScore < 20) {
    $impactLevel = 'Negligible';
} elseif ($impactScore < 40) {
    $impactLevel = 'Minor';
} elseif ($impactScore < 60) {
    $impactLevel = 'Moderate';
} elseif ($impactScore < 80) {
    $impactLevel = 'Significant';
} else {
    $impactLevel = 'Severe';
}

// 🔥 LIKELIHOOD
if ($likelihoodScore < 20) {
    $likelihoodLevel = 'Very Unlikely';
} elseif ($likelihoodScore < 40) {
    $likelihoodLevel = 'Unlikely';
} elseif ($likelihoodScore < 60) {
    $likelihoodLevel = 'Possible';
} elseif ($likelihoodScore < 80) {
    $likelihoodLevel = 'Likely';
} else {
    $likelihoodLevel = 'Very Likely';
}

        $data = [
            'title' => 'Laporan Analisis Risiko Lengkap',
            'assets' => $this->assetModel->findAll(),
            'vulnerabilities' => $this->vulnModel->findAll(),
            'threats' => $this->threatModel->findAll(),
            'controls' => $this->controlModel->findAll(),
            'impact' => $impact,
            'impactTotal' => $impactTotal,
            'threatImportance' => $threatImportance,
            'controlValue' => $controlValue,
            'analysisDate' => date('Y-m-d'),
            'threatTotal' => $threatTotal,
            // INI WAJIB ADA
            'impactLevel' => $impactLevel,
            'likelihoodLevel' => $likelihoodLevel,
        ];

        return view('report/analysis', $data);
    }

    private function calculateThreatImportanceData()
    {
        $impact = $this->avMatrixModel->calculateImpact();
        $vulnerabilities = $this->vulnModel->findAll();
        $threats = $this->threatModel->findAll();
        $matrix = $this->vtMatrixModel->getMatrixWithDetails();

        // Mapping impact per vulnerability
        $impactMap = [];
        foreach ($vulnerabilities as $vuln) {
            $impactMap[$vuln['id']] = $impact[$vuln['name']] ?? 0;
        }

        // Mapping coefficient
        $coeffMap = [];
        foreach ($matrix as $row) {
            $coeffMap[$row['vulnerability_id']][$row['threat_id']] = $row['coefficient'];
        }

        $threatImportance = [];
        foreach ($threats as $threat) {
            $total = 0;
            foreach ($vulnerabilities as $vuln) {
                $coeff = $coeffMap[$vuln['id']][$threat['id']] ?? 0;
                $total += (int)($impactMap[$vuln['id']] ?? 0) * $coeff;
            }
            $threatImportance[$threat['name']] = $total;
        }

        return $threatImportance;
    }

    private function calculateControlValueData()
    {
        $threatImportance = $this->calculateThreatImportanceData();
        $threats = $this->threatModel->findAll();
        $controls = $this->controlModel->findAll();
        $matrix = $this->tcMatrixModel->getMatrixWithDetails();

        // Mapping threat importance
        $threatImportanceMap = [];
        foreach ($threats as $threat) {
            $threatImportanceMap[$threat['id']] = $threatImportance[$threat['name']] ?? 0;
        }

        // Mapping effectiveness
        $effMap = [];
        foreach ($matrix as $row) {
            $effMap[$row['threat_id']][$row['control_id']] = $row['effectiveness'];
        }

        $controlValue = [];
        foreach ($controls as $control) {
            $total = 0;
            foreach ($threats as $threat) {
                $eff = $effMap[$threat['id']][$control['id']] ?? 0;
                $total += ($threatImportanceMap[$threat['id']] ?? 0) * $eff;
            }
            $controlValue[$control['name']] = $total;
        }

        return $controlValue;
    }

    public function saveAnalysis()
    {
        $impact = $this->avMatrixModel->calculateImpact();
        $threatImportance = $this->calculateThreatImportance();
        $controlValue = $this->calculateControlValue();

        $data = [
            'analysis_name'          => $this->request->getPost('analysis_name'),
            'analysis_date'          => $this->request->getPost('analysis_date'),
            'impact_json'            => json_encode($impact['impactData']),
            'threat_importance_json' => json_encode($threatImportance['threatImportance']), // ← ambil hanya datanya
            'control_value_json'     => json_encode($controlValue['controlValue']),
            'created_by'             => (int) session()->get('user_id'), // ← cast ke int
        ];
        // dd($data);

        if ($this->resultModel->save($data)) {
            // buat log aktivitas
            $this->activityLogModel->log(
                session()->get('user_id'),
                'Menyimpan hasil analisis risiko',
                null,
                $this->request->getIPAddress(),
                $this->request->getUserAgent()->getAgentString()
            );

            return redirect()->to('/report/history')->with('success', 'Analisis berhasil disimpan');
        } else {
            return redirect()->back()->with('error', 'Gagal menyimpan analisis');
        }
    }

    public function history()
    {
        $data = [
            'title' => 'Riwayat Analisis Risiko',
            'results' => $this->resultModel->select('risk_analysis_results.*, users.full_name as creator')
                                          ->join('users', 'users.id = risk_analysis_results.created_by', 'left')
                                          ->orderBy('analysis_date', 'DESC')
                                          ->findAll()
        ];

        return view('report/history', $data);
    }

    public function view($id)
    {
        $result = $this->resultModel->find($id);
        if (!$result) {
            return redirect()->to('/report/history')->with('error', 'Data tidak ditemukan');
        }

        $data = [
            'title' => 'Detail Analisis Risiko',
            'result' => $result,
            'impact' => json_decode($result['impact_json'], true),
            'threatImportance' => json_decode($result['threat_importance_json'], true),
            'controlValue' => json_decode($result['control_value_json'], true)
        ];

        return view('report/view', $data);
    }

    public function printReport($id)
    {
        $result = $this->resultModel->find($id);
        if (! $result) {
            return redirect()->to(base_url('report/history'))
                ->with('error', 'Data tidak ditemukan.');
        }

        // Ambil nama creator
        $creator = $this->resultModel
            ->select('risk_analysis_results.*, users.full_name as creator')
            ->join('users', 'users.id = risk_analysis_results.created_by', 'left')
            ->find($id);

        $data = [
            'result'           => $creator ?? $result,
            'impact'           => json_decode($result['impact_json'], true) ?? [],
            'threatImportance' => json_decode($result['threat_importance_json'], true) ?? [],
            'controlValue'     => json_decode($result['control_value_json'], true) ?? [],
        ];

        return view('report/print', $data);
    }

    public function calculateImpactAssetVuln()
    {
        $matrix = $this->avMatrixModel->getMatrixWithDetails();
        $vulnerabilities = $this->vulnModel->findAll();
        $assets = $this->assetModel->findAll();
        // Buat lookup koefisien dari $matrix → hasil getMatrixWithDetails()
        // format: $coeffMap[asset_id][vulnerability_id] = coefficient
        $coeffMap = [];
        foreach ($matrix as $row) {
            $coeffMap[$row['asset_id']][$row['vulnerability_id']] = (int) $row['coefficient'];
        }

        $impactData = [];
        foreach ($vulnerabilities as $vuln) {
            $total = 0;
            foreach ($assets as $asset) {
                $coef   = $coeffMap[$asset['id']][$vuln['id']] ?? 0;
                $total += $asset['value'] * $coef;
            }
            $impactData[] = [
                'name'     => $vuln['name'],
                'category' => $vuln['category'] ?? '',
                'impact'   => $total,
            ];
        }

        // Urutkan dari impact tertinggi
        // usort($impactData, fn ($a, $b) => $b['impact'] <=> $a['impact']);
        $maxImpact = !empty($impactData) ? $impactData[0]['impact'] : 1;


        return [
            'maxImpact' => $maxImpact,
            'impactData' => $impactData,
            'coeffMap' => $coeffMap
        ];
    }

    public function calculateThreatImportance()
    {
        // Ambil impact per kerentanan dari method sebelumnya
        $assetVulnResult = $this->calculateImpactAssetVuln();
        $impactData      = $assetVulnResult['impactData'];

        // Buat lookup impact per vulnerability name → lebih aman pakai id
        // Kita perlu impact per vuln_id, bukan nama — ambil ulang dengan id
        $vulnerabilities = $this->vulnModel->findAll();
        $threats         = $this->threatModel->findAll();

        // Map impact per vuln_id
        // impactData dibangun urut sama dengan $vulnerabilities (foreach berurutan)
        $impactPerVuln = [];
        foreach ($vulnerabilities as $i => $vuln) {
            $impactPerVuln[$vuln['id']] = $impactData[$i]['impact'] ?? 0;
        }

        // Ambil matriks kerentanan vs ancaman
        $vtMatrix = $this->vtMatrixModel->getMatrixWithDetails();

        // Buat lookup koefisien: vtCoeffMap[vuln_id][threat_id] = coefficient
        $vtCoeffMap = [];
        foreach ($vtMatrix as $row) {
            $vtCoeffMap[$row['vulnerability_id']][$row['threat_id']] = (int) $row['coefficient'];
        }

        // Hitung kepentingan per ancaman
        // Threat Importance = Σ (impact_kerentanan × koefisien_vuln_threat)
        $threatImportance = [];
        foreach ($threats as $threat) {
            $total = 0;
            foreach ($vulnerabilities as $vuln) {
                $coef   = $vtCoeffMap[$vuln['id']][$threat['id']] ?? 0;
                $total += ($impactPerVuln[$vuln['id']] ?? 0) * $coef;
            }
            $threatImportance[] = [
                'id'         => $threat['id'],
                'name'       => $threat['name'],
                'category'   => $threat['category'] ?? '',
                'importance' => $total,
            ];
        }

        // Urutkan dari kepentingan tertinggi
        // usort($threatImportance, fn ($a, $b) => $b['importance'] <=> $a['importance']);
        $maxImportance = !empty($threatImportance) ? $threatImportance[0]['importance'] : 1;

        return [
            'threatImportance' => $threatImportance,
            'maxImportance'    => $maxImportance,
            'vtCoeffMap'       => $vtCoeffMap,
            'impactPerVuln'    => $impactPerVuln,
        ];
    }

    public function calculateControlValue()
    {
        $threatControlMatrix = $this->tcMatrixModel->getMatrixWithDetails();
        $threats = $this->threatModel->findAll();
        $controls = $this->controlModel->findAll();

        // Buat lookup koefisien: tcCoeffMap[threat_id][control_id] = effectiveness
        $tcCoeffMap = [];
        foreach ($threatControlMatrix as $row) {
            $tcCoeffMap[$row['threat_id']][$row['control_id']] = (int) $row['effectiveness'];
        }

        // Hitung nilai kontrol
        // Control Value = Σ (kepentingan_ancaman × efektivitas_kontrol)
        $controlValue = [];
        foreach ($controls as $control) {
            $total = 0;
            foreach ($threats as $threat) {
                $coef   = $tcCoeffMap[$threat['id']][$control['id']] ?? 0;
                // Ambil kepentingan ancaman dari method
                $threatImportance = $this->calculateThreatImportance();
                $threatImp = 0;
                foreach ($threatImportance['threatImportance'] as $ti) {
                    if ($ti['id'] == $threat['id']) {
                        $threatImp = $ti['importance'];
                        break;
                    }
                }
                $total += $threatImp * $coef;
            }

            $controlValue[] = [
                'id' => $control['id'],
                'name' => $control['name'],
                'category' => $control['category'] ?? '',
                'value' => $total,
            ];
        }

        $maxControlValue = !empty($controlValue) ? $controlValue[0]['value'] : 1;

        return [
           'controlValue' => $controlValue,
           'tcCoeffMap' => $tcCoeffMap,
           'maxControlValue' => $maxControlValue
        ];
    }
}

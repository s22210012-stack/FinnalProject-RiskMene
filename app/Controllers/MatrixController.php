<?php

namespace App\Controllers;

use App\Models\AssetModel;
use App\Models\VulnerabilityModel;
use App\Models\ThreatModel;
use App\Models\ControlsModel;
use App\Models\AssetVulnerabilityMatrixModel;
use App\Models\VulnerabilityThreatMatrixModel;
use App\Models\ThreatControlMatrixModel;

class MatrixController extends BaseController
{
    protected $assetModel;
    protected $vulnModel;
    protected $threatModel;
    protected $controlModel;
    protected $avMatrixModel;
    protected $vtMatrixModel;
    protected $tcMatrixModel;

    public function __construct()
    {
        $this->assetModel = new AssetModel();
        $this->vulnModel = new VulnerabilityModel();
        $this->threatModel = new ThreatModel();
        $this->controlModel = new ControlsModel();
        $this->avMatrixModel = new AssetVulnerabilityMatrixModel();
        $this->vtMatrixModel = new VulnerabilityThreatMatrixModel();
        $this->tcMatrixModel = new ThreatControlMatrixModel();
    }

    public function assetVulnerability()
    {
        $impactData = $this->avMatrixModel->calculateImpact();

        $data = [
            'title' => 'Matriks Aset vs Kerentanan',
            'assets' => $this->assetModel->findAll(),
            'vulnerabilities' => $this->vulnModel->findAll(),
            'matrix' => $this->avMatrixModel->getMatrixWithDetails(),
            'analysisDate' => $this->avMatrixModel->getLatestAnalysisDate(),
            'impactData' => $impactData
        ];

        return view('matrix/asset_vulnerability', $data);
    }

    // Hitung impact per kerentanan
    // Impact = Σ (nilai_aset × koefisien) untuk setiap aset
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

    public function saveAssetVulnerability()
    {
        $assets = $this->assetModel->findAll();
        $vulnerabilities = $this->vulnModel->findAll();
        $analysisDate = $this->request->getPost('analysis_date') ?: date('Y-m-d');

        // Delete existing matrix for this date
        $this->avMatrixModel->where('analysis_date', $analysisDate)->delete();

        // Save new matrix
        foreach ($assets as $asset) {
            foreach ($vulnerabilities as $vuln) {
                $coefficient = $this->request->getPost("coeff_{$asset['id']}_{$vuln['id']}") ?: 0;

                $this->avMatrixModel->insert([
                    'asset_id' => $asset['id'],
                    'vulnerability_id' => $vuln['id'],
                    'coefficient' => $coefficient,
                    'analysis_date' => $analysisDate,
                    'created_by' => session()->get('user_id')
                ]);
            }
        }

        // Log activity
        $logModel = new \App\Models\LogActivityModel();
        $logModel->log(
            session()->get('user_id'),
            'save_matrix',
            'Saved Asset-Vulnerability matrix for date: ' . $analysisDate,
            $this->request->getIPAddress(),
            $this->request->getUserAgent()->getAgentString()
        );

        return redirect()->back()->with('success', 'Matriks Aset vs Kerentanan berhasil disimpan');
    }

    public function vulnerabilityThreat()
    {
        $matrix = $this->vtMatrixModel->getMatrixWithDetails();
        // Buat lookup koefisien dari $matrix → hasil getMatrixWithDetails()
        // format: $coeffMap[threat_id][vulnerability_id] = coefficient
        $coeffMap = [];
        foreach ($matrix as $row) {
            $coeffMap[$row['threat_id']][$row['vulnerability_id']] = (int) $row['coefficient'];
        }

        $calcImpactAssetVuln = $this->avMatrixModel->calculateImpact();

        $data = [
            'title' => 'Matriks Kerentanan vs Ancaman',
            'vulnerabilities' => $this->vulnModel->findAll(),
            'threats' => $this->threatModel->findAll(),
            'matrix' => $this->vtMatrixModel->getMatrixWithDetails(),
            'analysisDate' => $this->vtMatrixModel->getLatestAnalysisDate(),
            'coeffMap' => $coeffMap,
            'calcImpactAssetVuln' => $calcImpactAssetVuln,
            'calcThreatImportance' => $this->calculateThreatImportance()
        ];

        return view('matrix/vulnerability_threat', $data);
    }

    // Hitung Kepentingan Ancaman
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

    public function saveVulnerabilityThreat()
    {
        $vulnerabilities = $this->vulnModel->findAll();
        $threats = $this->threatModel->findAll();
        $analysisDate = $this->request->getPost('analysis_date') ?: date('Y-m-d');

        $this->vtMatrixModel->where('analysis_date', $analysisDate)->delete();

        foreach ($vulnerabilities as $vuln) {
            foreach ($threats as $threat) {
                $coefficient = $this->request->getPost("coeff_{$vuln['id']}_{$threat['id']}") ?: 0;

                $this->vtMatrixModel->insert([
                    'vulnerability_id' => $vuln['id'],
                    'threat_id' => $threat['id'],
                    'coefficient' => $coefficient,
                    'analysis_date' => $analysisDate,
                    'created_by' => session()->get('user_id')
                ]);
            }
        }

        return redirect()->back()->with('success', 'Matriks Kerentanan vs Ancaman berhasil disimpan');
    }

    public function threatControl()
    {
        $calculateControlValue = $this->calculateControlValue();

        $data = [
            'title' => 'Matriks Ancaman vs Kontrol',
            'threats' => $this->threatModel->findAll(),
            'controls' => $this->controlModel->findAll(),
            'matrix' => $this->tcMatrixModel->getMatrixWithDetails(),
            'analysisDate' => $this->tcMatrixModel->getLatestAnalysisDate(),
            'calcImpactAssetVuln' => $this->avMatrixModel->calculateImpact(),
            'calcThreatImportance' => $this->calculateThreatImportance(),
            'coeffMap' => $calculateControlValue['tcCoeffMap'],
            'calcControlValue' => $calculateControlValue['controlValue'],
            'maxControlValue' => $calculateControlValue['maxControlValue']
        ];

        return view('matrix/threat_control', $data);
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

    public function saveThreatControl()
    {
        $threats = $this->threatModel->findAll();
        $controls = $this->controlModel->findAll();
        $analysisDate = $this->request->getPost('analysis_date') ?: date('Y-m-d');

        $this->tcMatrixModel->where('analysis_date', $analysisDate)->delete();

        // $effectiveness = [];
        foreach ($threats as $threat) {
            foreach ($controls as $control) {
                $effectiveness = $this->request->getPost("coeff_{$threat['id']}_{$control['id']}") ?: 0;

                $this->tcMatrixModel->insert([
                    'threat_id' => $threat['id'],
                    'control_id' => $control['id'],
                    'effectiveness' => $effectiveness,
                    'analysis_date' => $analysisDate,
                    'created_by' => session()->get('user_id')
                ]);
            }
        }

        // dd($effectiveness);

        // Log activity
        $logModel = new \App\Models\LogActivityModel();
        $logModel->log(
            session()->get('user_id'),
            'save_matrix',
            'Saved Threat-Control matrix for date: ' . $analysisDate,
            $this->request->getIPAddress(),
            $this->request->getUserAgent()->getAgentString()
        );

        return redirect()->back()->with('success', 'Matriks Ancaman vs Kontrol berhasil disimpan');
    }
}

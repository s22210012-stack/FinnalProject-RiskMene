<?php

namespace App\Controllers;

class FullAnalysis extends BaseController
{
    public function index()
    {
        helper('risk'); // load helper

        // DATA SEMENTARA (nanti bisa dari database)
        $data['threats'] = [
            [
                'name' => 'SQL Injection',
                'likelihood' => 4,
                'impact' => 5
            ],
            [
                'name' => 'DDoS',
                'likelihood' => 3,
                'impact' => 4
            ],
            [
                'name' => 'Phishing',
                'likelihood' => 5,
                'impact' => 3
            ]
        ];

        return view('full_analysis', $data);
    }
}
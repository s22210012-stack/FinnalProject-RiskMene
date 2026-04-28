<?php

function getRiskLevel($likelihood, $impact)
{
    $matrix = [
        ["Low","Low","Low Med","Medium","Medium"],
        ["Low","Low Med","Low Med","Medium","Med High"],
        ["Low","Low Med","Medium","Med High","Med High"],
        ["Low","Low Med","Medium","Med High","High"],
        ["Low Med","Medium","Med High","High","High"]
    ];

    return $matrix[$likelihood - 1][$impact - 1];
}

function getColor($level)
{
    switch ($level) {
        case "High": return "red";
        case "Med High": return "orange";
        case "Medium": return "yellow";
        default: return "green";
    }
}
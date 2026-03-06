<?php

require_once __DIR__ . '/vendor/autoload.php';

use Ilovepdf\PdfocrTask;

header("Content-Type: application/json");

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["error" => "Only POST requests allowed"]);
    exit;
}

// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input["file_base64"])) {
    http_response_code(400);
    echo json_encode(["error" => "file_base64 missing"]);
    exit;
}

try {

    // Decode Base64 PDF
    $pdfData = base64_decode($input["file_base64"]);
    // Save input file
    $inputFile = __DIR__ . "/storage/input/input.pdf";
    error_log("Saving PDF to: " . $inputFile);
    error_log("PDF Data: " . $pdfData);
    file_put_contents($inputFile, $pdfData);

    // Initialize OCR task
    $task = new PdfocrTask(
        "project_public_9ad9f2f8a57ab23c58715152ed5b9a43_wlLSX1a8afd3266d86efde1ed14d96bbf7dca",
        "secret_key_4e684d810fce978dc219117748cf2362_rmEyd76476a2abc09b6acf0f2dadd12b87b08",
        true
    );

    // Upload file
    $task->addFile($inputFile);

    // Process OCR
    $task->execute();

    // Download result
    $outputDir = __DIR__ . "/storage/output";
    error_log("Downloading to: " . $outputDir);
    $task->download($outputDir);
    error_log("Downloaded to: " . $outputDir);
    // Find the downloaded file
    $files = glob($outputDir . "/*.pdf");
    $resultFile = end($files);

    // Convert result to base64
    $resultBase64 = base64_encode(file_get_contents($resultFile));

    echo json_encode([
        "ocr_pdf_base64" => $resultBase64
    ]);

} catch (Exception $e) {

    http_response_code(500);
    echo json_encode([
        "error" => $e->getMessage()
    ]);
}
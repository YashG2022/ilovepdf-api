<?php

require_once('C:\Users\cynix\Desktop\pdfocr\vendor\autoload.php');

use Ilovepdf\PdfocrTask;

try {

    echo "Creating OCR task...\n";

    $myTask = new PdfocrTask(
        'project_public_82070ac0ad5d15c06208d99ac78f8619_iPKlq99628a28e4d40ab261a05ea2b93a8e32',
        'secret_key_578dc9705a76ded7faa8e29297468877_-UbqR713cb55f2f2882267289b549bad07170',
        true
    );

    echo "Task created\n";

    $filePath = 'C:\Users\cynix\Desktop\pdfocr\storage\input\input.pdf';

    if (!file_exists($filePath)) {
        throw new Exception("File does not exist: " . $filePath);
    }

    echo "Adding file...\n";

    $myTask->addFile($filePath);

    echo "Executing OCR...\n";

    $myTask->execute();

    echo "Downloading result...\n";

    $myTask->download('C:\Users\cynix\Desktop\pdfocr\output');

    echo "OCR completed successfully\n";

} catch (Exception $e) {

    echo "ERROR:\n";
    echo $e->getMessage() . "\n";
}
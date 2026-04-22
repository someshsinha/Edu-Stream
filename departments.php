<?php
session_start();
// Load XML and XSL files
$xml = new DOMDocument();
$xml->load('departments.xml');

$xsl = new DOMDocument();
$xsl->load('departments.xsl');

// Configure the transformer
$proc = new XSLTProcessor();
$proc->importStyleSheet($xsl);

// Transform XML to HTML
$transformedHTML = $proc->transformToXML($xml);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Departments - Edu-Stream</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Edu-Stream: College Departments</h1>
    </header>
    <?php include 'nav.php'; ?>
    <main>
        <div class="container">
            <h2>Static Department Information (via XML/XSLT)</h2>
            <div style="margin-top: 1rem;">
                <?php echo $transformedHTML; ?>
            </div>
        </div>
    </main>
    <footer>
    </footer>
</body>
</html>

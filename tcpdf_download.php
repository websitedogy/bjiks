<?php
// Download TCPDF library
$zip_url = 'https://github.com/tecnickcom/TCPDF/archive/refs/tags/6.6.5.zip';
$zip_file = 'tcpdf.zip';
$extract_dir = 'tcpdf';

echo "<h2>Downloading TCPDF Library...</h2>";

// Download the zip file
file_put_contents($zip_file, file_get_contents($zip_url));
echo "<p>Downloaded TCPDF zip file</p>";

// Extract the zip file
$zip = new ZipArchive();
if ($zip->open($zip_file) === TRUE) {
    // Create tcpdf directory if it doesn't exist
    if (!is_dir($extract_dir)) {
        mkdir($extract_dir, 0755, true);
    }
    
    // Extract contents
    $zip->extractTo($extract_dir);
    $zip->close();
    echo "<p>Extracted TCPDF library</p>";
    
    // Move the actual TCPDF files to tcpdf directory
    $source_dir = $extract_dir . '/TCPDF-6.6.5';
    if (is_dir($source_dir)) {
        $files = scandir($source_dir);
        foreach ($files as $file) {
            if ($file !== '.' && $file !== '..') {
                rename($source_dir . '/' . $file, $extract_dir . '/' . $file);
            }
        }
        rmdir($source_dir);
        echo "<p>Moved TCPDF files to correct location</p>";
    }
    
    // Clean up
    unlink($zip_file);
    echo "<p>Cleaned up temporary files</p>";
    
    echo "<h3>TCPDF Library Installation Complete!</h3>";
    echo "<p>The library is now available in the 'tcpdf' directory.</p>";
    echo "<p><a href='article-detail.php?id=1'>Test PDF generation</a></p>";
    
} else {
    echo "<p>Error: Failed to extract TCPDF library</p>";
}
?>

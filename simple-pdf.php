<?php
// Simple PDF Generator for BJIKS Articles
require_once 'pages/db.php';

// Get article ID from URL
$article_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$article_id) {
    die('Invalid article ID');
}

// Fetch article from database
$article = null;
try {
    $stmt = $conn->prepare("
        SELECT id, title, slug, content, excerpt, author_name, category, published_at, created_at, updated_at, view_count
        FROM issues 
        WHERE id = ? AND status = 'published'
    ");
    $stmt->bind_param("i", $article_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $article = $result->fetch_assoc();
    
    if (!$article) {
        die('Article not found');
    }
} catch (Exception $e) {
    die('Error loading article: ' . $e->getMessage());
}

// Generate PDF content
$pdf_content = generatePDFContent($article);

// Set headers for PDF download
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="BJIKS_Article_' . $article_id . '_' . date('Y-m-d') . '.pdf"');
header('Cache-Control: private, max-age=0, must-revalidate');
header('Pragma: public');

// Output PDF content
echo $pdf_content;
exit();

function generatePDFContent($article) {
    // Create a simple PDF using basic PDF structure
    $content = '';
    
    // PDF Header (simplified)
    $content = '%PDF-1.4
1 0 obj
<<
/Type /Catalog
/Pages 2 0 R
>>
endobj

2 0 obj
<<
/Type /Pages
/Kids [3 0 R]
/Count 1
>>
endobj

3 0 obj
<<
/Type /Page
/Parent 2 0 R
/MediaBox [0 0 612 792]
/Contents 4 0 R
/Resources <<
/Font <<
/F1 5 0 R
>>
>>
>>
endobj

4 0 obj
<<
/Length ' . strlen($article['content']) . '
>>
stream
BT
/F1 12 Tf
72 720 Td
(' . str_replace("\n", ') Tj\n/Tj\n(', addslashes($article['title'])) . ') Tj
ET
endstream
endobj

5 0 obj
<<
/Type /Font
/Subtype /Type1
/BaseFont /Helvetica
>>
endobj

xref
0 6
0000000000 65535 f 
0000000009 00000 n 
0000000058 00000 n 
0000000115 00000 n 
0000000200 00000 n 
0000000300 00000 n 
trailer
<<
/Size 6
/Root 1 0 R
>>
startxref
400
%%EOF';
    
    return $content;
}
?>

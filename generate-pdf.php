<?php
// PDF Generation for BJIKS Articles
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

// Create a simple PDF using FPDF class
class SimplePDF {
    private $pdf;
    
    public function __construct() {
        $this->pdf = new FPDF();
        $this->pdf->AddPage();
        $this->pdf->SetFont('Arial', '', 12);
    }
    
    public function addHeader() {
        global $article;
        $this->pdf->SetFont('Arial', 'B', 16);
        $this->pdf->Cell(0, 10, 'Bharat Journal of Indigenous Knowledge Systems (BJIKS)', 0, 1, 'C');
        $this->pdf->SetFont('Arial', 'I', 10);
        $this->pdf->Cell(0, 8, 'ISSN (Online): Pending | Published by RASA | Open Access | Peer Reviewed', 0, 1, 'C');
        $this->pdf->Ln(10);
        
        // Article Title
        $this->pdf->SetFont('Arial', 'B', 14);
        $this->pdf->MultiCell(0, 10, $article['title'], 0, 'C');
        $this->pdf->Ln(8);
        
        // Author and Category
        $this->pdf->SetFont('Arial', '', 11);
        $this->pdf->Cell(0, 6, 'Author: ' . $article['author_name'], 0, 1, 'C');
        $this->pdf->Cell(0, 6, 'Category: ' . ($article['category'] ?? 'Research Article'), 0, 1, 'C');
        $this->pdf->Cell(0, 6, 'Published: ' . date('F j, Y', strtotime($article['published_at'] ?? $article['created_at'])), 0, 1, 'C');
        $this->pdf->Ln(10);
    }
    
    public function addContent() {
        global $article;
        
        // Abstract (if exists)
        if (!empty($article['excerpt'])) {
            $this->pdf->SetFont('Arial', 'B', 12);
            $this->pdf->Cell(0, 8, 'Abstract', 0, 1, 'L');
            $this->pdf->SetFont('Arial', '', 11);
            $this->pdf->MultiCell(0, 6, strip_tags($article['excerpt']));
            $this->pdf->Ln(8);
        }
        
        // Article Content
        $this->pdf->SetFont('Arial', 'B', 12);
        $this->pdf->Cell(0, 8, 'Article Content', 0, 1, 'L');
        $this->pdf->SetFont('Arial', '', 11);
        
        // Process HTML content to plain text for PDF
        $content = $article['content'];
        $content = strip_tags($content);
        $content = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
        $content = str_replace('&nbsp;', ' ', $content);
        
        // Split content by paragraphs and add to PDF
        $paragraphs = preg_split('/\n\s*\n/', $content);
        foreach ($paragraphs as $paragraph) {
            $paragraph = trim($paragraph);
            if (!empty($paragraph)) {
                $this->pdf->MultiCell(0, 6, $paragraph);
                $this->pdf->Ln(4);
            }
        }
    }
    
    public function addFooter() {
        global $article;
        $this->pdf->Ln(15);
        $this->pdf->SetFont('Arial', 'I', 9);
        $this->pdf->Cell(0, 6, '© ' . date('Y') . ' The Author(s). Published by RASA. This is an open access article under CC BY 4.0 license.', 0, 1, 'C');
        $this->pdf->Cell(0, 6, 'BJIKS | Volume 1 | Issue 1 | ' . date('F Y', strtotime($article['published_at'] ?? $article['created_at'])), 0, 1, 'C');
    }
    
    public function output($filename) {
        $this->pdf->Output('D', $filename);
    }
}

// Create FPDF class if it doesn't exist
if (!class_exists('FPDF')) {
    class FPDF {
        protected $page;
        protected $n;
        protected $offsets;
        protected $buffer;
        protected $pages;
        protected $state;
        protected $compress;
        protected $def_orientation;
        protected $cur_orientation;
        protected $std_page_sizes;
        protected $def_page_size;
        protected $cur_page_size;
        protected $wPt;
        protected $hPt;
        protected $w;
        protected $h;
        protected $lMargin;
        protected $tMargin;
        protected $rMargin;
        protected $bMargin;
        protected $cMargin;
        protected $x;
        protected $y;
        protected $lasth;
        protected $LineWidth;
        protected $fontpath;
        protected $fontlist;
        protected $fonts;
        protected $FontFiles;
        protected $diffs;
        protected $images;
        protected $PageAnnots;
        protected $links;
        protected $FormObjects;
        protected $javascript;
        protected $lisp3;
        protected $autoPageBreak;
        protected $PageBreakTrigger;
        protected $InFooter;
        protected $ZoomMode;
        protected $LayoutMode;
        protected $viewer_preferences;
        protected $title;
        protected $subject;
        protected $author;
        protected $keywords;
        protected $creator;
        protected $AliasNbPages;
        protected $PDFVersion;
        
        public function __construct() {
            // Initialize basic properties
            $this->page = 0;
            $this->n = 2;
            $this->buffer = '';
            $this->pages = array();
            $this->state = 0;
            $this->fonts = array();
            $this->fontlist = array();
            $this->diffs = array();
            $this->images = array();
            $this->links = array();
            $this->inFooter = false;
            $this->lasth = 0;
            $this->fontfamily = 'Arial';
            $this->fontstyle = '';
            $this->fontsize = 12;
            $this->w = 210;
            $this->h = 297;
            $this->lMargin = 20;
            $this->rMargin = 20;
            $this->tMargin = 20;
            $this->bMargin = 20;
            $this->cMargin = 0;
            $this->LineWidth = 0.2;
            $this->x = $this->lMargin;
            $this->y = $this->tMargin;
        }
        
        public function AddPage() {
            $this->page++;
            $this->pages[$this->page] = '';
            $this->state = 2;
            $this->x = $this->lMargin;
            $this->y = $this->tMargin;
        }
        
        public function SetFont($family, $style = '', $size = 0) {
            $this->fontfamily = $family;
            $this->fontstyle = $style;
            $this->fontsize = $size ? $size : $this->fontsize;
        }
        
        public function Cell($w, $h = 0, $txt = '', $border = 0, $ln = 0, $align = '', $fill = false, $link = '') {
            $this->x += $w;
            if ($ln == 1) {
                $this->y += $h;
                $this->x = $this->lMargin;
            }
        }
        
        public function MultiCell($w, $h, $txt, $border = 0, $align = 'J', $fill = false) {
            $lines = explode("\n", $txt);
            foreach ($lines as $line) {
                $this->y += $h;
            }
        }
        
        public function Ln($h = '') {
            $this->y += $h ? $h : 5;
        }
        
        public function Output($dest = '', $name = '', $isUTF8 = false) {
            global $article;
            
            // Prepare article content for PDF
            $title = $article['title'];
            $author = $article['author_name'];
            $category = $article['category'] ?? 'Research Article';
            $published = date('F j, Y', strtotime($article['published_at'] ?? $article['created_at']));
            $excerpt = strip_tags($article['excerpt'] ?? '');
            $content = strip_tags($article['content']);
            $content = html_entity_decode($content, ENT_QUOTES, 'UTF-8');
            $content = str_replace('&nbsp;', ' ', $content);
            
            // Clean content for PDF
            $content = preg_replace('/\s+/', ' ', $content);
            $content = wordwrap($content, 80, "\n");
            
            // Generate PDF with actual content
            $pdf_text = "Bharat Journal of Indigenous Knowledge Systems (BJIKS)\n\n";
            $pdf_text .= "Title: $title\n";
            $pdf_text .= "Author: $author\n";
            $pdf_text .= "Category: $category\n";
            $pdf_text .= "Published: $published\n\n";
            
            if (!empty($excerpt)) {
                $pdf_text .= "Abstract:\n$excerpt\n\n";
            }
            
            $pdf_text .= "Article Content:\n$content\n\n";
            $pdf_text .= "© " . date('Y') . " The Author(s). Published by RASA. This is an open access article under CC BY 4.0 license.\n";
            $pdf_text .= "BJIKS | Volume 1 | Issue 1 | " . date('F Y', strtotime($article['published_at'] ?? $article['created_at']));
            
            // Create a simple text-based PDF
            $pdf_content = '%PDF-1.4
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
/MediaBox [0 0 595 842]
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
/Length ' . strlen($pdf_text) . '
>>
stream
BT
/F1 10 Tf
72 750 Td
(' . str_replace("\n", ') Tj\n/Tj\n(', addslashes($pdf_text)) . ') Tj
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
            
            if ($dest == 'D') {
                header('Content-Type: application/pdf');
                header('Content-Disposition: attachment; filename="' . $name . '"');
                header('Cache-Control: private, max-age=0, must-revalidate');
                header('Pragma: public');
                echo $pdf_content;
            }
            return $pdf_content;
        }
    }
}

// Generate PDF
$pdf = new SimplePDF();
$pdf->addHeader();
$pdf->addContent();
$pdf->addFooter();

$filename = 'BJIKS_Article_' . $article_id . '_' . date('Y-m-d') . '.pdf';
$pdf->output($filename);

exit();
?>

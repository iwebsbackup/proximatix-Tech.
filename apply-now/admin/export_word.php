<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config.php';

if (!isAdminLoggedIn()) {
    http_response_code(403);
    exit('Unauthorized. Please log in to Admin Panel.');
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$isViewMode = isset($_GET['view']) && $_GET['view'] === '1';
if ($id <= 0) {
    http_response_code(400);
    exit('Invalid application ID.');
}

$stmt = $pdo->prepare("SELECT * FROM `applications` WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$r = $stmt->fetch();

if (!$r) {
    http_response_code(404);
    exit('Application not found.');
}

function h($val): string
{
    return htmlspecialchars((string) ($val ?? ''), ENT_QUOTES, 'UTF-8');
}

$boundary = '----=_NextPart_' . md5((string) $id . microtime(true));
$embeddedParts = [];

function prepareWordImage(?string $relPath, string $key, int $maxWidthPx, int $maxHeightPx, array &$embeddedParts, bool $isViewMode): string
{
    if (empty($relPath)) {
        return '';
    }
    $fullPath = realpath(__DIR__ . '/../' . $relPath);
    if (!$fullPath || !file_exists($fullPath)) {
        return '';
    }

    $info = @getimagesize($fullPath);
    $origW = $info[0] ?? $maxWidthPx;
    $origH = $info[1] ?? $maxHeightPx;
    $scale = min($maxWidthPx / max(1, $origW), $maxHeightPx / max(1, $origH), 1);
    $w = max(1, (int) round($origW * $scale));
    $h = max(1, (int) round($origH * $scale));

    if ($isViewMode) {
        $src = '../' . ltrim($relPath, '/');
        return '<img src="' . h($src) . '" width="' . $w . '" height="' . $h . '" style="width:' . $w . 'px; height:' . $h . 'px; display:block;" />';
    }

    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    $mimeMap = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    $mime = $mimeMap[$ext] ?? 'image/jpeg';
    $location = 'file:///C:/apply_now_media/' . $key . '.' . $ext;

    $embeddedParts[] = [
        'location' => $location,
        'mime' => $mime,
        'data' => chunk_split(base64_encode(file_get_contents($fullPath))),
    ];

    return '<img src="' . $location . '" width="' . $w . '" height="' . $h . '" style="width:' . $w . 'px; height:' . $h . 'px; display:block;" />';
}

$dobFormatted = !empty($r['dob']) ? date('d M Y', strtotime($r['dob'])) : '';
$refs = array_filter([trim((string) ($r['ref_mobile_1'] ?? '')), trim((string) ($r['ref_mobile_2'] ?? ''))]);
$refsHtml = implode('<br>', array_map('h', $refs));

// Build Educational Qualification rows (only include PG if filled)
$eduRows = [
    ['Xth', $r['edu_10_board'] ?? '', $r['edu_10_year'] ?? ''],
    ['XII', $r['edu_12_board'] ?? '', $r['edu_12_year'] ?? ''],
    [$r['edu_grad_degree'] ?: 'Graduation', $r['edu_grad_college'] ?? '', $r['edu_grad_year'] ?? ''],
];

if (!empty($r['edu_pg_degree']) || !empty($r['edu_pg_college']) || !empty($r['edu_pg_year'])) {
    $eduRows[] = [
        $r['edu_pg_degree'] ?: 'Post Graduation',
        $r['edu_pg_college'] ?? '',
        $r['edu_pg_year'] ?? '',
    ];
}

if (!empty($r['other_certifications'])) {
    $certs = json_decode($r['other_certifications'], true);
    if (is_array($certs)) {
        foreach ($certs as $c) {
            $eduRows[] = [
                $c['course'] ?? 'Certification',
                $c['institute'] ?? '',
                $c['year'] ?? '',
            ];
        }
    }
}

$tdStyle = 'border:1px solid #000000; padding:5px 8px; vertical-align:top;';
$nestedTdStyle = 'border:1px solid #000000; padding:4px 6px; vertical-align:top; text-align:left; font-size:10.5pt;';

// Build Professional Qualification HTML
$profHtml = '';
if (!empty($r['professional_qualification'])) {
    $profs = json_decode($r['professional_qualification'], true);
    if (is_array($profs) && !empty($profs)) {
        $profHtml = '<table border="1" cellspacing="0" cellpadding="4" style="width:100%; border-collapse:collapse; border:1px solid #000000;">'
            . '<tr>'
            . '<th style="' . $nestedTdStyle . ' font-weight:bold;">Company</th>'
            . '<th style="' . $nestedTdStyle . ' font-weight:bold;">Role</th>'
            . '<th style="' . $nestedTdStyle . ' font-weight:bold;">From</th>'
            . '<th style="' . $nestedTdStyle . ' font-weight:bold;">To</th>'
            . '<th style="' . $nestedTdStyle . ' font-weight:bold;">Salary</th>'
            . '<th style="' . $nestedTdStyle . ' font-weight:bold;">Proof</th>'
            . '</tr>';
        foreach ($profs as $p) {
            $profHtml .= '<tr>'
                . '<td style="' . $nestedTdStyle . '">' . h($p['company'] ?? '') . '</td>'
                . '<td style="' . $nestedTdStyle . '">' . h($p['role'] ?? '') . '</td>'
                . '<td style="' . $nestedTdStyle . '">' . h($p['date_from'] ?? '') . '</td>'
                . '<td style="' . $nestedTdStyle . '">' . h($p['date_to'] ?? '') . '</td>'
                . '<td style="' . $nestedTdStyle . '">' . h($p['salary'] ?? '') . '</td>'
                . '<td style="' . $nestedTdStyle . '">' . h($p['proof'] ?? '') . '</td>'
                . '</tr>';
        }
        $profHtml .= '</table>';
    } else {
        $profHtml = nl2br(h($r['professional_qualification']));
    }
}

$qrImgHtml       = prepareWordImage($r['qr_code_path'] ?? '', 'qr_code', 140, 140, $embeddedParts, $isViewMode);
$passportImgHtml = prepareWordImage($r['passport_photo_path'] ?? '', 'passport_photo', 130, 160, $embeddedParts, $isViewMode);
$fullSizeImgHtml = prepareWordImage($r['full_size_photo_path'] ?? '', 'full_size_photo', 200, 260, $embeddedParts, $isViewMode);

$safeFileName = preg_replace('/[^A-Za-z0-9_\-]+/', '_', trim($r['full_name']));
$safeFileName = trim($safeFileName, '_') ?: 'Application_' . $id;

ob_start();
?>
<html xmlns:o="urn:schemas-microsoft-com:office:office"
      xmlns:w="urn:schemas-microsoft-com:office:word"
      xmlns="http://www.w3.org/TR/REC-html40">
<head>
  <meta charset="utf-8" />
  <title><?= h($r['full_name']) ?></title>
  <style>
    @page {
      size: A4;
      margin: 1.25cm;
    }
    body {
      font-family: Calibri, Arial, sans-serif;
      font-size: 11pt;
      color: #000000;
    }
    h1.doc-title {
      text-align: center;
      font-size: 18pt;
      font-weight: bold;
      text-decoration: underline;
      margin: 0 0 14pt 0;
    }
    <?php if ($isViewMode): ?>
    body {
      background: #eef2ec;
      margin: 0;
      padding: 20px;
    }
    .preview-toolbar {
      max-width: 820px;
      margin: 0 auto 16px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      background: #fff;
      padding: 12px 18px;
      border-radius: 10px;
      border: 1px solid #dfe9dc;
    }
    .preview-btn {
      display: inline-block;
      padding: 8px 16px;
      border-radius: 8px;
      border: 1px solid #dfe9dc;
      background: #fff;
      color: #132018;
      font-weight: bold;
      font-size: 13px;
      text-decoration: none;
      cursor: pointer;
    }
    .preview-btn-primary {
      background: #176a18;
      border-color: #176a18;
      color: #fff;
    }
    .a4-sheet {
      max-width: 820px;
      margin: 0 auto;
      background: #fff;
      padding: 36px 40px;
      box-shadow: 0 12px 35px rgba(0, 0, 0, 0.08);
    }
    @media print {
      body { background: #fff; padding: 0; }
      .preview-toolbar { display: none; }
      .a4-sheet { box-shadow: none; padding: 0; max-width: 100%; }
    }
    <?php endif; ?>
  </style>
</head>
<body>
  <?php if ($isViewMode): ?>
    <div class="preview-toolbar">
      <strong>Word Print Preview &mdash; <?= h($r['full_name']) ?></strong>
      <div style="display:flex; gap:8px;">
        <button type="button" class="preview-btn" onclick="window.print()">Print / Save PDF</button>
        <a class="preview-btn preview-btn-primary" href="export_word.php?id=<?= (int) $r['id'] ?>">Download Word (.doc)</a>
      </div>
    </div>
    <div class="a4-sheet">
  <?php endif; ?>
  <h1 class="doc-title"><?= h($r['full_name']) ?></h1>

  <table border="1" cellspacing="0" cellpadding="5" style="width:100%; border-collapse:collapse; border:1px solid #000000;">
    <tr>
      <td style="<?= $tdStyle ?> width:28%;">Name</td>
      <td style="<?= $tdStyle ?> width:72%;"><?= h($r['full_name']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Father&rsquo;s Name</td>
      <td style="<?= $tdStyle ?>"><?= h($r['father_name']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Mother&rsquo;s Name</td>
      <td style="<?= $tdStyle ?>"><?= h($r['mother_name']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">DOB</td>
      <td style="<?= $tdStyle ?>"><?= h($dobFormatted) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Mobile</td>
      <td style="<?= $tdStyle ?>">+91 <?= h($r['mobile']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Ref. Mobile:</td>
      <td style="<?= $tdStyle ?>"><?= $refsHtml ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Email</td>
      <td style="<?= $tdStyle ?>"><?= h($r['email']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Address</td>
      <td style="<?= $tdStyle ?>"><?= nl2br(h($r['address'])) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Educational Qualification</td>
      <td style="<?= $tdStyle ?>">
        <table border="1" cellspacing="0" cellpadding="4" style="width:100%; border-collapse:collapse; border:1px solid #000000;">
          <?php foreach ($eduRows as $er): ?>
            <tr>
              <td style="<?= $nestedTdStyle ?> width:24%;"><?= h($er[0]) ?></td>
              <td style="<?= $nestedTdStyle ?> width:58%;"><?= h($er[1]) ?></td>
              <td style="<?= $nestedTdStyle ?> width:18%;"><?= h($er[2]) ?></td>
            </tr>
          <?php endforeach; ?>
        </table>
      </td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Professional Qualification</td>
      <td style="<?= $tdStyle ?>"><?= $profHtml ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Adhar</td>
      <td style="<?= $tdStyle ?>"><?= h($r['aadhar_no']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">PAN</td>
      <td style="<?= $tdStyle ?>"><?= h($r['pan_no']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">VoterID</td>
      <td style="<?= $tdStyle ?>"><?= h($r['voter_id']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Passport</td>
      <td style="<?= $tdStyle ?>"><?= h($r['passport_no']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Account Details</td>
      <td style="<?= $tdStyle ?>">
        <table border="1" cellspacing="0" cellpadding="4" style="width:100%; border-collapse:collapse; border:1px solid #000000;">
          <tr><td style="<?= $nestedTdStyle ?> width:38%;">Account No</td><td style="<?= $nestedTdStyle ?>"><?= h($r['account_no']) ?></td></tr>
          <tr><td style="<?= $nestedTdStyle ?>">Account Name</td><td style="<?= $nestedTdStyle ?>"><?= h($r['account_name']) ?></td></tr>
          <tr><td style="<?= $nestedTdStyle ?>">Account Type</td><td style="<?= $nestedTdStyle ?>"><?= h($r['account_type'] ?: 'Saving') ?></td></tr>
          <tr><td style="<?= $nestedTdStyle ?>">Bank Name</td><td style="<?= $nestedTdStyle ?>"><?= h($r['bank_name']) ?></td></tr>
          <tr><td style="<?= $nestedTdStyle ?>">Bank Branch</td><td style="<?= $nestedTdStyle ?>"><?= h($r['bank_branch']) ?></td></tr>
          <tr><td style="<?= $nestedTdStyle ?>">IFSC Code</td><td style="<?= $nestedTdStyle ?>"><?= h($r['ifsc_code']) ?></td></tr>
        </table>
      </td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">QR Code</td>
      <td style="<?= $tdStyle ?>"><?= $qrImgHtml ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Location Map:</td>
      <td style="<?= $tdStyle ?>"><?= h($r['location_map']) ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Passport Size Photo:</td>
      <td style="<?= $tdStyle ?>"><?= $passportImgHtml ?></td>
    </tr>
    <tr>
      <td style="<?= $tdStyle ?>">Full Size Photo:</td>
      <td style="<?= $tdStyle ?>"><?= $fullSizeImgHtml ?></td>
    </tr>
  </table>
  <?php if ($isViewMode): ?></div><?php endif; ?>
</body>
</html>
<?php
$htmlContent = ob_get_clean();

if ($isViewMode) {
    header('Content-Type: text/html; charset=utf-8');
    echo $htmlContent;
    exit;
}

header('Content-Type: application/msword; charset=utf-8');
header('Content-Disposition: attachment; filename="' . $safeFileName . '.doc"');
header('Cache-Control: no-cache, must-revalidate');

echo "MIME-Version: 1.0\r\n";
echo "Content-Type: multipart/related; boundary=\"{$boundary}\"\r\n\r\n";

echo "--{$boundary}\r\n";
echo "Content-Type: text/html; charset=\"utf-8\"\r\n";
echo "Content-Transfer-Encoding: 8bit\r\n\r\n";
echo $htmlContent . "\r\n\r\n";

foreach ($embeddedParts as $part) {
    echo "--{$boundary}\r\n";
    echo "Content-Location: {$part['location']}\r\n";
    echo "Content-Transfer-Encoding: base64\r\n";
    echo "Content-Type: {$part['mime']}\r\n\r\n";
    echo $part['data'] . "\r\n";
}

echo "--{$boundary}--\r\n";

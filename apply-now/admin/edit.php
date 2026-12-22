<?php
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config.php';

if (!isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id <= 0) {
    header('Location: index.php');
    exit;
}

function cleanStr($val): string
{
    return trim((string) ($val ?? ''));
}

function normalizeMobile(string $raw): string
{
    $digits = preg_replace('/\D+/', '', $raw);
    if (strlen($digits) === 12 && strpos($digits, '91') === 0) {
        return substr($digits, 2);
    }
    if (strlen($digits) === 11 && strpos($digits, '0') === 0) {
        return substr($digits, 1);
    }
    return $digits;
}

function handleOptionalUpload(string $fieldName, string $prefix, ?string $existingPath): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return $existingPath;
    }
    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("Upload failed for {$fieldName}.");
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException("{$fieldName} must be under 5 MB.");
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        throw new RuntimeException("Only JPG, JPEG, PNG, or WEBP allowed for {$fieldName}.");
    }
    $uploadDir = __DIR__ . '/../uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }
    $fileName = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . '/' . $fileName)) {
        throw new RuntimeException("Failed to save {$fieldName}.");
    }
    return 'uploads/' . $fileName;
}

$stmt = $pdo->prepare("SELECT * FROM `applications` WHERE id = ? LIMIT 1");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $fullName   = cleanStr($_POST['full_name'] ?? '');
        $fatherName = cleanStr($_POST['father_name'] ?? '');
        $motherName = cleanStr($_POST['mother_name'] ?? '');
        $dob        = cleanStr($_POST['dob'] ?? '');
        $mobile     = normalizeMobile(cleanStr($_POST['mobile'] ?? ''));
        $refMobile1 = cleanStr($_POST['ref_mobile_1'] ?? '');
        $refMobile2 = cleanStr($_POST['ref_mobile_2'] ?? '');
        $email      = strtolower(cleanStr($_POST['email'] ?? ''));
        $address    = cleanStr($_POST['address'] ?? '');

        $edu10Board    = cleanStr($_POST['edu_10_board'] ?? '');
        $edu10Year     = cleanStr($_POST['edu_10_year'] ?? '');
        $edu12Board    = cleanStr($_POST['edu_12_board'] ?? '');
        $edu12Year     = cleanStr($_POST['edu_12_year'] ?? '');
        $eduGradDegree = cleanStr($_POST['edu_grad_degree'] ?? '');
        $eduGradCollege= cleanStr($_POST['edu_grad_college'] ?? '');
        $eduGradYear   = cleanStr($_POST['edu_grad_year'] ?? '');
        $eduPgDegree   = cleanStr($_POST['edu_pg_degree'] ?? '');
        $eduPgCollege  = cleanStr($_POST['edu_pg_college'] ?? '');
        $eduPgYear     = cleanStr($_POST['edu_pg_year'] ?? '');

        $certList = [];
        $certCourses = $_POST['cert_course'] ?? [];
        $certInsts   = $_POST['cert_institute'] ?? [];
        $certYears   = $_POST['cert_year'] ?? [];
        if (is_array($certCourses)) {
            foreach ($certCourses as $i => $c) {
                $c = cleanStr($c);
                $ins = cleanStr($certInsts[$i] ?? '');
                $yr  = cleanStr($certYears[$i] ?? '');
                if ($c !== '' || $ins !== '' || $yr !== '') {
                    $certList[] = ['course' => $c, 'institute' => $ins, 'year' => $yr];
                }
            }
        }
        $otherCerts = !empty($certList) ? json_encode($certList, JSON_UNESCAPED_UNICODE) : null;

        $profList = [];
        $pComp = $_POST['prof_company'] ?? [];
        $pRole = $_POST['prof_role'] ?? [];
        $pFrom = $_POST['prof_from'] ?? [];
        $pTo   = $_POST['prof_to'] ?? [];
        $pSal  = $_POST['prof_salary'] ?? [];
        $pPrf  = $_POST['prof_proof'] ?? [];
        if (is_array($pComp)) {
            foreach ($pComp as $i => $co) {
                $co = cleanStr($co);
                $ro = cleanStr($pRole[$i] ?? '');
                $fr = cleanStr($pFrom[$i] ?? '');
                $to = cleanStr($pTo[$i] ?? '');
                $sa = cleanStr($pSal[$i] ?? '');
                $pr = cleanStr($pPrf[$i] ?? '');
                if ($co !== '' || $ro !== '' || $fr !== '' || $to !== '' || $sa !== '' || $pr !== '') {
                    $profList[] = ['company' => $co, 'role' => $ro, 'date_from' => $fr, 'date_to' => $to, 'salary' => $sa, 'proof' => $pr];
                }
            }
        }
        $profQual = !empty($profList) ? json_encode($profList, JSON_UNESCAPED_UNICODE) : '';

        $aadharNo   = preg_replace('/\D+/', '', cleanStr($_POST['aadhar_no'] ?? ''));
        $panNo      = strtoupper(cleanStr($_POST['pan_no'] ?? ''));
        $voterId    = strtoupper(cleanStr($_POST['voter_id'] ?? ''));
        $passportNo = strtoupper(cleanStr($_POST['passport_no'] ?? ''));
        $passportToSave = $passportNo !== '' ? $passportNo : null;

        $accountNo   = cleanStr($_POST['account_no'] ?? '');
        $accountName = cleanStr($_POST['account_name'] ?? '');
        $accountType = cleanStr($_POST['account_type'] ?? 'Saving');
        if (!in_array($accountType, ['Saving', 'Current', 'Salary'], true)) {
            $accountType = 'Saving';
        }
        $bankName    = cleanStr($_POST['bank_name'] ?? '');
        $bankBranch  = cleanStr($_POST['bank_branch'] ?? '');
        $ifscCode    = strtoupper(cleanStr($_POST['ifsc_code'] ?? ''));
        $locationMap = cleanStr($_POST['location_map'] ?? '');

        if ($fullName === '' || $fatherName === '' || $motherName === '' || $dob === '' || $address === '') {
            throw new RuntimeException('Please fill all required personal fields.');
        }
        if (!preg_match('/^\d{10}$/', $mobile)) {
            throw new RuntimeException('Please enter a valid 10-digit Mobile Number.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('Please enter a valid Email Address.');
        }
        if (!preg_match('/^\d{12}$/', $aadharNo)) {
            throw new RuntimeException('Please enter a valid 12-digit Aadhar Number.');
        }
        if (!preg_match('/^[A-Z]{5}\d{4}[A-Z]$/', $panNo)) {
            throw new RuntimeException('Please enter a valid 10-character PAN Number.');
        }

        // Duplicate check excluding current record
        $dupSql = "SELECT mobile, email, aadhar_no, pan_no, passport_no FROM applications
                   WHERE (mobile = ? OR email = ? OR aadhar_no = ? OR pan_no = ?";
        $dupParams = [$mobile, $email, $aadharNo, $panNo];
        if ($passportNo !== '') {
            $dupSql .= " OR passport_no = ?";
            $dupParams[] = $passportNo;
        }
        $dupSql .= ") AND id != ? LIMIT 1";
        $dupParams[] = $id;

        $dupStmt = $pdo->prepare($dupSql);
        $dupStmt->execute($dupParams);
        $existing = $dupStmt->fetch();
        if ($existing) {
            throw new RuntimeException('Duplicate Mobile, Email, Aadhar, PAN, or Passport belongs to another applicant.');
        }

        $qrPath       = handleOptionalUpload('qr_code', 'qr', $row['qr_code_path'] ?? null);
        $passportPath = handleOptionalUpload('passport_photo', 'passport', $row['passport_photo_path'] ?? null);
        $fullSizePath = handleOptionalUpload('full_size_photo', 'fullsize', $row['full_size_photo_path'] ?? null);

        $upd = $pdo->prepare(
            "UPDATE `applications` SET
                full_name = ?, father_name = ?, mother_name = ?, dob = ?, mobile = ?,
                ref_mobile_1 = ?, ref_mobile_2 = ?, email = ?, address = ?,
                edu_10_board = ?, edu_10_year = ?, edu_12_board = ?, edu_12_year = ?,
                edu_grad_degree = ?, edu_grad_college = ?, edu_grad_year = ?,
                edu_pg_degree = ?, edu_pg_college = ?, edu_pg_year = ?, other_certifications = ?,
                professional_qualification = ?,
                aadhar_no = ?, pan_no = ?, voter_id = ?, passport_no = ?,
                account_no = ?, account_name = ?, account_type = ?, bank_name = ?, bank_branch = ?, ifsc_code = ?,
                qr_code_path = ?, location_map = ?, passport_photo_path = ?, full_size_photo_path = ?
             WHERE id = ?"
        );

        $upd->execute([
            $fullName, $fatherName, $motherName, $dob, $mobile,
            $refMobile1, $refMobile2, $email, $address,
            $edu10Board, $edu10Year, $edu12Board, $edu12Year,
            $eduGradDegree, $eduGradCollege, $eduGradYear,
            $eduPgDegree, $eduPgCollege, $eduPgYear, $otherCerts,
            $profQual,
            $aadharNo, $panNo, $voterId, $passportToSave,
            $accountNo, $accountName, $accountType, $bankName, $bankBranch, $ifscCode,
            $qrPath, $locationMap, $passportPath, $fullSizePath,
            $id
        ]);

        $stmt->execute([$id]);
        $row = $stmt->fetch();
        $success = 'Application updated successfully!';
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}

$certs = !empty($row['other_certifications']) ? (json_decode($row['other_certifications'], true) ?: []) : [];
$profs = !empty($row['professional_qualification']) ? (json_decode($row['professional_qualification'], true) ?: []) : [];
if (empty($certs)) {
    $certs = [['course' => '', 'institute' => '', 'year' => '']];
}
if (empty($profs)) {
    $profs = [['company' => '', 'role' => '', 'date_from' => '', 'date_to' => '', 'salary' => '', 'proof' => '']];
}
?>
<!doctype html>
<html lang="en-IN">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Edit Application #<?= (int) $row['id'] ?> | iWebs Technology</title>
    <link rel="icon" type="image/png" href="../assets/logo.png" />
    <link rel="stylesheet" href="../css/style.css?v=3" />
  </head>
  <body>
    <header class="site-header">
      <div class="container nav-wrap">
        <a href="index.php"><img class="brand-logo" src="../assets/logo.png" alt="iWebs Technology" /></a>
        <div class="nav-actions">
          <a class="button button-light" href="export_word.php?id=<?= (int) $row['id'] ?>&view=1" target="_blank">View Word</a>
          <a class="button button-primary" href="index.php">&larr; Back to Admin</a>
        </div>
      </div>
    </header>

    <main class="apply-main">
      <div class="container">
        <form class="apply-card" method="POST" enctype="multipart/form-data">
          <h2 style="margin-bottom: 18px;">Edit Application #<?= (int) $row['id'] ?> &mdash; <?= htmlspecialchars($row['full_name']) ?></h2>

          <?php if ($error !== ''): ?>
            <div class="form-alert error"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>
          <?php if ($success !== ''): ?>
            <div class="form-alert success"><?= htmlspecialchars($success) ?></div>
          <?php endif; ?>

          <div class="form-section">
            <div class="section-heading"><span class="section-badge">01</span><h2>Personal Details</h2></div>
            <div class="form-grid">
              <div class="field"><label>Name *</label><input type="text" name="full_name" value="<?= htmlspecialchars($row['full_name']) ?>" required /></div>
              <div class="field"><label>Father's Name *</label><input type="text" name="father_name" value="<?= htmlspecialchars($row['father_name']) ?>" required /></div>
              <div class="field"><label>Mother's Name *</label><input type="text" name="mother_name" value="<?= htmlspecialchars($row['mother_name']) ?>" required /></div>
              <div class="field"><label>DOB *</label><input type="date" name="dob" value="<?= htmlspecialchars($row['dob']) ?>" required /></div>
              <div class="field"><label>Mobile *</label><input type="tel" name="mobile" value="<?= htmlspecialchars($row['mobile']) ?>" required /></div>
              <div class="field"><label>Email *</label><input type="email" name="email" value="<?= htmlspecialchars($row['email']) ?>" required /></div>
              <div class="field"><label>Reference Mobile 1</label><input type="text" name="ref_mobile_1" value="<?= htmlspecialchars($row['ref_mobile_1'] ?? '') ?>" /></div>
              <div class="field"><label>Reference Mobile 2</label><input type="text" name="ref_mobile_2" value="<?= htmlspecialchars($row['ref_mobile_2'] ?? '') ?>" /></div>
              <div class="field col-span-3"><label>Address *</label><textarea name="address" required><?= htmlspecialchars($row['address']) ?></textarea></div>
            </div>
          </div>

          <div class="form-section">
            <div class="section-heading"><span class="section-badge">02</span><h2>Educational Qualification</h2></div>
            <div class="edu-table-wrap">
              <table class="edu-table">
                <thead><tr><th>Qualification</th><th>Degree / Course</th><th>Board / University</th><th>Year</th></tr></thead>
                <tbody>
                  <tr>
                    <td class="edu-level">Xth</td>
                    <td><input type="text" value="High School (Xth)" readonly /></td>
                    <td><input type="text" name="edu_10_board" value="<?= htmlspecialchars($row['edu_10_board'] ?? '') ?>" /></td>
                    <td><input type="text" name="edu_10_year" maxlength="4" value="<?= htmlspecialchars($row['edu_10_year'] ?? '') ?>" /></td>
                  </tr>
                  <tr>
                    <td class="edu-level">XII</td>
                    <td><input type="text" value="Intermediate (XII)" readonly /></td>
                    <td><input type="text" name="edu_12_board" value="<?= htmlspecialchars($row['edu_12_board'] ?? '') ?>" /></td>
                    <td><input type="text" name="edu_12_year" maxlength="4" value="<?= htmlspecialchars($row['edu_12_year'] ?? '') ?>" /></td>
                  </tr>
                  <tr>
                    <td class="edu-level">Graduation</td>
                    <td><input type="text" name="edu_grad_degree" value="<?= htmlspecialchars($row['edu_grad_degree'] ?? '') ?>" /></td>
                    <td><input type="text" name="edu_grad_college" value="<?= htmlspecialchars($row['edu_grad_college'] ?? '') ?>" /></td>
                    <td><input type="text" name="edu_grad_year" maxlength="4" value="<?= htmlspecialchars($row['edu_grad_year'] ?? '') ?>" /></td>
                  </tr>
                  <tr>
                    <td class="edu-level">Post Graduation</td>
                    <td><input type="text" name="edu_pg_degree" value="<?= htmlspecialchars($row['edu_pg_degree'] ?? '') ?>" /></td>
                    <td><input type="text" name="edu_pg_college" value="<?= htmlspecialchars($row['edu_pg_college'] ?? '') ?>" /></td>
                    <td><input type="text" name="edu_pg_year" maxlength="4" value="<?= htmlspecialchars($row['edu_pg_year'] ?? '') ?>" /></td>
                  </tr>
                </tbody>
              </table>
            </div>

            <h3 style="font-size:15px; margin:18px 0 10px;">Other Certifications</h3>
            <div class="edu-table-wrap">
              <table class="edu-table">
                <thead><tr><th>Course</th><th>Institute</th><th>Year</th></tr></thead>
                <tbody id="certBody">
                  <?php foreach ($certs as $c): ?>
                    <tr>
                      <td><input type="text" name="cert_course[]" value="<?= htmlspecialchars($c['course'] ?? '') ?>" /></td>
                      <td><input type="text" name="cert_institute[]" value="<?= htmlspecialchars($c['institute'] ?? '') ?>" /></td>
                      <td><input type="text" name="cert_year[]" maxlength="4" value="<?= htmlspecialchars($c['year'] ?? '') ?>" /></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <button class="button button-light" type="button" id="addCertBtn" style="margin-top:10px; min-height:36px; font-size:13px;">+ Add Certification</button>
          </div>

          <div class="form-section">
            <div class="section-heading"><span class="section-badge">03</span><h2>Professional Qualification</h2></div>
            <div class="edu-table-wrap">
              <table class="edu-table" style="min-width:760px;">
                <thead><tr><th>Company</th><th>Role</th><th>From</th><th>To</th><th>Salary</th><th>Proof</th></tr></thead>
                <tbody id="profBody">
                  <?php foreach ($profs as $p): ?>
                    <tr>
                      <td><input type="text" name="prof_company[]" value="<?= htmlspecialchars($p['company'] ?? '') ?>" /></td>
                      <td><input type="text" name="prof_role[]" value="<?= htmlspecialchars($p['role'] ?? '') ?>" /></td>
                      <td><input type="date" name="prof_from[]" value="<?= htmlspecialchars($p['date_from'] ?? '') ?>" /></td>
                      <td><input type="date" name="prof_to[]" value="<?= htmlspecialchars($p['date_to'] ?? '') ?>" /></td>
                      <td><input type="text" name="prof_salary[]" value="<?= htmlspecialchars($p['salary'] ?? '') ?>" /></td>
                      <td>
                        <select name="prof_proof[]">
                          <option value="">Select</option>
                          <option value="Yes" <?= (($p['proof'] ?? '') === 'Yes') ? 'selected' : '' ?>>Yes</option>
                          <option value="No" <?= (($p['proof'] ?? '') === 'No') ? 'selected' : '' ?>>No</option>
                        </select>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            <button class="button button-light" type="button" id="addProfBtn" style="margin-top:10px; min-height:36px; font-size:13px;">+ Add Experience</button>
          </div>

          <div class="form-section">
            <div class="section-heading"><span class="section-badge">04</span><h2>Identity / KYC</h2></div>
            <div class="form-grid-2">
              <div class="field"><label>Aadhar *</label><input type="text" name="aadhar_no" maxlength="12" value="<?= htmlspecialchars($row['aadhar_no']) ?>" required /></div>
              <div class="field"><label>PAN *</label><input type="text" name="pan_no" maxlength="10" value="<?= htmlspecialchars($row['pan_no']) ?>" required /></div>
              <div class="field"><label>Voter ID</label><input type="text" name="voter_id" value="<?= htmlspecialchars($row['voter_id'] ?? '') ?>" /></div>
              <div class="field"><label>Passport</label><input type="text" name="passport_no" value="<?= htmlspecialchars($row['passport_no'] ?? '') ?>" /></div>
            </div>
          </div>

          <div class="form-section">
            <div class="section-heading"><span class="section-badge">05</span><h2>Account Details</h2></div>
            <div class="form-grid">
              <div class="field"><label>Account No</label><input type="text" name="account_no" value="<?= htmlspecialchars($row['account_no'] ?? '') ?>" /></div>
              <div class="field"><label>Account Name</label><input type="text" name="account_name" value="<?= htmlspecialchars($row['account_name'] ?? '') ?>" /></div>
              <div class="field">
                <label>Account Type</label>
                <select name="account_type">
                  <option value="Saving" <?= ($row['account_type'] === 'Saving') ? 'selected' : '' ?>>Saving</option>
                  <option value="Current" <?= ($row['account_type'] === 'Current') ? 'selected' : '' ?>>Current</option>
                  <option value="Salary" <?= ($row['account_type'] === 'Salary') ? 'selected' : '' ?>>Salary</option>
                </select>
              </div>
              <div class="field"><label>Bank Name</label><input type="text" name="bank_name" value="<?= htmlspecialchars($row['bank_name'] ?? '') ?>" /></div>
              <div class="field"><label>Bank Branch</label><input type="text" name="bank_branch" value="<?= htmlspecialchars($row['bank_branch'] ?? '') ?>" /></div>
              <div class="field"><label>IFSC Code</label><input type="text" name="ifsc_code" value="<?= htmlspecialchars($row['ifsc_code'] ?? '') ?>" /></div>
            </div>
          </div>

          <div class="form-section">
            <div class="section-heading"><span class="section-badge">06</span><h2>Location &amp; Photos</h2></div>
            <div class="form-grid-2">
              <div class="field col-span-2"><label>Location Map</label><input type="text" name="location_map" value="<?= htmlspecialchars($row['location_map'] ?? '') ?>" /></div>
              <div class="field">
                <label>QR Code (upload new to replace)</label>
                <div class="upload-box">
                  <input type="file" name="qr_code" accept="image/png,image/jpeg,image/webp" />
                  <?php if (!empty($row['qr_code_path'])): ?>
                    <img class="upload-preview visible" src="../<?= htmlspecialchars($row['qr_code_path']) ?>" alt="QR" />
                  <?php endif; ?>
                </div>
              </div>
              <div class="field">
                <label>Passport Size Photo (upload new to replace)</label>
                <div class="upload-box">
                  <input type="file" name="passport_photo" accept="image/png,image/jpeg,image/webp" />
                  <?php if (!empty($row['passport_photo_path'])): ?>
                    <img class="upload-preview visible" src="../<?= htmlspecialchars($row['passport_photo_path']) ?>" alt="Passport" />
                  <?php endif; ?>
                </div>
              </div>
              <div class="field">
                <label>Full Size Photo (upload new to replace)</label>
                <div class="upload-box">
                  <input type="file" name="full_size_photo" accept="image/png,image/jpeg,image/webp" />
                  <?php if (!empty($row['full_size_photo_path'])): ?>
                    <img class="upload-preview visible" src="../<?= htmlspecialchars($row['full_size_photo_path']) ?>" alt="Full Size" />
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>

          <div class="submit-bar">
            <a class="button button-light" href="index.php">Cancel</a>
            <button class="button button-primary" type="submit">Save Changes</button>
          </div>
        </form>
      </div>
    </main>

    <script>
      document.getElementById('addCertBtn').addEventListener('click', () => {
        const tr = document.createElement('tr');
        tr.innerHTML = '<td><input type="text" name="cert_course[]" /></td><td><input type="text" name="cert_institute[]" /></td><td><input type="text" name="cert_year[]" maxlength="4" /></td>';
        document.getElementById('certBody').appendChild(tr);
      });
      document.getElementById('addProfBtn').addEventListener('click', () => {
        const tr = document.createElement('tr');
        tr.innerHTML = '<td><input type="text" name="prof_company[]" /></td><td><input type="text" name="prof_role[]" /></td><td><input type="date" name="prof_from[]" /></td><td><input type="date" name="prof_to[]" /></td><td><input type="text" name="prof_salary[]" /></td><td><select name="prof_proof[]"><option value="">Select</option><option value="Yes">Yes</option><option value="No">No</option></select></td>';
        document.getElementById('profBody').appendChild(tr);
      });
    </script>
  </body>
</html>

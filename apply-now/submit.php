<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
    exit;
}

require_once __DIR__ . '/config.php';

function cleanStr($value): string
{
    return trim((string) ($value ?? ''));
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

function handleImageUpload(string $fieldName, string $prefix): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException("File upload failed for {$fieldName}.");
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new RuntimeException("{$fieldName} must be smaller than 5 MB.");
    }

    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    if (!in_array($ext, $allowed, true)) {
        throw new RuntimeException("Only JPG, JPEG, PNG, or WEBP images are allowed for {$fieldName}.");
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
    if (!in_array($mime, $allowedMimes, true)) {
        throw new RuntimeException("Invalid image file detected for {$fieldName}.");
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileName = $prefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destPath = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        throw new RuntimeException("Could not save uploaded file for {$fieldName}.");
    }

    return 'uploads/' . $fileName;
}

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

    $certCourses    = $_POST['cert_course'] ?? [];
    $certInstitutes = $_POST['cert_institute'] ?? [];
    $certYears      = $_POST['cert_year'] ?? [];
    $certList       = [];
    if (is_array($certCourses)) {
        foreach ($certCourses as $idx => $cName) {
            $cName = cleanStr($cName);
            $cInst = cleanStr($certInstitutes[$idx] ?? '');
            $cYear = cleanStr($certYears[$idx] ?? '');
            if ($cName !== '' || $cInst !== '' || $cYear !== '') {
                $certList[] = [
                    'course' => $cName,
                    'institute' => $cInst,
                    'year' => $cYear,
                ];
            }
        }
    }
    $otherCertifications = !empty($certList) ? json_encode($certList, JSON_UNESCAPED_UNICODE) : null;

    $profCompanies = $_POST['prof_company'] ?? [];
    $profRoles     = $_POST['prof_role'] ?? [];
    $profFroms     = $_POST['prof_from'] ?? [];
    $profTos       = $_POST['prof_to'] ?? [];
    $profSalaries  = $_POST['prof_salary'] ?? [];
    $profProofs    = $_POST['prof_proof'] ?? [];
    $profList      = [];

    if (is_array($profCompanies)) {
        foreach ($profCompanies as $idx => $comp) {
            $comp   = cleanStr($comp);
            $role   = cleanStr($profRoles[$idx] ?? '');
            $from   = cleanStr($profFroms[$idx] ?? '');
            $to     = cleanStr($profTos[$idx] ?? '');
            $salary = cleanStr($profSalaries[$idx] ?? '');
            $proof  = cleanStr($profProofs[$idx] ?? '');
            if ($comp !== '' || $role !== '' || $from !== '' || $to !== '' || $salary !== '' || $proof !== '') {
                $profList[] = [
                    'company' => $comp,
                    'role' => $role,
                    'date_from' => $from,
                    'date_to' => $to,
                    'salary' => $salary,
                    'proof' => $proof,
                ];
            }
        }
    }
    $profQual = !empty($profList)
        ? json_encode($profList, JSON_UNESCAPED_UNICODE)
        : cleanStr($_POST['professional_qualification'] ?? '');

    $aadharNo   = preg_replace('/\D+/', '', cleanStr($_POST['aadhar_no'] ?? ''));
    $panNo      = strtoupper(cleanStr($_POST['pan_no'] ?? ''));
    $voterId    = strtoupper(cleanStr($_POST['voter_id'] ?? ''));
    $passportNo = strtoupper(cleanStr($_POST['passport_no'] ?? ''));

    $accountNo   = cleanStr($_POST['account_no'] ?? '');
    $accountName = cleanStr($_POST['account_name'] ?? '');
    $accountType = cleanStr($_POST['account_type'] ?? 'Saving');
    $bankName    = cleanStr($_POST['bank_name'] ?? '');
    $bankBranch  = cleanStr($_POST['bank_branch'] ?? '');
    $ifscCode    = strtoupper(cleanStr($_POST['ifsc_code'] ?? ''));
    $locationMap = cleanStr($_POST['location_map'] ?? '');

    // Required validation
    if ($fullName === '' || $fatherName === '' || $motherName === '' || $dob === '' || $address === '') {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Please fill all required personal details.']);
        exit;
    }

    if (!preg_match('/^\d{10}$/', $mobile)) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid 10-digit Mobile Number.']);
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid Email address.']);
        exit;
    }

    if (!preg_match('/^\d{12}$/', $aadharNo)) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid 12-digit Aadhar Number.']);
        exit;
    }

    if (!preg_match('/^[A-Z]{5}\d{4}[A-Z]$/', $panNo)) {
        http_response_code(422);
        echo json_encode(['status' => 'error', 'message' => 'Please enter a valid 10-character PAN Number (e.g., GKCPM7254N).']);
        exit;
    }

    if (!in_array($accountType, ['Saving', 'Current', 'Salary'], true)) {
        $accountType = 'Saving';
    }

    // Check duplicate Mobile, Email, Aadhar, PAN, or Passport
    $dupSql = "SELECT mobile, email, aadhar_no, pan_no, passport_no
               FROM applications
               WHERE mobile = ? OR email = ? OR aadhar_no = ? OR pan_no = ?";
    $dupParams = [$mobile, $email, $aadharNo, $panNo];

    if ($passportNo !== '') {
        $dupSql .= " OR passport_no = ?";
        $dupParams[] = $passportNo;
    }
    $dupSql .= " LIMIT 1";

    $dupStmt = $pdo->prepare($dupSql);
    $dupStmt->execute($dupParams);
    $existing = $dupStmt->fetch();

    if ($existing) {
        $conflicts = [];
        if ($existing['mobile'] === $mobile) {
            $conflicts[] = 'Mobile Number';
        }
        if (strtolower($existing['email']) === $email) {
            $conflicts[] = 'Email Address';
        }
        if ($existing['aadhar_no'] === $aadharNo) {
            $conflicts[] = 'Aadhar Number';
        }
        if (strtoupper($existing['pan_no']) === $panNo) {
            $conflicts[] = 'PAN Card Number';
        }
        if ($passportNo !== '' && strtoupper((string) ($existing['passport_no'] ?? '')) === $passportNo) {
            $conflicts[] = 'Passport Number';
        }

        http_response_code(409);
        echo json_encode([
            'status' => 'duplicate',
            'message' => 'Duplicate entry not allowed: ' . implode(', ', $conflicts) . ' already exists in our database.'
        ]);
        exit;
    }

    // Handle file uploads after duplicate validation passes
    $qrCodePath        = handleImageUpload('qr_code', 'qr');
    $passportPhotoPath = handleImageUpload('passport_photo', 'passport');
    $fullSizePhotoPath = handleImageUpload('full_size_photo', 'fullsize');

    $passportToSave = $passportNo !== '' ? $passportNo : null;

    $insert = $pdo->prepare(
        "INSERT INTO applications (
            full_name, father_name, mother_name, dob, mobile, ref_mobile_1, ref_mobile_2, email, address,
            edu_10_board, edu_10_year, edu_12_board, edu_12_year,
            edu_grad_degree, edu_grad_college, edu_grad_year,
            edu_pg_degree, edu_pg_college, edu_pg_year, other_certifications,
            professional_qualification,
            aadhar_no, pan_no, voter_id, passport_no,
            account_no, account_name, account_type, bank_name, bank_branch, ifsc_code,
            qr_code_path, location_map, passport_photo_path, full_size_photo_path
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?, ?,
            ?, ?, ?, ?,
            ?,
            ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?
        )"
    );

    $insert->execute([
        $fullName, $fatherName, $motherName, $dob, $mobile, $refMobile1, $refMobile2, $email, $address,
        $edu10Board, $edu10Year, $edu12Board, $edu12Year,
        $eduGradDegree, $eduGradCollege, $eduGradYear,
        $eduPgDegree, $eduPgCollege, $eduPgYear, $otherCertifications,
        $profQual,
        $aadharNo, $panNo, $voterId, $passportToSave,
        $accountNo, $accountName, $accountType, $bankName, $bankBranch, $ifscCode,
        $qrCodePath, $locationMap, $passportPhotoPath, $fullSizePhotoPath
    ]);

    $applicationId = $pdo->lastInsertId();

    // Send Thank You email to applicant
    $safeName = htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8');
    $safeAppId = htmlspecialchars((string) $applicationId, ENT_QUOTES, 'UTF-8');
    $subject = "Thank You for Applying | iWebs Technology (Ref #$applicationId)";
    $mailBody = "
    <html>
    <body style=\"font-family: Arial, sans-serif; background:#f6faf5; padding:24px; color:#132018;\">
      <div style=\"max-width:600px; margin:0 auto; background:#ffffff; border:1px solid #dfe9dc; border-radius:12px; padding:28px;\">
        <h2 style=\"color:#176a18; margin-top:0;\">Thank You for Your Application!</h2>
        <p>Dear <strong>{$safeName}</strong>,</p>
        <p>We have successfully received your application with <strong>iWebs Technology</strong>.</p>
        <p style=\"background:#f1f7ee; padding:12px 16px; border-radius:8px; border-left:4px solid #3c9d18;\">
          <strong>Application Reference ID:</strong> #{$safeAppId}<br>
          <strong>Registered Mobile:</strong> +91 {$mobile}<br>
          <strong>Registered Email:</strong> {$email}
        </p>
        <p>Our HR / onboarding team will review your details and get in touch with you shortly.</p>
        <p style=\"margin-top:24px; color:#627068; font-size:13px;\">
          Warm regards,<br>
          <strong>iWebs Technology</strong><br>
          3rd Floor, E-599, Shyam Plaza, Dwarka Sector 7, New Delhi - 110075<br>
          Phone: +91 9990 107 112 | Web: www.iwebstechnology.com
        </p>
      </div>
    </body>
    </html>";

    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: iWebs Technology <info@iwebstechnology.com>\r\n";
    $headers .= "Reply-To: info@iwebstechnology.com\r\n";

    $mailSent = @mail($email, $subject, $mailBody, $headers);

    echo json_encode([
        'status' => 'success',
        'message' => $mailSent
            ? "Application submitted successfully! A confirmation email has been sent to {$email}."
            : 'Application submitted successfully!',
        'id' => $applicationId,
        'mail_sent' => $mailSent
    ]);
} catch (PDOException $e) {
    if ($e->getCode() === '23000') {
        http_response_code(409);
        echo json_encode([
            'status' => 'duplicate',
            'message' => 'Duplicate entry: Mobile, Email, Aadhar, PAN, or Passport already exists.'
        ]);
        exit;
    }
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error while saving application.'
    ]);
} catch (Throwable $e) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}

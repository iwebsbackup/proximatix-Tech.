<?php
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['reply' => 'Invalid request.']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$msg = trim($input['message'] ?? '');
$history = $input['history'] ?? [];

if ($msg === '') {
    echo json_encode(['reply' => 'Please type a message so we can get started.']);
    exit;
}

// Check if user is writing in Hindi (Devanagari script or common Hindi words)
function isHindiInput($text) {
    if (preg_match('/[\x{0900}-\x{097F}]/u', $text)) {
        return true;
    }
    $hindiWords = [
        'mujhe', 'mujko', 'kya', 'kaise', 'kyun', 'kyu', 'hai', 'hain', 'hoon',
        'chahiye', 'karna', 'krna', 'batao', 'btao', 'bataye', 'samajh', 'kaam',
        'banwana', 'bnwana', 'meraa', 'mera', 'meri', 'aap', 'tum', 'hum', 'nhi', 'nahi'
    ];
    $words = preg_split('/[^a-zA-Z0-9]+/', strtolower($text));
    $matches = 0;
    foreach ($words as $w) {
        if ($w !== '' && in_array($w, $hindiWords, true)) {
            $matches++;
        }
    }
    return $matches >= 1;
}

$isHindi = isHindiInput($msg);
$lower = strtolower($msg);
$turns = count($history);

// Contact / Lead capture
$hasPhone = preg_match('/\b[6-9]\d{9}\b/', $msg);
$hasEmail = filter_var($msg, FILTER_VALIDATE_EMAIL) || preg_match('/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i', $msg);

if ($hasPhone || $hasEmail) {
    $to = 'info@proximatix.com';
    $subject = 'New Chatbot Lead - Proximatix Technology';
    $log = "";
    foreach ($history as $item) {
        $who = ($item['role'] === 'user') ? 'Client' : 'Proxi';
        $log .= $who . ": " . strip_tags($item['text']) . "\n";
    }
    $log .= "Client: " . $msg . "\n";
    @mail($to, $subject, $log, "From: noreply@proximatix.com\r\nContent-Type: text/plain; charset=utf-8");

    if ($isHindi) {
        echo json_encode([
            'reply' => "Dhanyavaad! Maine aapki details note kar li hain, hamari team jald hi aapse contact karegi. Kya aap project ki timeline ya koi khaas requirement bhi batana chahenge?"
        ]);
    } else {
        echo json_encode([
            'reply' => "Thank you! I've noted your contact details and our team will reach out shortly. Would you also like to share your target timeline or any key priority?"
        ]);
    }
    exit;
}

// Greeting
if (in_array($lower, ['hi', 'hlw', 'hello', 'hey', 'hii', 'hlo', 'namaste'])) {
    if ($isHindi) {
        echo json_encode([
            'reply' => "Namaste! Main Proxi hoon. Aaj aap kis cheez par baat karna chahte hain—kisi naye idea par, ya apne existing business ko aage badhane par?"
        ]);
    } else {
        echo json_encode([
            'reply' => "Hello! I'm Proxi. What are you looking to work on today—a brand-new idea, or improving an existing workflow?"
        ]);
    }
    exit;
}

// Conversational follow-ups by topic
if (strpos($lower, 'app') !== false || strpos($lower, 'mobile') !== false || strpos($lower, 'android') !== false || strpos($lower, 'ios') !== false) {
    if ($isHindi) {
        echo json_encode([
            'reply' => "Badhiya! Yeh app kiske liye banega—aapke customers ke liye ya aapki internal team ke liye? Aur aap ise Android, iOS ya dono par chahte hain?"
        ]);
    } else {
        echo json_encode([
            'reply' => "Great! Who is the app primarily for—your end customers or your internal team—and are you targeting Android, iOS, or both?"
        ]);
    }
    exit;
}

if (strpos($lower, 'software') !== false || strpos($lower, 'crm') !== false || strpos($lower, 'erp') !== false) {
    if ($isHindi) {
        echo json_encode([
            'reply' => "Samajh gaya. Abhi aapke kaam mein kaunsa process sabse zyada time le raha hai jise aap is system ke zariye aasaan banana chahte hain?"
        ]);
    } else {
        echo json_encode([
            'reply' => "Got it. Which part of your current workflow takes the most manual effort right now that you'd like this system to streamline?"
        ]);
    }
    exit;
}

if (strpos($lower, 'ai') !== false || strpos($lower, 'bot') !== false || strpos($lower, 'autom') !== false) {
    if ($isHindi) {
        echo json_encode([
            'reply' => "Interesting! Aap kis kaam ya customer interaction ko smart ya automated banana chahte hain? Thoda example denge toh main behtar samajh paunga."
        ]);
    } else {
        echo json_encode([
            'reply' => "Interesting! Which task or customer interaction are you hoping to automate or make smarter? A quick example would help me understand better."
        ]);
    }
    exit;
}

if ($turns >= 4) {
    if ($isHindi) {
        echo json_encode([
            'reply' => "Kaafi clear ho raha hai. Agar aap chahein toh apna naam aur phone number ya email yahan share kar dein taaki hamari team aapko sahi guidance de sake."
        ]);
    } else {
        echo json_encode([
            'reply' => "That gives a much clearer picture. If you'd like to share your name along with your phone number or email, our team can follow up with tailored next steps."
        ]);
    }
    exit;
}

if ($isHindi) {
    echo json_encode([
        'reply' => "Samajh raha hoon. Isme sabse pehle aap kya achieve karna chahte hain, aur aapka expected timeline kya hai?"
    ]);
} else {
    echo json_encode([
        'reply' => "Makes sense. What is the single most important outcome you want to achieve first, and what timeline do you have in mind?"
    ]);
}
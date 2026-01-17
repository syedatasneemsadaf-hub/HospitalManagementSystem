<?php
// ai.php
session_start();

$response = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_input = strtolower(trim($_POST['message'] ?? ""));
    $bp = $_POST['bp'] ?? "";
    $sugar = $_POST['sugar'] ?? "";
    $temp = $_POST['temp'] ?? "";

    /* ---------- VITALS ANALYSIS ---------- */

    if (!empty($bp)) {
        if ($bp >= 140) {
            $response .= "⚠️ Your blood pressure is high. Reduce salt, manage stress, and consult a doctor.\n\n";
        } elseif ($bp < 90) {
            $response .= "⚠️ Your blood pressure seems low. Stay hydrated and consult a doctor.\n\n";
        } else {
            $response .= "✅ Your blood pressure appears normal.\n\n";
        }
    }

    if (!empty($sugar)) {
        if ($sugar > 180) {
            $response .= "⚠️ Your blood sugar level is high. This may indicate diabetes. Please consult a physician.\n\n";
        } elseif ($sugar < 70) {
            $response .= "⚠️ Your blood sugar level is low. Have something sweet and consult a doctor.\n\n";
        } else {
            $response .= "✅ Your blood sugar level appears normal.\n\n";
        }
    }

    if (!empty($temp)) {
        if ($temp > 99.5) {
            $response .= "🌡️ You have a fever. Rest well, drink fluids, and consult a doctor if it continues.\n\n";
        } else {
            $response .= "✅ Your body temperature is normal.\n\n";
        }
    }

    /* ---------- SYMPTOM UNDERSTANDING ---------- */

    if (str_contains($user_input, "chest pain") || str_contains($user_input, "heart pain")) {
        $response .= "❤️ Chest or heart pain may be due to stress, acidity, or heart conditions. Please consult a cardiologist immediately.\n\n";
    }

    if (str_contains($user_input, "breathing") || str_contains($user_input, "shortness of breath")) {
        $response .= "😮‍💨 Breathing difficulty can be serious. Seek medical attention immediately.\n\n";
    }

    if (str_contains($user_input, "headache")) {
        $response .= "🧠 Headache may be caused by stress, dehydration, or lack of sleep. Rest and drink water.\n\n";
    }

    if (str_contains($user_input, "fever")) {
        $response .= "🌡️ Fever may indicate infection. Monitor temperature and consult a doctor if it increases.\n\n";
    }

    if (str_contains($user_input, "cold") || str_contains($user_input, "cough")) {
        $response .= "🤧 Cold and cough are commonly due to viral infection. Stay warm and hydrated.\n\n";
    }

    if (str_contains($user_input, "stomach pain") || str_contains($user_input, "acidity")) {
        $response .= "🍽️ Stomach pain may be due to acidity or gas. Avoid spicy food and consult a doctor if pain persists.\n\n";
    }

    if (str_contains($user_input, "vomiting") || str_contains($user_input, "nausea")) {
        $response .= "🤢 Vomiting may occur due to infection or food issues. Drink fluids and consult a doctor if severe.\n\n";
    }

    if (str_contains($user_input, "diarrhea")) {
        $response .= "🚽 Diarrhea can cause dehydration. Drink ORS and consult a doctor if it continues.\n\n";
    }

    if (str_contains($user_input, "weakness") || str_contains($user_input, "fatigue")) {
        $response .= "😴 Weakness may be due to low sugar, anemia, or stress. Proper rest and medical evaluation are advised.\n\n";
    }

    if (str_contains($user_input, "dizziness")) {
        $response .= "🌀 Dizziness may be caused by low BP or dehydration. Sit down and consult a doctor if frequent.\n\n";
    }

    if (str_contains($user_input, "body pain") || str_contains($user_input, "muscle pain")) {
        $response .= "💪 Body pain may be due to fever, stress, or overexertion. Rest well and consult a doctor if pain persists.\n\n";
    }

    /* ---------- REPORT UPLOAD & SMART ANALYSIS ---------- */

    if (!empty($_FILES['report']['name'])) {
        $ext = strtolower(pathinfo($_FILES['report']['name'], PATHINFO_EXTENSION));

        if ($ext === "txt") {
            $reportText = strtolower(file_get_contents($_FILES['report']['tmp_name']));
            $response .= "📄 Report Analysis:\n";

            if (preg_match('/bp\s*[:\-]?\s*(\d{2,3})/i', $reportText, $bpMatch)) {
                $bpVal = (int)$bpMatch[1];
                if ($bpVal >= 140) {
                    $response .= "⚠️ Your blood pressure is HIGH ($bpVal).\n";
                } elseif ($bpVal < 90) {
                    $response .= "⚠️ Your blood pressure is LOW ($bpVal).\n";
                } else {
                    $response .= "✅ Your blood pressure is NORMAL ($bpVal).\n";
                }
            }

            if (preg_match('/(sugar|glucose)\s*[:\-]?\s*(\d{2,3})/i', $reportText, $sugarMatch)) {
                $sugarVal = (int)$sugarMatch[2];
                if ($sugarVal > 180) {
                    $response .= "⚠️ Your blood sugar is HIGH ($sugarVal mg/dL).\n";
                } elseif ($sugarVal < 70) {
                    $response .= "⚠️ Your blood sugar is LOW ($sugarVal mg/dL).\n";
                } else {
                    $response .= "✅ Your blood sugar is NORMAL ($sugarVal mg/dL).\n";
                }
            }

            if (preg_match('/temp(erature)?\s*[:\-]?\s*(\d{2,3}\.?\d*)/i', $reportText, $tempMatch)) {
                $tempVal = (float)$tempMatch[2];
                if ($tempVal > 99.5) {
                    $response .= "🌡️ Fever detected ($tempVal°F).\n";
                } else {
                    $response .= "✅ Body temperature is NORMAL ($tempVal°F).\n";
                }
            }

            $response .= "\n🩺 This is a basic AI analysis. Please consult a doctor for confirmation.\n\n";
        } else {
            $response .= "📁 Report uploaded successfully. Image/PDF reports cannot be automatically analyzed. Doctor review recommended.\n\n";
        }
    }

    if ($response === "") {
        $response = "🤖 Please describe your symptoms or enter health values so I can assist you.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AI Health Assistant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-50 to-blue-100 min-h-screen flex items-center justify-center">

<div class="w-full max-w-4xl bg-white shadow-2xl rounded-2xl overflow-hidden">

    <!-- HEADER -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-500 p-6 text-white flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-bold">🩺 AI Health Assistant</h1>
            <p class="text-sm opacity-90">
                Basic health guidance • Report analysis • Chat support
            </p>
        </div>

        <a href="index.html"
           class="bg-white text-blue-600 px-4 py-2 rounded-lg font-semibold hover:bg-blue-100 transition">
            🏠 Home
        </a>
    </div>

    <!-- CHAT AREA -->
    <div class="p-6 space-y-4 bg-blue-50 min-h-[250px]">
        <?php if (!empty($response)) { ?>
            <div class="flex gap-3">
                <div class="bg-blue-600 text-white w-10 h-10 flex items-center justify-center rounded-full font-bold">
                    AI
                </div>
                <div class="bg-white p-4 rounded-xl shadow text-gray-800 whitespace-pre-line border border-blue-100">
                    <?= htmlspecialchars($response) ?>
                </div>
            </div>
        <?php } else { ?>
            <div class="text-gray-500 text-center">
                🤖 Hello! Tell me your symptoms or enter health values to get assistance.
            </div>
        <?php } ?>
    </div>

    <!-- INPUT AREA -->
    <div class="p-6 bg-white border-t">
        <form method="POST" enctype="multipart/form-data" class="space-y-5">

            <div>
                <label class="block font-semibold text-blue-700 mb-1">Your Symptoms / Message</label>
                <textarea name="message" rows="3"
                          placeholder="Example: I feel chest pain and dizziness"
                          class="w-full p-3 border rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="number" name="bp" placeholder="BP (e.g. 120)"
                       class="p-3 border rounded-lg focus:ring-2 focus:ring-blue-400">
                <input type="number" name="sugar" placeholder="Sugar (mg/dL)"
                       class="p-3 border rounded-lg focus:ring-2 focus:ring-blue-400">
                <input type="number" step="0.1" name="temp" placeholder="Temperature (°F)"
                       class="p-3 border rounded-lg focus:ring-2 focus:ring-blue-400">
            </div>

            <div>
                <label class="block font-semibold text-blue-700 mb-1">Upload Medical Report</label>
                <input type="file" name="report"
                       class="w-full p-2 border rounded-lg bg-blue-50">
                <p class="text-xs text-gray-500 mt-1">
                    TXT reports supported. Images/PDFs require doctor review.
                </p>
            </div>

            <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-600 to-blue-500 text-white py-3 rounded-xl font-semibold text-lg hover:opacity-90 transition">
                💬 Ask AI Assistant
            </button>
        </form>
    </div>

    <!-- FOOTER -->
    <div class="bg-blue-100 p-4 text-center text-sm text-gray-600">
        ⚠️ This assistant provides basic guidance only. Always consult a doctor for medical advice.
    </div>

</div>

</body>
</html>

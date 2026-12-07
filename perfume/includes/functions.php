<?php
// دوال المشروع

// تنظيف المدخلات قبل عرضها
function clean_input($value)
{
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, 'UTF-8');
}

// تحية حسب وقت اليوم (if / elseif / else)
function get_greeting($hour)
{
    if ($hour < 12) {
        return "صباحك عطر";
    } elseif ($hour < 18) {
        return "نهارك ورد";
    } else {
        return "مساؤك عنبر";
    }
}

// دالة الترشيح: تحدد العطر والسعر حسب المزاج والمناسبة والميزانية
function buildPerfumeRecommendation($mood, $occasion, $budget)
{
    $basePrice = 0;
    $scentFamily = "";
    $perfumeTitle = "";
    $vibeNote = "";

    switch ($mood) {
        case "calm":
            $scentFamily = "عود أبيض ومسك ناعم";
            $perfumeTitle = "همس السكون";
            $vibeNote = "رائحة هادئة ومتوازنة تمنحك صفاءً وطمأنينة طوال اليوم.";
            $basePrice = 240;
            break;
        case "energetic":
            $scentFamily = "حمضيات منعشة وزهر البرتقال";
            $perfumeTitle = "إشراقة الصباح";
            $vibeNote = "نفحة حيوية مشرقة تعطي طاقة وحضوراً خفيفاً مريحاً.";
            $basePrice = 190;
            break;
        case "bold":
            $scentFamily = "عنبر دافئ وورد طائفي";
            $perfumeTitle = "حضور الليل";
            $vibeNote = "تركيبة غنية وفخمة تترك أثراً واضحاً وأنيقاً في المناسبات.";
            $basePrice = 320;
            break;
        case "romantic":
            $scentFamily = "فانيليا ناعمة وياسمين";
            $perfumeTitle = "ندى الورد";
            $vibeNote = "لمسة أنثوية ناعمة تجمع بين الدفء والرقة بتناغم جميل.";
            $basePrice = 260;
            break;
    }

    if ($occasion === "gala") {
        $basePrice += 60;
        $edition = "إصدار مسائي مركز (Extrait)";
    } elseif ($occasion === "daily") {
        $basePrice -= 20;
        $edition = "إصدار يومي عملي (Eau de Toilette)";
    } else {
        $edition = "إصدار متوازن (Eau de Parfum)";
    }

    if ($budget >= $basePrice) {
        $fits = true;
        $budgetStatus = "مناسب لميزانيتك، ويتبقى لك " . ($budget - $basePrice) . " ر.س.";
    } else {
        $fits = false;
        $budgetStatus = "أعلى من ميزانيتك بـ " . ($basePrice - $budget) . " ر.س، ويُنصح باختيار عبوة أصغر.";
    }

    return [
        'title' => $perfumeTitle,
        'family' => $scentFamily,
        'edition' => $edition,
        'note' => $vibeNote,
        'price' => $basePrice,
        'fits' => $fits,
        'budgetStatus' => $budgetStatus,
        'image' => "images/" . $mood . ".jpg",
    ];
}

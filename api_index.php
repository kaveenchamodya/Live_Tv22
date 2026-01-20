<?php
// 1. URL එකෙන් ID එක ලබාගැනීම (උදා: index.php?id=fox)
$id = isset($_GET['id']) ? $_GET['id'] : '';

// 2. ලින්ක් එක තෝරාගැනීම
switch ($id) {
    case 'fox501':
        $final_url = "https://jzrfxycmsc.kagdb624.com/live/P4B9TB9xR8/humongous2tonight/4748.ts?token=ShJcU0BbQQNHWgQOU1oEDA8CUwNSVABTAFIDAVcHVVBVAgYGV1EHXVEbGBpEF0dcWF1vWQIXXlUGVlobRxFAV0NvXVYRCUEIUAsHDQ5TFxUbRFldAxdeUAZUWg5XUQsDAxwWQlpXQQNHCgQIBFoFChscElUeQQETXwMOaAEBRVtSVRYIXUYPVUkbW1ZoB1BUWF5UElwXVEMdQAtEFUYJXERcWB4RUQpNF1hAXRVZFwwOBQQSShcHDkQMFkUcRgkQZGMWHhFWG00AV0dRWA0XAxtEQxJKFw0SbhAHRBEWVlNcVUYQCRFTG0kbWVlPPFZWV15VUxJcCw9CQFgVVEYfEFxfWltHXBFmFVBQGg1BDAANAAkAREg=";
        break;

    case 'willow':
        // මෙතනට වෙනත් ලින්ක් එකක් පසුව දාන්න පුළුවන්
        $final_url = "https://another-link-here.com/stream.m3u8";
        break;

    default:
        // කිසිවක් නැතිනම් redirect වන default ලින්ක් එක
        $final_url = "https://jzrfxycmsc.kagdb624.com/live/P4B9TB9xR8/humongous2tonight/4748.ts?token=ShJcU0BbQQNHWgQOU1oEDA8CUwNSVABTAFIDAVcHVVBVAgYGV1EHXVEbGBpEF0dcWF1vWQIXXlUGVlobRxFAV0NvXVYRCUEIUAsHDQ5TFxUbRFldAxdeUAZUWg5XUQsDAxwWQlpXQQNHCgQIBFoFChscElUeQQETXwMOaAEBRVtSVRYIXUYPVUkbW1ZoB1BUWF5UElwXVEMdQAtEFUYJXERcWB4RUQpNF1hAXRVZFwwOBQQSShcHDkQMFkUcRgkQZGMWHhFWG00AV0dRWA0XAxtEQxJKFw0SbhAHRBEWVlNcVUYQCRFTG0kbWVlPPFZWV15VUxJcCw9CQFgVVEYfEFxfWltHXBFmFVBQGg1BDAANAAkAREg=";
        break;
}

// 3. එම ලින්ක් එකට යොමු කිරීම
header("Location: " . $final_url);
exit();
?>
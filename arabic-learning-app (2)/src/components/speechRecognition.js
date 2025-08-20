function normalizeArabic(str) {
  return str
    .replace(/ة/g, "ه")
    .replace(/ى/g, "ي")
    .replace(/أ|إ|آ/g, "ا")
    .replace(/[ًٌٍَُِّْ]/g, "") // remove diacritics
    .replace(/\s+/g, "")        // remove spaces
    .trim();
}

function convertToComparableForm(str) {
  const numberMap = {
    "0": "صفر", "1": "واحد", "2": "اثنان", "3": "ثلاثه", "4": "اربعه",
    "5": "خمسه", "6": "سته", "7": "سبعه", "8": "ثمانيه", "9": "تسعه",
    "10": "عشره", "11": "احدعشر", "12": "اثناعشر", "13": "ثلاثهعشر",
    "14": "اربعهعشر", "15": "خمسهعشر", "16": "ستهعشر", "17": "سبعهعشر",
    "18": "ثمانيهعشر", "19": "تسعهعشر", "20": "عشرون"
  };

  const reverseMap = Object.entries(numberMap).reduce((acc, [digit, word]) => {
    acc[digit] = normalizeArabic(word);       // match "12" → "اثناعشر"
    acc[word] = normalizeArabic(word);        // match "اثنا عشر" → "اثناعشر"
    return acc;
  }, {});

  const norm = normalizeArabic(str);

  // Convert "17" to "سبعهعشر" etc.
  if (!isNaN(norm) && reverseMap[norm]) return reverseMap[norm];

  // If word form already exists in map
  if (reverseMap[norm]) return reverseMap[norm];

  return norm; // fallback
}

export function startSpeechRecognition(targetWord, onResult, onError) {
  const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;

  if (!SpeechRecognition) {
    onError("Speech Recognition not supported");
    return;
  }

  const recognition = new SpeechRecognition();
  recognition.lang = 'ar-EG';
  recognition.interimResults = false;
  recognition.maxAlternatives = 1;

  recognition.onresult = (event) => {
    const spoken = event.results[0][0].transcript.trim();

    const isCorrect =
      convertToComparableForm(spoken) === convertToComparableForm(targetWord);

    onResult(spoken, isCorrect);
  };

  recognition.onerror = (event) => {
    onError(event.error || "Unknown recognition error");
  };

  recognition.start();
}

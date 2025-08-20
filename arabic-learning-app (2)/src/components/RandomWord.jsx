import React, { useState, useEffect } from "react";
import { startSpeechRecognition } from "./speechRecognition";
import HudhudBird from "./HudhudBird";

export default function RandomWord({ playAudio }) {
  const [words, setWords] = useState([]);
  const [spoken, setSpoken] = useState("");
  const [status, setStatus] = useState(null);
  const [listening, setListening] = useState(false);
  const [isSpeaking, setIsSpeaking] = useState(false);
  const [selectedCategory, setSelectedCategory] = useState("All");
  const [categories, setCategories] = useState([]);

  const safeImage = (img) => img || "placeholder.png";
  const safeAudio = (aud) => aud || "placeholder_ar.mp3";

  useEffect(() => {
    fetch("/data.json")
      .then((res) => {
        console.log("🔸 Status:", res.status);
        return res.json();
      })
      .then((json) => {
        console.log("🔹 JSON fetched:", json);

        // استخرج الكلمات من المفتاح الصحيح
        const allWords = Array.isArray(json.vocabulary)
          ? json.vocabulary
          : [];

        console.log("🔸 Words:", allWords);
        setWords(allWords);

        const uniqueCategories = [
          ...new Set(allWords.map((w) => w.category).filter(Boolean)),
        ];
        setCategories(["All", ...uniqueCategories]);
        console.log("🔸 Categories:", ["All", ...uniqueCategories]);
      })
      .catch((err) => console.error("❌ Failed to load words:", err));
  }, []);

  const filteredWords =
    selectedCategory === "All"
      ? words
      : words.filter((w) => w.category === selectedCategory);

  const word =
    filteredWords.length > 0
      ? filteredWords[Math.floor(Math.random() * filteredWords.length)]
      : null;

  const handleSpeak = () => {
    if (!word) return;
    setListening(true);
    startSpeechRecognition(
      word.word,
      (userSpoken, isCorrect) => {
        setSpoken(userSpoken);
        setStatus(isCorrect ? "correct" : "incorrect");
        setListening(false);
      },
      (error) => {
        alert("Speech recognition error: " + error);
        setListening(false);
      }
    );
  };

  const handlePlayArabic = () => {
    if (!word) return;
    const audio = new Audio(`/audio/${safeAudio(word.voice_ar)}`);
    setIsSpeaking(true);
    audio.play();
    audio.onended = () => setIsSpeaking(false);
  };

  if (words.length === 0)
    return <div>Loading words… تأكد من وجود data.json في public/</div>;

  if (!word)
    return (
      <div>
        لا توجد كلمات في هذه الفئة.
        <br />
        <select
          value={selectedCategory}
          onChange={(e) => setSelectedCategory(e.target.value)}
        >
          {categories.map((cat, i) => (
            <option key={i} value={cat}>
              {cat}
            </option>
          ))}
        </select>
      </div>
    );

  return (
    <div className="border p-4 rounded shadow text-center">
      <div className="mb-4">
        <label className="block mb-2 font-medium">اختر فئة:</label>
        <select
          value={selectedCategory}
          onChange={(e) => setSelectedCategory(e.target.value)}
          className="p-2 border rounded w-full"
        >
          {categories.map((cat, i) => (
            <option key={i} value={cat}>
              {cat}
            </option>
          ))}
        </select>
      </div>
      <h2 className="text-xl font-bold mb-2">{word.translation}</h2>
      <p className="text-3xl mb-2">{word.word}</p>
      <img
        src={`/images/${safeImage(word.image)}`}
        alt={word.translation}
        className="w-32 h-32 mx-auto mb-2"
      />
      <HudhudBird isSpeaking={isSpeaking} />
      <div className="flex justify-center gap-4 mb-2">
        <button
          onClick={handlePlayArabic}
          className="bg-blue-500 text-white px-4 py-1 rounded"
        >
          Arabic Audio
        </button>
        <button
          onClick={() => playAudio(safeAudio(word.voice_en))}
          className="bg-yellow-500 text-black px-4 py-1 rounded"
        >
          English Audio
        </button>
        <button
          onClick={handleSpeak}
          disabled={listening}
          className={`bg-green-600 text-white px-4 py-1 rounded ${
            listening ? "opacity-50 cursor-not-allowed" : ""
          }`}
        >
          🎤 Say it
        </button>
      </div>
      {spoken && (
        <p className="text-lg">
          You said: <strong>{spoken}</strong> –{" "}
          {status === "correct" ? "✅ Correct!" : "❌ Try again"}
        </p>
      )}
    </div>
  );
}

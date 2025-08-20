import React, { useState, useEffect } from "react";
import { BrowserRouter as Router, Routes, Route, Link } from "react-router-dom";
import "./i18n";
import { useTranslation } from "react-i18next";

import Quiz from "./components/Quiz";
import Teaching from "./components/Teaching";
import Alphabet from "./components/Alphabet";
import RandomWord from "./components/RandomWord";
import ArrangeQuiz from "./components/ArrangeQuiz";

export default function App() {
  const [data, setData] = useState(null);
  const [currentWord, setCurrentWord] = useState(null);
  const [quizIndex, setQuizIndex] = useState(0);
  const [selected, setSelected] = useState(null);
  const [selectedCategory, setSelectedCategory] = useState(null);
  const [categoryIndex, setCategoryIndex] = useState(0);
  const [alphabetIndex, setAlphabetIndex] = useState(0);
  const { t } = useTranslation();

  useEffect(() => {
    fetch("/data.json")
      .then((res) => res.json())
      .then(setData)
      .catch(() => alert("Failed to load data"));
  }, []);

  if (!data) return <p>Loading...</p>;

  const safeAudio = (aud) => aud || "placeholder_ar.mp3";

  const playAudio = (file) => {
    const audio = new Audio(`/audio/${file}`);
    audio.onerror = () => {
      console.warn(`Audio file not found: ${file}. Using placeholder.`);
      audio.src = "/audio/placeholder_ar.mp3";
      audio.play();
    };
    audio.play().catch(() => {
      audio.src = "/audio/placeholder_ar.mp3";
      audio.play();
    });
  };

  const randomWord = () => {
    const random = data.vocabulary[Math.floor(Math.random() * data.vocabulary.length)];
    setCurrentWord(random);
  };

  const currentQuiz = data.quizzes[quizIndex];
  const categories = [...new Set(data.vocabulary.map((item) => item.category))];
  const wordsInCategory = selectedCategory
    ? data.vocabulary.filter((item) => item.category === selectedCategory)
    : [];
  const currentTeachingWord = wordsInCategory[categoryIndex];
  const currentLetter = data.alphabet[alphabetIndex];
  const exampleWord = data.vocabulary.find((word) =>
    word.word.startsWith(currentLetter.letter)
  );

  return (
    <Router>
      <main className="p-4 max-w-xl mx-auto text-center">
        <h1 className="text-2xl font-bold mb-4">{t("title")}</h1>
        <nav className="flex justify-center gap-4 mb-6">
          <Link to="/" className="bg-gray-200 px-4 py-2 rounded">Home</Link>
          <Link to="/learn" className="bg-gray-200 px-4 py-2 rounded">Learn</Link>
          <Link to="/quiz" className="bg-gray-200 px-4 py-2 rounded">Quiz</Link>
          <Link to="/alphabet" className="bg-gray-200 px-4 py-2 rounded">Alphabet</Link>
          <Link to="/arrange" className="bg-gray-200 px-4 py-2 rounded">Arrange Sentences</Link>
        </nav>

        <Routes>
          <Route path="/" element={
            <>
              <button className="bg-green-600 text-white py-2 px-4 rounded mb-4" onClick={randomWord}>
                Show Random Word
              </button>
              <RandomWord word={currentWord} playAudio={playAudio} />
            </>
          } />


          <Route path="/quiz" element={
            <Quiz
              currentQuiz={currentQuiz}
              quizIndex={quizIndex}
              total={data.quizzes.length}
              selected={selected}
              onAnswer={(choice) => {
                setSelected(choice);
                setTimeout(() => {
                  setSelected(null);
                  setQuizIndex((i) => (i + 1) % data.quizzes.length);
                }, 1000);
              }}
            />
          } />

          <Route path="/learn" element={
            selectedCategory ? (
              <>
                <button
                  onClick={() => {
                    setSelectedCategory(null);
                    setCategoryIndex(0);
                  }}
                  className="bg-red-500 text-white px-4 py-2 mb-4 rounded"
                >
                  ← Change Category
                </button>
                <Teaching
                  currentWord={currentTeachingWord}
                  category={selectedCategory}
                  progress={((categoryIndex + 1) / wordsInCategory.length) * 100}
                  playAudio={playAudio}
                  onBack={() => setCategoryIndex((i) => Math.max(i - 1, 0))}
                  onNext={() => {
                    if (categoryIndex + 1 < wordsInCategory.length) {
                      setCategoryIndex(categoryIndex + 1);
                    } else {
                      setSelectedCategory(null);
                      setCategoryIndex(0);
                    }
                  }}
                />
              </>
            ) : (
              <div className="space-y-2">
                {categories.map((cat, idx) => (
                  <button
                    key={idx}
                    onClick={() => {
                      setSelectedCategory(cat);
                      setCategoryIndex(0);
                    }}
                    className="bg-slate-100 hover:bg-slate-200 w-full py-2 rounded shadow"
                  >
                    {cat}
                  </button>
                ))}
              </div>
            )
          } />

          <Route path="/alphabet" element={
            <Alphabet
              currentLetter={currentLetter}
              exampleWord={exampleWord}
              progress={((alphabetIndex + 1) / data.alphabet.length) * 100}
              playAudio={playAudio}
              onBack={() => setAlphabetIndex((i) => Math.max(i - 1, 0))}
              onNext={() => setAlphabetIndex((i) => (i + 1) % data.alphabet.length)}
            />
          } />

          <Route path="/arrange" element={<ArrangeQuiz />} />
        </Routes>
      </main>
    </Router>
  );
}

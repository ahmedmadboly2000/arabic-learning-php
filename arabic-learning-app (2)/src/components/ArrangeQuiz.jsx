import React, { useEffect, useState } from "react";

export default function ArrangeQuiz() {
  const [data, setData] = useState([]);
  const [current, setCurrent] = useState(0);
  const [selectedWords, setSelectedWords] = useState([]);

  useEffect(() => {
    fetch("/data.json")
      .then(res => res.json())
      .then(json => {
        setData(json.arrange_sentences);
      });
  }, []);

  const handleWordClick = (word) => {
    if (!selectedWords.includes(word)) {
      setSelectedWords([...selectedWords, word]);
    }
  };

  const checkAnswer = () => {
    const userAnswer = selectedWords.join(" ");
    const correctAnswer = data[current].correct;
    return userAnswer === correctAnswer;
  };

  const resetQuestion = () => {
    setSelectedWords([]);
    setCurrent((prev) => (prev + 1) % data.length);
  };

  if (!data.length) return <div>Loading...</div>;

  const currentQuestion = data[current];

  return (
    <div className="p-4">
      <h2 className="text-xl font-bold mb-4">🔠 Arrange the words:</h2>

      <div className="flex flex-wrap gap-3 mb-4">
        {currentQuestion.shuffled.map((word, idx) => (
          <button
            key={idx}
            onClick={() => handleWordClick(word)}
            className="bg-yellow-100 text-black border px-4 py-2 rounded shadow"
          >
            {word}
          </button>
        ))}
      </div>

      <div className="mb-4">
        <p><strong>Selected:</strong> {selectedWords.join(" ")}</p>
      </div>

      <div className="flex gap-2">
        <button
          className="bg-green-500 text-white px-4 py-2 rounded"
          onClick={() => {
            if (checkAnswer()) {
              alert("✅ Correct!");
              resetQuestion();
            } else {
              alert("❌ Incorrect. Try again.");
            }
          }}
        >
          Submit
        </button>
        <button
          className="bg-gray-400 text-white px-4 py-2 rounded"
          onClick={() => setSelectedWords([])}
        >
          Reset Selection
        </button>
      </div>
    </div>
  );
}

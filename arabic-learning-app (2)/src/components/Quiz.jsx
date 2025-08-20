import React from "react";

export default function Quiz({ currentQuiz, quizIndex, total, selected, onAnswer }) {
  const progress = ((quizIndex + 1) / total) * 100;

  return (
    <>
      <div className="w-full bg-gray-200 h-2 rounded mb-2">
        <div
          className="bg-green-500 h-2 rounded"
          style={{ width: `${progress}%` }}
        ></div>
      </div>

      <div className="border p-4 rounded shadow">
        <h2 className="text-lg font-bold mb-2">Quiz</h2>
        <p className="mb-2">{currentQuiz.question_en}</p>
        <ul className="space-y-2">
          {currentQuiz.choices.map((choice, idx) => (
            <li key={idx}>
              <button
                className={`w-full py-2 rounded ${
                  selected === choice
                    ? choice === currentQuiz.correct_answer
                      ? "bg-green-400"
                      : "bg-red-400"
                    : "bg-gray-100 hover:bg-gray-300"
                }`}
                onClick={() => onAnswer(choice)}
              >
                {choice}
              </button>
            </li>
          ))}
        </ul>
      </div>
    </>
  );
}

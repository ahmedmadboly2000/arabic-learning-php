import React from "react";

export default function Teaching({
  currentWord,
  category,
  progress,
  playAudio,
  onBack,
  onNext
}) {
  const safeImage = (img) => img || "placeholder.png";
  const safeAudio = (aud) => aud || "placeholder_ar.mp3";

  return (
    <>
      <div className="w-full bg-gray-200 h-2 rounded mb-2">
        <div
          className="bg-blue-500 h-2 rounded"
          style={{ width: `${progress}%` }}
        ></div>
      </div>

      <div className="border p-4 rounded shadow">
        <h2 className="text-lg font-bold mb-2">{category}</h2>
        <p className="text-3xl mb-2">{currentWord.word}</p>
        <p className="mb-2">{currentWord.translation}</p>

        <img
          src={`/images/${safeImage(currentWord.image)}`}
          alt={currentWord.translation}
          className="w-32 h-32 mx-auto mb-2"
        />

        <div className="flex justify-center gap-4 mb-4">
          <button
            onClick={() => playAudio(safeAudio(currentWord.voice_ar))}
            className="bg-blue-500 text-white px-4 py-1 rounded"
          >
            Arabic Audio
          </button>
          <button
            onClick={() => playAudio(safeAudio(currentWord.voice_en))}
            className="bg-yellow-500 text-black px-4 py-1 rounded"
          >
            English Audio
          </button>
        </div>

        <div className="flex justify-center gap-4">
          <button
            className="bg-gray-300 px-4 py-1 rounded"
            onClick={onBack}
            disabled={progress <= 0}
          >
            Back
          </button>
          <button
            className="bg-green-600 text-white px-4 py-1 rounded"
            onClick={onNext}
          >
            Next
          </button>
        </div>
      </div>
    </>
  );
}

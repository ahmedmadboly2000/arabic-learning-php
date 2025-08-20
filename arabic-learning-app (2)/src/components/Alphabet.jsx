import React from "react";
import DrawLetter from "./DrawLetter";
import ImageWithFallback from "./ImageWithFallback";
import { safeAudio } from "../mediaHelpers"; // Adjust the path if needed
import { useTranslation } from "react-i18next";

export default function Alphabet({
  currentLetter,
  exampleWord,
  progress,
  playAudio,
  onBack,
  onNext
}) {
  const { t } = useTranslation(); // ✅ Hook must be called here inside the component

  return (
    <>
      <div className="w-full bg-gray-200 h-2 rounded mb-2">
        <div className="bg-purple-500 h-2 rounded" style={{ width: `${progress}%` }}></div>
      </div>
      <div className="border p-4 rounded shadow">
        <h2 className="text-lg font-bold mb-2">Arabic Alphabet</h2>
        <p className="text-6xl mb-2">{currentLetter.letter}</p>
        <p className="mb-2 text-xl">{currentLetter.name_en}</p>

        <ImageWithFallback
          src={currentLetter.image}
          alt={currentLetter.name_en}
          className="w-24 h-24 mx-auto mb-2"
        />

        <div className="flex justify-center gap-4 mb-4">
          <button
            onClick={() => playAudio(safeAudio(currentLetter.voice_ar))}
            className="bg-blue-500 text-white px-4 py-1 rounded"
          >
            {t("arabicAudio")}
          </button>
          <button
            onClick={() => playAudio(safeAudio(currentLetter.voice_en))}
            className="bg-yellow-500 text-black px-4 py-1 rounded"
          >
            {t("englishAudio")}
          </button>
        </div>

        {exampleWord && (
          <div className="mt-4 border-t pt-4">
            <p className="text-lg font-semibold mb-2">{t("example")}: {exampleWord.word}</p>
            <p className="mb-2">{exampleWord.translation}</p>
            <ImageWithFallback
              src={exampleWord.image}
              alt={exampleWord.translation}
              className="w-32 h-32 mx-auto mb-2"
            />

            <div className="flex justify-center gap-4">
              <button
                onClick={() => playAudio(safeAudio(exampleWord.voice_ar))}
                className="bg-blue-500 text-white px-4 py-1 rounded"
              >
                {t("arabicAudio")}
              </button>
              <button
                onClick={() => playAudio(safeAudio(exampleWord.voice_en))}
                className="bg-yellow-500 text-black px-4 py-1 rounded"
              >
                {t("englishAudio")}
              </button>
            </div>
          </div>
        )}

        <div className="flex justify-center gap-4 mt-6">
          <button className="bg-gray-300 px-4 py-1 rounded" onClick={onBack}>
            {t("back")}
          </button>
          <button className="bg-green-600 text-white px-4 py-1 rounded" onClick={onNext}>
            {t("next")}
          </button>
        </div>

        <DrawLetter modelLetter={currentLetter.letter} />
      </div>
    </>
  );
}

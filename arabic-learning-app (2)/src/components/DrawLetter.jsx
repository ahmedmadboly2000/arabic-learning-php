import React from "react";
import { ReactSketchCanvas } from "react-sketch-canvas";

export default function DrawLetter({ modelLetter }) {
  const canvasRef = React.useRef();

  const handleClear = () => {
    canvasRef.current.clearCanvas();
  };

  return (
    <div className="border p-4 rounded shadow mt-6">
      <h2 className="text-lg font-bold mb-2">Try Writing: {modelLetter}</h2>
      <div className="relative w-[300px] h-[300px] mx-auto mb-4">
        {/* faint background letter */}
        <div className="absolute inset-0 z-0 flex items-center justify-center text-[200px] text-gray-300 select-none pointer-events-none">
          {modelLetter}
        </div>

        {/* drawing canvas */}
        <ReactSketchCanvas
          ref={canvasRef}
          width="300px"
          height="300px"
          strokeWidth={3}
          strokeColor="black"
          canvasColor="transparent"
          style={{ zIndex: 10, position: "relative" }}
        />
      </div>

      <button
        onClick={handleClear}
        className="bg-red-500 text-white px-4 py-2 rounded"
      >
        Clear
      </button>
    </div>
  );
}

import React from "react";

export default function HudhudBird({ isSpeaking }) {
  return (
    <svg viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg" style={{ width: 150 }}>
      {/* Body */}
      <ellipse cx="150" cy="200" rx="40" ry="60" fill="#d18f36" />

      {/* Wing */}
      <path d="M150 180 C180 160, 190 190, 160 210" fill="#a4641a" />

      {/* Eye */}
      <circle cx="165" cy="170" r="6" fill="#fff" />
      <circle cx="165" cy="170" r="3" fill="#000" />

      {/* Crest */}
      <path d="M150 135 L140 110" stroke="#f79e1b" strokeWidth="5" />
      <path d="M150 135 L150 105" stroke="#f79e1b" strokeWidth="5" />
      <path d="M150 135 L160 110" stroke="#f79e1b" strokeWidth="5" />

      {/* Beak Top */}
      <path d="M150 150 L200 140" stroke="black" strokeWidth="3" />

      {/* Beak Bottom - conditional animate */}
      <path id="beakBottom" d="M150 150 L200 155" stroke="black" strokeWidth="3">
        {isSpeaking && (
          <animate
            attributeName="d"
            dur="0.6s"
            repeatCount="indefinite"
            values="M150 150 L200 155; M150 150 L200 160; M150 150 L200 155"
          />
        )}
      </path>

      {/* Feet */}
      <path d="M140 260 L130 275" stroke="#754c24" strokeWidth="4" />
      <path d="M160 260 L170 275" stroke="#754c24" strokeWidth="4" />
    </svg>
  );
}

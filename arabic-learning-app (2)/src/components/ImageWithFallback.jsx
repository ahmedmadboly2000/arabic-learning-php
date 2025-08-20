import React, { useState } from "react";

export default function ImageWithFallback({ src, alt, className }) {
  const [imgSrc, setImgSrc] = useState(src);

  const handleError = () => {
    setImgSrc("/images/placeholder.jpg");
  };

  return (
    <img
      src={imgSrc}
      alt={alt}
      className={className}
      onError={handleError}
    />
  );
}

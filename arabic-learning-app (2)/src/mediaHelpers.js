export const safeImage = (img) => {
  if (!img || img === "" || img === "null" || img === "undefined") {
    return "/images/placeholder.jpg";
  }
  return `/images/${img}`;
};

export const safeAudio = (aud) => {
  if (!aud || aud === "" || aud === "null" || aud === "undefined") {
    return "/audio/placeholder_ar.mp3";
  }
  return `/audio/${aud}`;
};

import { useEffect, useRef, useState } from "react";

    const LANGS = [
    { code: "km", label: "Khmer", flag: "/images/flags/cambodia.png" },
    { code: "en", label: "English", flag: "/images/flags/england.png" },
    ];

export default function LanguageFlagSelect({ value = "en", onChange }) {
  const [open, setOpen] = useState(false);
  const wrapRef = useRef(null);

  const current = LANGS.find((l) =>l.code === value) || LANGS[1];

  useEffect(() => {
    const onDown = (e) => {
      if (wrapRef.current && !wrapRef.current.contains(e.target)) setOpen(false);
    };
    document.addEventListener("mousedown", onDown);
    return () => document.removeEventListener("mousedown", onDown);
  }, []);

  return (
    <div ref={wrapRef} className="relative">
      {/* Button: flag only */}
      <button
        type="button"
        onClick={() => setOpen((s) => !s)}
        className="flex h-10 w-10 items-center justify-center rounded-lg border border-gray-200 bg-white shadow-theme-xs
                   hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:hover:bg-gray-800"
        title={current.label}
      >
        <img
          src={current.flag}
          alt={current.label}
          className="h-6 w-6 rounded-sm object-cover"
        />
      </button>

      {/* Dropdown */}
      {open && (
        <div
          className="absolute right-0 mt-2 w-16 rounded-xl border border-gray-200 bg-white p-1 shadow-lg
                     dark:border-gray-800 dark:bg-gray-900"
        >
          {LANGS.map((l) => (
            <button
              key={l.code}
              type="button"
              onClick={() => {
                onChange?.(l.code);
                setOpen(false);
              }}
              className={`flex w-full items-center justify-center rounded-lg p-2 hover:bg-gray-50
                          dark:hover:bg-gray-800 ${
                            value === l.code ? "ring-2 ring-brand-500" : ""
                          }`}
              title={l.label}
            >
              <img
                src={l.flag}
                alt={l.label}
                className="h-6 w-6 rounded-sm object-cover"
              />
            </button>
          ))}
        </div>
      )}
    </div>
  );
}

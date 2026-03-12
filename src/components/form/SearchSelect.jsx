import { useState, useRef, useEffect } from "react";
import { IoIosArrowDown } from "react-icons/io";
export default function SearchSelect({
  options = [],
  placeholder = "Select option",
  onChange,
}) {
  const [open, setOpen] = useState(false);
  const [search, setSearch] = useState("");
  const [selected, setSelected] = useState(null);
  const dropdownRef = useRef();

  // Close when click outside
  useEffect(() => {
    const handleClickOutside = (event) => {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target)) {
        setOpen(false);
      }
    };
    document.addEventListener("mousedown", handleClickOutside);
    return () => document.removeEventListener("mousedown", handleClickOutside);
  }, []);

  const filteredOptions = options.filter((option) =>
    option.label.toLowerCase().includes(search.toLowerCase()),
  );

  const handleSelect = (option) => {
    setSelected(option);
    setOpen(false);
    onChange && onChange(option.value);
  };

  return (
    <div className="relative w-full" ref={dropdownRef}>
      {/* Select Box */}
      <div
        onClick={() => setOpen(!open)}
        className="flex h-11 w-full cursor-pointer items-center justify-between rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-700 shadow-sm hover:border-gray-400 focus:ring-2 focus:ring-blue-200 dark:bg-gray-900 dark:border-gray-700 dark:text-white"
      >
        <span className={`${!selected && "text-gray-400"}`}>
          {selected ? selected.label : placeholder}
        </span>
        <span className="text-gray-400  ">
          <IoIosArrowDown size={15} />
        </span>
      </div>

      {/* Dropdown */}
      {open && (
        <div className="absolute z-50 mt-2 w-full rounded-xl border border-gray-200 bg-white shadow-lg dark:bg-gray-900 dark:border-gray-700">
          {/* Search Input */}
          <div>
            <input
              type="text"
              placeholder="Search..."
              value={search}
              onChange={(e) => setSearch(e.target.value)}
              className="w-full rounded-md  border-gray-200 px-3 py-2 text-sm focus:border-blue-400 focus:outline-none dark:bg-gray-800 dark:border-gray-700 dark:text-white border-0"
            />
            <hr />
          </div>

          {/* Options */}
          <div className="max-h-[180px] overflow-y-auto scrollbar-hide ">
            {filteredOptions.length > 0 ? (
              filteredOptions.map((option) => (
                <div
                  key={option.value}
                  onClick={() => handleSelect(option)}
                  className={`cursor-pointer px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 dark:hover:bg-gray-800 ${
                    selected?.value === option.value
                      ? "bg-gray-100 dark:bg-gray-800 font-medium"
                      : ""
                  }`}
                >
                  {option.label}
                </div>
              ))
            ) : (
              <div className="px-4 py-2 text-sm text-gray-400">
                No results found
              </div>
            )}
          </div>
        </div>
      )}
    </div>
  );
}

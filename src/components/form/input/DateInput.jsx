import { useCallback, useState } from "react";
import { FaRegCalendarAlt } from "react-icons/fa";
import DatePicker from "../date-picker";

function createDateInputId() {
  return `date-input-${Math.random().toString(36).slice(2, 10)}`;
}

export default function DateInput({
  placeholder = "mm / dd / yyyy",
  defaultDate,
  mode = "single",
  onChange,
}) {
  const [inputId] = useState(createDateInputId);

  const handleChange = useCallback(
    (selectedDates, currentDateString, instance) => {
      if (onChange) {
        onChange(selectedDates, currentDateString, instance);
      }
    },
    [onChange]
  );

  return (
    <div className="relative w-full">
  
      {/* Date Picker */}
      <DatePicker
        id={inputId}
        mode={mode}
        defaultDate={defaultDate}
        placeholder={placeholder}
        onChange={handleChange}
        className="h-11 w-full rounded-lg border border-gray-300 bg-white pl-10 pr-4 text-sm text-gray-700 shadow-sm transition focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 dark:border-gray-700 dark:bg-gray-900 dark:text-white"
      />
    </div>
  );
}
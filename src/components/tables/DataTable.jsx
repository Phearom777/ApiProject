import { useMemo, useState } from "react";
import {
  Table,
  TableBody,
  TableCell,
  TableHeader,
  TableRow,
} from "../../components/ui/table";
import {
  MdKeyboardArrowLeft,
  MdKeyboardArrowRight,
  MdKeyboardDoubleArrowLeft,
  MdKeyboardDoubleArrowRight,
} from "react-icons/md";

const DataTable = ({
  columns,
  data,
  actions,
  actionsLabel = "Action",
  perPageOptions = [10, 20, 50],
  defaultPerPage = 10,
}) => {
  const [page, setPage] = useState(1);
  const [perPage, setPerPage] = useState(defaultPerPage);

  const total = data?.length || 0;
  const totalPages = Math.max(1, Math.ceil(total / perPage));

  // keep page valid when perPage changes
  if (page > totalPages) setPage(totalPages);

  const startIndex = (page - 1) * perPage;
  const endIndex = Math.min(startIndex + perPage, total);

  const pageData = useMemo(() => {
    return (data || []).slice(startIndex, endIndex);
  }, [data, startIndex, endIndex]);

  const goToPage = (p) => {
    const next = Math.min(Math.max(1, p), totalPages);
    setPage(next);
  };

  const pagesToShow = useMemo(() => {
    // show at most 5 pages (like 1 2 3 4 5)
    const max = 5;
    let start = Math.max(1, page - 2);
    let end = Math.min(totalPages, start + max - 1);
    start = Math.max(1, end - max + 1);

    const pages = [];
    for (let i = start; i <= end; i++) pages.push(i);
    return pages;
  }, [page, totalPages]);
  const hasActions = typeof actions === "function";
  return (
    <div className="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-white/[0.05] dark:bg-white/[0.03]">
      <div className="max-w-full overflow-x-auto">
        <Table>
          {/* Header */}
          <TableHeader className="border-b border-gray-100 dark:border-white/[0.05]">
            <TableRow>
              {columns.map((col) => (
                <TableCell
                  key={col.key || col.label}
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-start text-theme-xs dark:text-gray-400"
                >
                  {col.label}
                </TableCell>
              ))}
              {hasActions && (
                <TableCell
                  isHeader
                  className="px-5 py-3 font-medium text-gray-500 text-center text-theme-xs dark:text-gray-400"
                >
                  {actionsLabel}
                </TableCell>
              )}
            </TableRow>
          </TableHeader>

          {/* Body */}
          <TableBody className="divide-y divide-gray-100 dark:divide-white/[0.05]">
            {pageData.map((row, i) => (
              <TableRow key={row.id ?? i}>
                {columns.map((col) => (
                  <TableCell
                    key={col.key || col.label}
                    className="px-5 py-4 text-start text-theme-sm text-gray-500 dark:text-gray-400"
                  >
                    {col.render ? col.render(row) : row[col.key]}
                  </TableCell>
                ))}
                {hasActions && (
                  <TableCell className="px-5 py-4 text-end">
                    {actions(row)}
                  </TableCell>
                )}
              </TableRow>
            ))}

            {total === 0 && (
              <TableRow>
                <TableCell
                  className="px-5 py-6 text-center text-gray-500"
                  // colSpan={columns.length}
                  colSpan={columns.length + (hasActions ? 1 : 0)}
                >
                  No data
                </TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </div>

      {/* Pagination Footer */}
      <div className="flex flex-col gap-3 border-t border-gray-100 px-5 py-4 dark:border-white/[0.05] sm:flex-row sm:items-center sm:justify-between">
        {/* Left: showing text + per page */}
        <div className="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400">
          <span>
            Showing <b>{total === 0 ? 0 : startIndex + 1}</b> to{" "}
            <b>{endIndex}</b> of <b>{total}</b> entities
          </span>

          <select
            value={perPage}
            onChange={(e) => {
              setPerPage(Number(e.target.value));
              setPage(1);
            }}
            className="rounded-md border border-gray-200 bg-white px-2 py-1 text-sm dark:border-gray-700 dark:bg-gray-900"
          >
            {perPageOptions.map((n) => (
              <option key={n} value={n}>
                {n}
              </option>
            ))}
          </select>
        </div>

        {/* Right: buttons */}
        <div className="flex items-center gap-2">
          <button
            onClick={() => goToPage(1)}
            disabled={page === 1}
            className="h-9 w-9 flex items-center justify-center rounded-lg border text-sm dark:border-gray-700 text-gray-400 cursor-not-allowed"
          >
            <MdKeyboardDoubleArrowLeft />
          </button>

          <button
            onClick={() => goToPage(page - 1)}
            disabled={page === 1}
            className="h-9 w-9 flex items-center justify-center rounded-lg border text-sm dark:border-gray-700 text-gray-400"
          >
            <MdKeyboardArrowLeft />
          </button>

          {pagesToShow.map((p) => (
            <button
              key={p}
              onClick={() => goToPage(p)}
              className={`h-9 w-9 rounded-lg border text-sm dark:border-gray-700 ${
                p === page
                  ? "bg-brand-500 text-white border-brand-500"
                  : "border-gray-200 text-gray-700 dark:text-gray-300"
              }`}
            >
              {p}
            </button>
          ))}

          <button
            onClick={() => goToPage(page + 1)}
            disabled={page === totalPages}
            className="h-9 w-9 flex items-center justify-center rounded-lg border text-sm dark:border-gray-700 text-gray-400"
          >
            <MdKeyboardArrowRight />
          </button>

          <button
            onClick={() => goToPage(totalPages)}
            disabled={page === totalPages}
            className="h-9 w-9 flex items-center justify-center rounded-lg border text-sm
          dark:border-gray-700 text-gray-400 cursor-not-allowed
                    ">
            <MdKeyboardDoubleArrowRight />
          </button>
        </div>
      </div>
    </div>
  );
};

export default DataTable;

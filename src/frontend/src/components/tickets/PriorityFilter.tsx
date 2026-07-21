import type { Priority } from '../../types/ticket';
import { PRIORITY_FILTER_OPTIONS } from '../../types/ticket';

interface PriorityFilterProps {
  value: '' | Priority;
  onChange: (value: '' | Priority) => void;
}

export function PriorityFilter({ value, onChange }: PriorityFilterProps) {
  return (
    <select
      value={value}
      onChange={(e) => onChange(e.target.value as '' | Priority)}
      className="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
      aria-label="Filter by priority"
    >
      {PRIORITY_FILTER_OPTIONS.map((opt) => (
        <option key={opt.value || 'all'} value={opt.value}>
          {opt.label}
        </option>
      ))}
    </select>
  );
}

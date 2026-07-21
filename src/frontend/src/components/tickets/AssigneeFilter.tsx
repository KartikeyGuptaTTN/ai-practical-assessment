import type { TicketUser } from '../../types/ticket';

interface AssigneeFilterProps {
  value: string;
  users: TicketUser[];
  onChange: (value: string) => void;
}

export function AssigneeFilter({ value, users, onChange }: AssigneeFilterProps) {
  return (
    <select
      value={value}
      onChange={(e) => onChange(e.target.value)}
      className="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
      aria-label="Filter by assignee"
    >
      <option value="">All Assignees</option>
      {users.map((user) => (
        <option key={user.id} value={user.id}>
          {user.name}
        </option>
      ))}
    </select>
  );
}

import { useActAsUser } from '../../contexts/ActAsUserContext';

export function ActAsUserSelect() {
  const { users, actAsUserId, setActAsUserId, loading, error } = useActAsUser();

  if (loading) {
    return (
      <span className="text-sm text-slate-500 dark:text-slate-400">Loading users…</span>
    );
  }

  if (error) {
    return <span className="text-sm text-red-600">{error}</span>;
  }

  return (
    <label className="flex items-center gap-2 text-sm">
      <span className="font-medium text-slate-600 dark:text-slate-300">Act as user</span>
      <select
        value={actAsUserId ?? ''}
        onChange={(e) => setActAsUserId(Number(e.target.value))}
        className="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-slate-800 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
      >
        {users.map((user) => (
          <option key={user.id} value={user.id}>
            {user.name} ({user.role})
          </option>
        ))}
      </select>
    </label>
  );
}

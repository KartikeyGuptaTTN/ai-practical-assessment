import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { EmptyState } from '../components/common/EmptyState';
import { ErrorBanner } from '../components/common/ErrorBanner';
import { LoadingSkeleton } from '../components/common/LoadingSkeleton';
import { AssigneeFilter } from '../components/tickets/AssigneeFilter';
import { PriorityFilter } from '../components/tickets/PriorityFilter';
import { SearchBar } from '../components/tickets/SearchBar';
import { StatusFilter } from '../components/tickets/StatusFilter';
import { TicketTable } from '../components/tickets/TicketTable';
import { useActAsUser } from '../contexts/ActAsUserContext';
import { useDebounce } from '../hooks/useDebounce';
import { fetchTickets, getApiError } from '../services/api';
import type { Priority, Ticket, TicketStatus } from '../types/ticket';

export function TicketListPage() {
  const { users } = useActAsUser();
  const [search, setSearch] = useState('');
  const [statusFilter, setStatusFilter] = useState<'' | TicketStatus>('');
  const [priorityFilter, setPriorityFilter] = useState<'' | Priority>('');
  const [assigneeFilter, setAssigneeFilter] = useState('');
  const debouncedSearch = useDebounce(search, 300);

  const [tickets, setTickets] = useState<Ticket[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    let cancelled = false;

    async function load() {
      setLoading(true);
      setError('');
      try {
        const data = await fetchTickets({
          q: debouncedSearch || undefined,
          status: statusFilter || undefined,
          priority: priorityFilter || undefined,
          assignedTo: assigneeFilter || undefined,
        });
        if (!cancelled) setTickets(data);
      } catch (err) {
        if (!cancelled) {
          setError(getApiError(err).error);
        }
      } finally {
        if (!cancelled) setLoading(false);
      }
    }

    load();
    return () => {
      cancelled = true;
    };
  }, [debouncedSearch, statusFilter, priorityFilter, assigneeFilter]);

  const hasFilters =
    debouncedSearch !== '' ||
    statusFilter !== '' ||
    priorityFilter !== '' ||
    assigneeFilter !== '';
  const isEmpty = !loading && tickets.length === 0;

  return (
    <div>
      <div className="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <h1 className="text-2xl font-bold text-slate-900 dark:text-slate-100">Tickets</h1>
        <Link
          to="/tickets/new"
          className="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
        >
          New ticket
        </Link>
      </div>

      <div className="mb-6 flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:items-center">
        <SearchBar value={search} onChange={setSearch} />
        <StatusFilter value={statusFilter} onChange={setStatusFilter} />
        <PriorityFilter value={priorityFilter} onChange={setPriorityFilter} />
        <AssigneeFilter
          value={assigneeFilter}
          users={users}
          onChange={setAssigneeFilter}
        />
      </div>

      <ErrorBanner message={error} onDismiss={() => setError('')} />

      {loading ? (
        <LoadingSkeleton />
      ) : isEmpty && !hasFilters ? (
        <EmptyState
          title="No tickets yet"
          description="Create your first support ticket to get started."
          actionLabel="Create ticket"
          actionTo="/tickets/new"
        />
      ) : isEmpty ? (
        <EmptyState
          title="No tickets match your search"
          description="Try adjusting your search or filters."
        />
      ) : (
        <TicketTable tickets={tickets} />
      )}
    </div>
  );
}

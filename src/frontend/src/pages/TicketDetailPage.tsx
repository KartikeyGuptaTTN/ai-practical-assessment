import { useCallback, useEffect, useState } from 'react';
import { Link, useParams } from 'react-router-dom';
import { ErrorBanner } from '../components/common/ErrorBanner';
import { DetailSkeleton } from '../components/common/LoadingSkeleton';
import { CommentSection } from '../components/tickets/CommentSection';
import { StatusControl } from '../components/tickets/StatusControl';
import { TicketFields } from '../components/tickets/TicketFields';
import { TicketForm, type TicketFormValues } from '../components/tickets/TicketForm';
import { useActAsUser } from '../contexts/ActAsUserContext';
import { fetchTicket, getApiError, updateTicket } from '../services/api';
import type { Comment, Ticket } from '../types/ticket';

export function TicketDetailPage() {
  const { id } = useParams<{ id: string }>();
  const ticketId = Number(id);
  const { users } = useActAsUser();

  const [ticket, setTicket] = useState<Ticket | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [editing, setEditing] = useState(false);
  const [bannerError, setBannerError] = useState('');

  const loadTicket = useCallback(async () => {
    if (!ticketId || Number.isNaN(ticketId)) {
      setError('Invalid ticket ID');
      setLoading(false);
      return;
    }

    setLoading(true);
    setError('');
    try {
      const data = await fetchTicket(ticketId);
      setTicket(data);
    } catch (err) {
      setError(getApiError(err).error);
    } finally {
      setLoading(false);
    }
  }, [ticketId]);

  useEffect(() => {
    loadTicket();
  }, [loadTicket]);

  function handleStatusChanged(updated: Ticket) {
    setTicket((prev) =>
      prev ? { ...updated, comments: prev.comments } : updated,
    );
    setBannerError('');
  }

  function handleCommentAdded(comment: Comment) {
    setTicket((prev) =>
      prev
        ? { ...prev, comments: [...(prev.comments ?? []), comment] }
        : prev,
    );
  }

  async function handleUpdate(values: TicketFormValues) {
    if (!ticket) return;

    try {
      const updated = await updateTicket(ticket.id, {
        title: values.title.trim(),
        description: values.description.trim(),
        priority: values.priority,
        assignedTo: values.assignedTo ? Number(values.assignedTo) : null,
      });
      setTicket((prev) =>
        prev ? { ...updated, comments: prev.comments } : updated,
      );
      setEditing(false);
      setBannerError('');
    } catch (err) {
      throw new Error(getApiError(err).error);
    }
  }

  if (loading) {
    return <DetailSkeleton />;
  }

  if (error || !ticket) {
    return (
      <div>
        <Link to="/" className="text-sm text-blue-600 hover:underline dark:text-blue-400">
          ← Back to tickets
        </Link>
        <ErrorBanner message={error || 'Ticket not found'} />
      </div>
    );
  }

  return (
    <div className="space-y-6">
      <div className="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
        <div>
          <Link to="/" className="text-sm text-blue-600 hover:underline dark:text-blue-400">
            ← Back to tickets
          </Link>
          <h1 className="mt-2 text-2xl font-bold text-slate-900 dark:text-slate-100">{ticket.title}</h1>
        </div>
        {!editing && (
          <button
            type="button"
            onClick={() => setEditing(true)}
            className="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
          >
            Edit
          </button>
        )}
      </div>

      <ErrorBanner message={bannerError} onDismiss={() => setBannerError('')} />

      {editing ? (
        <TicketForm
          initialValues={{
            title: ticket.title,
            description: ticket.description,
            priority: ticket.priority,
            assignedTo: ticket.assignedTo ? String(ticket.assignedTo.id) : '',
          }}
          users={users}
          submitLabel="Save changes"
          onSubmit={handleUpdate}
          onCancel={() => setEditing(false)}
        />
      ) : (
        <TicketFields ticket={ticket} />
      )}

      <StatusControl ticket={ticket} onStatusChanged={handleStatusChanged} />

      <CommentSection ticket={ticket} onCommentAdded={handleCommentAdded} />
    </div>
  );
}

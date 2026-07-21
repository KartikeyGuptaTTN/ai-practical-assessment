import { useEffect, useState } from 'react';
import { fetchTransitions, getApiError, updateTicketStatus } from '../../services/api';
import type { Ticket, TransitionOption } from '../../types/ticket';
import { STATUS_LABELS } from '../../types/ticket';
import { ErrorBanner } from '../common/ErrorBanner';

interface StatusControlProps {
  ticket: Ticket;
  onStatusChanged: (ticket: Ticket) => void;
}

export function StatusControl({ ticket, onStatusChanged }: StatusControlProps) {
  const [transitions, setTransitions] = useState<TransitionOption[]>([]);
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [error, setError] = useState('');

  useEffect(() => {
    let cancelled = false;

    async function load() {
      setLoading(true);
      setError('');
      try {
        const data = await fetchTransitions(ticket.id);
        if (!cancelled) {
          setTransitions(data.allowedTransitions);
        }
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
  }, [ticket.id, ticket.status]);

  async function handleTransition(status: string) {
    setSubmitting(true);
    setError('');
    try {
      const updated = await updateTicketStatus(ticket.id, status);
      onStatusChanged(updated);
    } catch (err) {
      setError(getApiError(err).error);
    } finally {
      setSubmitting(false);
    }
  }

  return (
    <section className="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900">
      <h2 className="text-sm font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
        Status
      </h2>
      <p className="mt-2">
        <span className="text-lg font-medium text-slate-900 dark:text-slate-100">
          {STATUS_LABELS[ticket.status]}
        </span>
      </p>

      <ErrorBanner message={error} onDismiss={() => setError('')} />

      {loading ? (
        <p className="mt-4 text-sm text-slate-500 dark:text-slate-400">Loading transitions…</p>
      ) : transitions.length > 0 ? (
        <div className="mt-4 flex flex-wrap gap-2">
          {transitions.map((t) => (
            <button
              key={t.status}
              type="button"
              disabled={submitting}
              onClick={() => handleTransition(t.status)}
              className="rounded-md border border-slate-300 bg-white px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-50 disabled:opacity-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
            >
              {t.label}
            </button>
          ))}
        </div>
      ) : (
        <p className="mt-4 text-sm text-slate-500 dark:text-slate-400">No further transitions</p>
      )}
    </section>
  );
}

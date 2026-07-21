import type { FormEvent } from 'react';
import { useState } from 'react';
import { addComment, getApiError } from '../../services/api';
import { useActAsUser } from '../../contexts/ActAsUserContext';
import type { Comment, Ticket } from '../../types/ticket';
import { formatDateTime } from '../../utils/formatDateTime';

interface CommentSectionProps {
  ticket: Ticket;
  onCommentAdded: (comment: Comment) => void;
}

export function CommentSection({ ticket, onCommentAdded }: CommentSectionProps) {
  const { actAsUserId } = useActAsUser();
  const [message, setMessage] = useState('');
  const [error, setError] = useState('');
  const [submitting, setSubmitting] = useState(false);

  async function handleSubmit(e: FormEvent) {
    e.preventDefault();
    setError('');

    if (!message.trim()) {
      setError('Comment cannot be empty');
      return;
    }

    if (!actAsUserId) {
      setError('Select an Act as user before posting');
      return;
    }

    setSubmitting(true);
    try {
      const comment = await addComment(ticket.id, message.trim(), actAsUserId);
      onCommentAdded(comment);
      setMessage('');
    } catch (err) {
      setError(getApiError(err).error);
    } finally {
      setSubmitting(false);
    }
  }

  const comments = ticket.comments ?? [];

  return (
    <section className="rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900">
      <h2 className="text-sm font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
        Comments
      </h2>

      {comments.length === 0 ? (
        <p className="mt-4 text-sm text-slate-500 dark:text-slate-400">No comments yet</p>
      ) : (
        <ul className="mt-4 space-y-4">
          {comments.map((c) => (
            <li key={c.id} className="border-l-2 border-slate-200 pl-4 dark:border-slate-600">
              <p className="text-sm text-slate-800 dark:text-slate-200">{c.message}</p>
              <p className="mt-1 text-xs text-slate-500 dark:text-slate-400">
                {c.createdBy.name} · {formatDateTime(c.createdAt)}
              </p>
            </li>
          ))}
        </ul>
      )}

      <form onSubmit={handleSubmit} className="mt-6 space-y-3">
        <textarea
          rows={3}
          value={message}
          onChange={(e) => setMessage(e.target.value)}
          placeholder="Add a comment…"
          className="w-full rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-100"
        />
        {error && (
          <p className="text-sm text-red-600" role="alert">
            {error}
          </p>
        )}
        <button
          type="submit"
          disabled={submitting}
          className="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50"
        >
          {submitting ? 'Posting…' : 'Post comment'}
        </button>
      </form>
    </section>
  );
}

import type { Ticket } from '../../types/ticket';
import { PRIORITY_LABELS, STATUS_LABELS } from '../../types/ticket';
import { formatDateTime } from '../../utils/formatDateTime';

interface TicketFieldsProps {
  ticket: Ticket;
}

export function TicketFields({ ticket }: TicketFieldsProps) {
  return (
    <dl className="grid gap-4 rounded-lg border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-700 dark:bg-slate-900 sm:grid-cols-2">
      <div className="sm:col-span-2">
        <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
          Description
        </dt>
        <dd className="mt-1 whitespace-pre-wrap text-sm text-slate-800 dark:text-slate-200">
          {ticket.description}
        </dd>
      </div>
      <div>
        <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
          Priority
        </dt>
        <dd className="mt-1 text-sm text-slate-800 dark:text-slate-200">
          {PRIORITY_LABELS[ticket.priority]}
        </dd>
      </div>
      <div>
        <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
          Status
        </dt>
        <dd className="mt-1 text-sm text-slate-800 dark:text-slate-200">
          {STATUS_LABELS[ticket.status]}
        </dd>
      </div>
      <div>
        <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
          Assignee
        </dt>
        <dd className="mt-1 text-sm text-slate-800 dark:text-slate-200">
          {ticket.assignedTo?.name ?? 'Unassigned'}
        </dd>
      </div>
      <div>
        <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
          Created by
        </dt>
        <dd className="mt-1 text-sm text-slate-800 dark:text-slate-200">{ticket.createdBy.name}</dd>
      </div>
      <div>
        <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
          Created
        </dt>
        <dd className="mt-1 text-sm text-slate-800 dark:text-slate-200">
          {formatDateTime(ticket.createdAt)}
        </dd>
      </div>
      <div>
        <dt className="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
          Updated
        </dt>
        <dd className="mt-1 text-sm text-slate-800 dark:text-slate-200">
          {formatDateTime(ticket.updatedAt)}
        </dd>
      </div>
    </dl>
  );
}

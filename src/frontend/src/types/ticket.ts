export type Priority = 'low' | 'medium' | 'high';

export type TicketStatus =
  | 'open'
  | 'in_progress'
  | 'resolved'
  | 'closed'
  | 'cancelled';

export interface UserRef {
  id: number;
  name: string;
}

export interface TicketUser {
  id: number;
  name: string;
  email: string;
  role: string;
}

export interface Ticket {
  id: number;
  title: string;
  description: string;
  priority: Priority;
  status: TicketStatus;
  assignedTo: UserRef | null;
  createdBy: UserRef;
  createdAt: string;
  updatedAt: string;
  comments?: Comment[];
}

export interface Comment {
  id: number;
  message: string;
  createdBy: UserRef;
  createdAt: string;
}

export interface TransitionOption {
  status: TicketStatus;
  label: string;
}

export interface TransitionsResponse {
  currentStatus: TicketStatus;
  allowedTransitions: TransitionOption[];
}

export interface ApiError {
  error: string;
  code: string;
}

export interface CreateTicketPayload {
  title: string;
  description: string;
  priority: Priority;
  assignedTo?: number | null;
}

export interface UpdateTicketPayload {
  title?: string;
  description?: string;
  priority?: Priority;
  assignedTo?: number | null;
}

export const STATUS_LABELS: Record<TicketStatus, string> = {
  open: 'Open',
  in_progress: 'In Progress',
  resolved: 'Resolved',
  closed: 'Closed',
  cancelled: 'Cancelled',
};

export const PRIORITY_LABELS: Record<Priority, string> = {
  low: 'Low',
  medium: 'Medium',
  high: 'High',
};

export const STATUS_FILTER_OPTIONS: { value: '' | TicketStatus; label: string }[] = [
  { value: '', label: 'All statuses' },
  { value: 'open', label: 'Open' },
  { value: 'in_progress', label: 'In Progress' },
  { value: 'resolved', label: 'Resolved' },
  { value: 'closed', label: 'Closed' },
  { value: 'cancelled', label: 'Cancelled' },
];

export const PRIORITY_FILTER_OPTIONS: { value: '' | Priority; label: string }[] = [
  { value: '', label: 'All Priorities' },
  { value: 'low', label: 'Low' },
  { value: 'medium', label: 'Medium' },
  { value: 'high', label: 'High' },
];

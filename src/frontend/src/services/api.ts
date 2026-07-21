import axios, { AxiosError, isAxiosError } from 'axios';
import type {
  ApiError,
  Comment,
  CreateTicketPayload,
  Ticket,
  TicketUser,
  TransitionsResponse,
  UpdateTicketPayload,
} from '../types/ticket';

const baseURL = import.meta.env.VITE_API_BASE_URL || '/api';

const client = axios.create({
  baseURL,
  headers: { 'Content-Type': 'application/json' },
});

export function getApiError(error: unknown): ApiError {
  if (isAxiosError(error)) {
    const data = error.response?.data as ApiError | undefined;
    if (data?.error && data?.code) {
      return data;
    }
    return {
      error: error.message || 'Request failed',
      code: 'NETWORK_ERROR',
    };
  }

  return { error: 'An unexpected error occurred', code: 'INTERNAL_ERROR' };
}

export async function fetchUsers(): Promise<TicketUser[]> {
  const { data } = await client.get<{ data: TicketUser[] }>('/users');
  return data.data;
}

export async function fetchTickets(params?: {
  q?: string;
  status?: string;
  priority?: string;
  assignedTo?: string;
}): Promise<Ticket[]> {
  const { data } = await client.get<{ data: Ticket[] }>('/tickets', { params });
  return data.data;
}

export async function fetchTicket(id: number): Promise<Ticket> {
  const { data } = await client.get<Ticket>(`/tickets/${id}`);
  return data;
}

export async function createTicket(
  payload: CreateTicketPayload,
  actAsUserId: number,
): Promise<Ticket> {
  const { data } = await client.post<Ticket>('/tickets', payload, {
    headers: { 'X-Act-As-User': String(actAsUserId) },
  });
  return data;
}

export async function updateTicket(
  id: number,
  payload: UpdateTicketPayload,
): Promise<Ticket> {
  const { data } = await client.patch<Ticket>(`/tickets/${id}`, payload);
  return data;
}

export async function fetchTransitions(id: number): Promise<TransitionsResponse> {
  const { data } = await client.get<TransitionsResponse>(`/tickets/${id}/transitions`);
  return data;
}

export async function updateTicketStatus(
  id: number,
  status: string,
): Promise<Ticket> {
  const { data } = await client.patch<Ticket>(`/tickets/${id}/status`, { status });
  return data;
}

export async function addComment(
  ticketId: number,
  message: string,
  actAsUserId: number,
): Promise<Comment> {
  const { data } = await client.post<Comment>(
    `/tickets/${ticketId}/comments`,
    { message },
    { headers: { 'X-Act-As-User': String(actAsUserId) } },
  );
  return data;
}

export { AxiosError };

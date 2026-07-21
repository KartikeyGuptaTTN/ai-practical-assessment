import { useNavigate } from 'react-router-dom';
import { TicketForm, type TicketFormValues } from '../components/tickets/TicketForm';
import { useActAsUser } from '../contexts/ActAsUserContext';
import { createTicket, getApiError } from '../services/api';

export function CreateTicketPage() {
  const navigate = useNavigate();
  const { users, actAsUserId } = useActAsUser();

  async function handleSubmit(values: TicketFormValues) {
    if (!actAsUserId) {
      throw new Error('Select an Act as user before creating a ticket');
    }

    try {
      await createTicket(
        {
          title: values.title.trim(),
          description: values.description.trim(),
          priority: values.priority,
          assignedTo: values.assignedTo ? Number(values.assignedTo) : null,
        },
        actAsUserId,
      );
      navigate('/');
    } catch (err) {
      throw new Error(getApiError(err).error);
    }
  }

  return (
    <div>
      <h1 className="mb-6 text-2xl font-bold text-slate-900 dark:text-slate-100">New ticket</h1>
      <TicketForm
        users={users}
        submitLabel="Create ticket"
        onSubmit={handleSubmit}
        onCancel={() => navigate('/')}
      />
    </div>
  );
}

import {
  createContext,
  useCallback,
  useContext,
  useEffect,
  useMemo,
  useState,
  type ReactNode,
} from 'react';
import { fetchUsers } from '../services/api';
import type { TicketUser } from '../types/ticket';

const STORAGE_KEY = 'ticket_act_as_user_id';

interface ActAsUserContextValue {
  users: TicketUser[];
  actAsUserId: number | null;
  actAsUser: TicketUser | null;
  setActAsUserId: (id: number) => void;
  loading: boolean;
  error: string | null;
}

const ActAsUserContext = createContext<ActAsUserContextValue | null>(null);

export function ActAsUserProvider({ children }: { children: ReactNode }) {
  const [users, setUsers] = useState<TicketUser[]>([]);
  const [actAsUserId, setActAsUserIdState] = useState<number | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  useEffect(() => {
    let cancelled = false;

    async function load() {
      try {
        const list = await fetchUsers();
        if (cancelled) return;

        setUsers(list);

        const stored = sessionStorage.getItem(STORAGE_KEY);
        const storedId = stored ? Number(stored) : null;
        const validStored = list.some((u) => u.id === storedId);

        if (validStored && storedId) {
          setActAsUserIdState(storedId);
        } else if (list.length > 0) {
          setActAsUserIdState(list[0].id);
          sessionStorage.setItem(STORAGE_KEY, String(list[0].id));
        }
      } catch {
        if (!cancelled) {
          setError('Failed to load users. Check that the API is running.');
        }
      } finally {
        if (!cancelled) setLoading(false);
      }
    }

    load();
    return () => {
      cancelled = true;
    };
  }, []);

  const setActAsUserId = useCallback((id: number) => {
    setActAsUserIdState(id);
    sessionStorage.setItem(STORAGE_KEY, String(id));
  }, []);

  const actAsUser = useMemo(
    () => users.find((u) => u.id === actAsUserId) ?? null,
    [users, actAsUserId],
  );

  const value = useMemo(
    () => ({ users, actAsUserId, actAsUser, setActAsUserId, loading, error }),
    [users, actAsUserId, actAsUser, setActAsUserId, loading, error],
  );

  return (
    <ActAsUserContext.Provider value={value}>{children}</ActAsUserContext.Provider>
  );
}

export function useActAsUser(): ActAsUserContextValue {
  const ctx = useContext(ActAsUserContext);
  if (!ctx) {
    throw new Error('useActAsUser must be used within ActAsUserProvider');
  }
  return ctx;
}

import { Link, Outlet } from 'react-router-dom';
import { ActAsUserSelect } from '../components/layout/ActAsUserSelect';
import { ThemeToggle } from '../components/layout/ThemeToggle';

export function AppLayout() {
  return (
    <div className="min-h-screen">
      <header className="border-b border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <div className="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
          <div className="flex items-center gap-6">
            <Link to="/" className="text-lg font-bold text-slate-900 dark:text-slate-100">
              Support Tickets
            </Link>
            <nav className="hidden gap-4 sm:flex">
              <Link
                to="/"
                className="text-sm font-medium text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-slate-100"
              >
                Tickets
              </Link>
              <Link
                to="/tickets/new"
                className="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
              >
                New ticket
              </Link>
            </nav>
          </div>
          <div className="flex items-center gap-3">
            <ThemeToggle />
            <ActAsUserSelect />
          </div>
        </div>
      </header>

      <main className="mx-auto max-w-6xl px-4 py-8 sm:px-6">
        <Outlet />
      </main>
    </div>
  );
}

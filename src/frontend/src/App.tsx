import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { ActAsUserProvider } from './contexts/ActAsUserContext';
import { ThemeProvider } from './contexts/ThemeContext';
import { AppLayout } from './layouts/AppLayout';
import { CreateTicketPage } from './pages/CreateTicketPage';
import { TicketDetailPage } from './pages/TicketDetailPage';
import { TicketListPage } from './pages/TicketListPage';

export default function App() {
  return (
    <ThemeProvider>
      <ActAsUserProvider>
        <BrowserRouter>
        <Routes>
          <Route element={<AppLayout />}>
            <Route index element={<TicketListPage />} />
            <Route path="tickets/new" element={<CreateTicketPage />} />
            <Route path="tickets/:id" element={<TicketDetailPage />} />
            <Route path="*" element={<Navigate to="/" replace />} />
          </Route>
        </Routes>
        </BrowserRouter>
      </ActAsUserProvider>
    </ThemeProvider>
  );
}

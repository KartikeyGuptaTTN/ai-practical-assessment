-- Support Ticket Management System — Seed Data
-- Run after schema: ddev mysql < database/seed-data/seed-data.sql

SET NAMES utf8mb4;

-- Seeded users (no user-management UI in Core)
INSERT INTO ticket_user (id, name, email, role) VALUES
  (1, 'Alex Agent', 'alex@example.com', 'agent'),
  (2, 'Sam Agent', 'sam@example.com', 'agent'),
  (3, 'Admin User', 'admin@example.com', 'admin');

-- Sample tickets for list/search/filter demos
INSERT INTO ticket (id, title, description, priority, status, assigned_to, created_by, created_at, updated_at) VALUES
  (1, 'Cannot access VPN', 'Remote staff unable to connect since 9am. Error: timeout.', 'high', 'open', 2, 1, '2026-07-18 09:00:00', '2026-07-18 09:00:00'),
  (2, 'Printer offline floor 3', 'HP LaserJet shows offline in print queue.', 'medium', 'in_progress', 2, 3, '2026-07-17 14:30:00', '2026-07-19 11:00:00'),
  (3, 'Email sync delay', 'Outlook mobile not syncing for 2 users.', 'low', 'resolved', 1, 1, '2026-07-15 08:00:00', '2026-07-16 16:00:00'),
  (4, 'Cancelled test ticket', 'Duplicate of ticket #1 — closed as duplicate.', 'low', 'cancelled', NULL, 3, '2026-07-14 10:00:00', '2026-07-14 10:30:00');

-- Sample comments
INSERT INTO ticket_comment (ticket_id, message, created_by, created_at) VALUES
  (1, 'Checking firewall rules on VPN gateway.', 2, '2026-07-18 10:15:00'),
  (2, 'Restarted print spooler; monitoring.', 2, '2026-07-19 11:05:00'),
  (3, 'Exchange activesync issue — patch applied.', 1, '2026-07-16 15:00:00');

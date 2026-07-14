import { NavLink } from 'react-router-dom';
import { ReactNode } from 'react';
import { useAuth } from '../context/AuthContext';

export default function Layout({ children }: { children: ReactNode }) {
  const { user, logout, hasRole } = useAuth();

  return (
    <div className="layout">
      <aside className="sidebar">
        <h1>TA Productivity</h1>
        <nav>
          <NavLink to="/" end>
            Dashboard
          </NavLink>
          {hasRole('ta', 'hr_manager', 'hiring_manager', 'director') && (
            <NavLink to="/vacancies">Vacancy</NavLink>
          )}
          {hasRole('ta', 'hr_manager') && <NavLink to="/pipeline">Candidate Pipeline</NavLink>}
          {hasRole('ta', 'hiring_manager', 'interviewer', 'hr_manager') && (
            <NavLink to="/interviews">Interview</NavLink>
          )}
          <NavLink to="/monitoring">Monitoring Center</NavLink>
        </nav>
        <div style={{ marginTop: 40, fontSize: 12, color: '#9ca3af' }}>
          <div>{user?.name}</div>
          <div>{user?.role.name}</div>
          <button className="btn btn-secondary" style={{ marginTop: 8, width: '100%' }} onClick={logout}>
            Keluar
          </button>
        </div>
      </aside>
      <main className="content">{children}</main>
    </div>
  );
}

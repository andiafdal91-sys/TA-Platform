import { useEffect, useState } from 'react';
import { Link } from 'react-router-dom';
import { api } from '../api/client';
import { useAuth } from '../context/AuthContext';

interface Vacancy {
  id: string;
  position: string;
  status: string;
  priority: string;
  target_join_date: string;
  department: { name: string };
}

export default function VacancyList() {
  const { hasRole } = useAuth();
  const [vacancies, setVacancies] = useState<Vacancy[]>([]);
  const [loading, setLoading] = useState(true);

  function load() {
    api.get('/vacancies').then((res) => {
      setVacancies(res.data.data);
      setLoading(false);
    });
  }

  useEffect(load, []);

  async function submit(id: string) {
    await api.post(`/vacancies/${id}/submit`);
    load();
  }

  async function decide(id: string, decision: 'approved' | 'rejected') {
    await api.post(`/vacancies/${id}/decide`, { decision });
    load();
  }

  return (
    <div>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
        <h2>Vacancy Management</h2>
        {hasRole('ta') && (
          <Link to="/vacancies/new" className="btn">
            + Buat vacancy
          </Link>
        )}
      </div>

      <div className="card">
        {loading ? (
          <p>Memuat...</p>
        ) : (
          <table>
            <thead>
              <tr>
                <th>Posisi</th>
                <th>Departemen</th>
                <th>Prioritas</th>
                <th>Target join</th>
                <th>Status</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              {vacancies.map((v) => (
                <tr key={v.id}>
                  <td>{v.position}</td>
                  <td>{v.department?.name}</td>
                  <td>{v.priority}</td>
                  <td>{v.target_join_date}</td>
                  <td>
                    <span className="badge">{v.status.replace(/_/g, ' ')}</span>
                  </td>
                  <td>
                    {hasRole('ta') && v.status === 'draft' && (
                      <button className="btn" onClick={() => submit(v.id)}>
                        Submit
                      </button>
                    )}
                    {hasRole('hr_manager', 'director') && v.status.startsWith('pending_') && (
                      <>
                        <button className="btn" onClick={() => decide(v.id, 'approved')}>
                          Setujui
                        </button>{' '}
                        <button className="btn btn-secondary" onClick={() => decide(v.id, 'rejected')}>
                          Tolak
                        </button>
                      </>
                    )}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>
    </div>
  );
}

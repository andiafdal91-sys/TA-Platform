import { useEffect, useState } from 'react';
import { api } from '../api/client';

interface DashboardData {
  vacancy_open: number;
  vacancy_closed: number;
  time_to_fill_avg_days: number;
  candidate_pipeline: Record<string, number>;
  offer_offering: number;
  candidate_join: number;
  candidate_rejected: number;
  aging_vacancy: { id: string; position: string; aging_days: number }[];
  hiring_progress_per_department: { department_id: string; total: number; department: { name: string } }[];
}

export default function Dashboard() {
  const [data, setData] = useState<DashboardData | null>(null);

  useEffect(() => {
    api.get('/dashboard/recruitment').then((res) => setData(res.data));
  }, []);

  if (!data) return <p>Memuat dashboard...</p>;

  return (
    <div>
      <h2>Recruitment Dashboard</h2>
      <div className="grid grid-4">
        <Metric label="Vacancy open" value={data.vacancy_open} />
        <Metric label="Vacancy closed" value={data.vacancy_closed} />
        <Metric label="Avg. time to fill (hari)" value={data.time_to_fill_avg_days} />
        <Metric label="Candidate joined" value={data.candidate_join} />
      </div>

      <div className="grid grid-2" style={{ marginTop: 20 }}>
        <div className="card">
          <h3>Candidate pipeline</h3>
          <table>
            <tbody>
              {Object.entries(data.candidate_pipeline).map(([stage, count]) => (
                <tr key={stage}>
                  <td style={{ textTransform: 'capitalize' }}>{stage.replace('_', ' ')}</td>
                  <td>{count}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        <div className="card">
          <h3>Aging vacancy (&gt; 30 hari)</h3>
          {data.aging_vacancy.length === 0 ? (
            <p style={{ color: '#6b7280', fontSize: 13 }}>Tidak ada vacancy yang melewati SLA.</p>
          ) : (
            <table>
              <tbody>
                {data.aging_vacancy.map((v) => (
                  <tr key={v.id}>
                    <td>{v.position}</td>
                    <td>{v.aging_days} hari</td>
                  </tr>
                ))}
              </tbody>
            </table>
          )}
        </div>
      </div>
    </div>
  );
}

function Metric({ label, value }: { label: string; value: number }) {
  return (
    <div className="card">
      <div className="metric-label">{label}</div>
      <div className="metric-value">{value}</div>
    </div>
  );
}

import { useEffect, useState } from 'react';
import { api } from '../api/client';

interface MonitoringData {
  vacancies_over_sla: { id: string; position: string; aging_days: number }[];
  interviews_today: { id: string; candidate: { name: string }; scheduled_at: string }[];
  offering_no_response: { id: string; name: string; vacancy: { position: string } }[];
  candidates_not_scheduled: { id: string; name: string; vacancy: { position: string } }[];
}

export default function MonitoringCenter() {
  const [data, setData] = useState<MonitoringData | null>(null);

  useEffect(() => {
    api.get('/monitoring').then((res) => setData(res.data));
  }, []);

  if (!data) return <p>Memuat monitoring center...</p>;

  return (
    <div>
      <h2>Monitoring Center</h2>
      <p style={{ color: '#6b7280', fontSize: 13, marginTop: -8 }}>
        Semua hal yang perlu ditindaklanjuti hari ini, dalam satu halaman.
      </p>

      <div className="grid grid-2">
        <Section title={`Vacancy lewat SLA (${data.vacancies_over_sla.length})`}>
          {data.vacancies_over_sla.map((v) => (
            <Row key={v.id} main={v.position} sub={`${v.aging_days} hari`} />
          ))}
        </Section>

        <Section title={`Interview hari ini (${data.interviews_today.length})`}>
          {data.interviews_today.map((iv) => (
            <Row key={iv.id} main={iv.candidate.name} sub={new Date(iv.scheduled_at).toLocaleTimeString('id-ID')} />
          ))}
        </Section>

        <Section title={`Offering belum respons (${data.offering_no_response.length})`}>
          {data.offering_no_response.map((c) => (
            <Row key={c.id} main={c.name} sub={c.vacancy.position} />
          ))}
        </Section>

        <Section title={`Kandidat belum dijadwalkan interview (${data.candidates_not_scheduled.length})`}>
          {data.candidates_not_scheduled.map((c) => (
            <Row key={c.id} main={c.name} sub={c.vacancy.position} />
          ))}
        </Section>
      </div>
    </div>
  );
}

function Section({ title, children }: { title: string; children: React.ReactNode }) {
  return (
    <div className="card" style={{ marginBottom: 16 }}>
      <h3>{title}</h3>
      {Array.isArray(children) && children.length === 0 ? (
        <p style={{ color: '#6b7280', fontSize: 13 }}>Tidak ada item.</p>
      ) : (
        children
      )}
    </div>
  );
}

function Row({ main, sub }: { main: string; sub: string }) {
  return (
    <div style={{ display: 'flex', justifyContent: 'space-between', padding: '6px 0', borderBottom: '1px solid #eceef1', fontSize: 14 }}>
      <span>{main}</span>
      <span style={{ color: '#6b7280' }}>{sub}</span>
    </div>
  );
}

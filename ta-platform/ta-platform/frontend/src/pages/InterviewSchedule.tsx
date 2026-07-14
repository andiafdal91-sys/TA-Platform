import { useEffect, useState } from 'react';
import { api } from '../api/client';

interface Interview {
  id: string;
  type: string;
  scheduled_at: string;
  status: string;
  candidate: { name: string };
  interviewer: { name: string };
}

export default function InterviewSchedule() {
  const [interviews, setInterviews] = useState<Interview[]>([]);
  const [activeEval, setActiveEval] = useState<string | null>(null);
  const [score, setScore] = useState(7);
  const [recommendation, setRecommendation] = useState('hire');
  const [notes, setNotes] = useState('');

  function load() {
    api.get('/interviews').then((res) => setInterviews(res.data.data));
  }

  useEffect(load, []);

  async function submitEvaluation(interviewId: string) {
    await api.post(`/interviews/${interviewId}/evaluation`, { score, recommendation, notes });
    setActiveEval(null);
    setNotes('');
    load();
  }

  return (
    <div>
      <h2>Interview Management</h2>
      <div className="card">
        <table>
          <thead>
            <tr>
              <th>Kandidat</th>
              <th>Tipe</th>
              <th>Jadwal</th>
              <th>Interviewer</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            {interviews.map((iv) => (
              <tr key={iv.id}>
                <td>{iv.candidate?.name}</td>
                <td style={{ textTransform: 'capitalize' }}>{iv.type.replace('_', ' ')}</td>
                <td>{new Date(iv.scheduled_at).toLocaleString('id-ID')}</td>
                <td>{iv.interviewer?.name}</td>
                <td>
                  <span className="badge">{iv.status}</span>
                </td>
                <td>
                  {iv.status === 'scheduled' && (
                    <button className="btn" onClick={() => setActiveEval(iv.id)}>
                      Isi penilaian
                    </button>
                  )}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>

      {activeEval && (
        <div className="card" style={{ maxWidth: 420, marginTop: 16 }}>
          <h3>Form penilaian interview</h3>
          <label>Skor (1-10)</label>
          <input type="number" min={1} max={10} value={score} onChange={(e) => setScore(Number(e.target.value))} />

          <label>Rekomendasi</label>
          <select value={recommendation} onChange={(e) => setRecommendation(e.target.value)}>
            <option value="strong_hire">Strong hire</option>
            <option value="hire">Hire</option>
            <option value="no_hire">No hire</option>
            <option value="strong_no_hire">Strong no hire</option>
          </select>

          <label>Catatan</label>
          <textarea rows={3} value={notes} onChange={(e) => setNotes(e.target.value)} />

          <div style={{ marginTop: 16, display: 'flex', gap: 8 }}>
            <button className="btn" onClick={() => submitEvaluation(activeEval)}>
              Simpan
            </button>
            <button className="btn btn-secondary" onClick={() => setActiveEval(null)}>
              Batal
            </button>
          </div>
        </div>
      )}
    </div>
  );
}

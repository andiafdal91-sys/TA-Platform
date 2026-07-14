import { FormEvent, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { api } from '../api/client';

export default function VacancyForm() {
  const navigate = useNavigate();
  const [form, setForm] = useState({
    position: '',
    department_id: '',
    hiring_manager_id: '',
    target_join_date: '',
    priority: 'medium',
    employment_type: 'permanent',
    reason_hiring: '',
    budget: '',
  });
  const [error, setError] = useState('');

  function update<K extends keyof typeof form>(key: K, value: string) {
    setForm((f) => ({ ...f, [key]: value }));
  }

  async function handleSubmit(e: FormEvent) {
    e.preventDefault();
    setError('');
    try {
      await api.post('/vacancies', { ...form, budget: form.budget || null });
      navigate('/vacancies');
    } catch {
      setError('Gagal membuat vacancy. Periksa kembali data yang diisi.');
    }
  }

  return (
    <div>
      <h2>Buat Permintaan Rekrutmen</h2>
      <form onSubmit={handleSubmit} className="card" style={{ maxWidth: 480 }}>
        <label>Posisi</label>
        <input value={form.position} onChange={(e) => update('position', e.target.value)} required />

        <label>Department ID</label>
        <input
          value={form.department_id}
          onChange={(e) => update('department_id', e.target.value)}
          placeholder="UUID departemen"
          required
        />

        <label>Hiring Manager ID</label>
        <input
          value={form.hiring_manager_id}
          onChange={(e) => update('hiring_manager_id', e.target.value)}
          placeholder="UUID hiring manager"
          required
        />

        <label>Target join date</label>
        <input type="date" value={form.target_join_date} onChange={(e) => update('target_join_date', e.target.value)} required />

        <label>Priority</label>
        <select value={form.priority} onChange={(e) => update('priority', e.target.value)}>
          <option value="low">Low</option>
          <option value="medium">Medium</option>
          <option value="high">High</option>
          <option value="urgent">Urgent</option>
        </select>

        <label>Employment type</label>
        <select value={form.employment_type} onChange={(e) => update('employment_type', e.target.value)}>
          <option value="permanent">Permanent</option>
          <option value="contract">Contract</option>
          <option value="internship">Internship</option>
        </select>

        <label>Reason hiring</label>
        <textarea value={form.reason_hiring} onChange={(e) => update('reason_hiring', e.target.value)} rows={3} />

        <label>Budget (opsional)</label>
        <input type="number" value={form.budget} onChange={(e) => update('budget', e.target.value)} />

        {error && <p style={{ color: '#dc2626', fontSize: 13 }}>{error}</p>}

        <button className="btn" style={{ marginTop: 20 }}>
          Simpan sebagai draft
        </button>
      </form>
      <p style={{ fontSize: 12, color: '#6b7280', marginTop: 8 }}>
        Catatan: pemilihan department/hiring manager lewat dropdown pencarian akan menggantikan input UUID manual ini
        pada iterasi berikutnya.
      </p>
    </div>
  );
}

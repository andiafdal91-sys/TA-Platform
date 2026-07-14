import { Navigate, Route, Routes } from 'react-router-dom';
import { useAuth } from './context/AuthContext';
import Layout from './components/Layout';
import Login from './pages/Login';
import Dashboard from './pages/Dashboard';
import VacancyList from './pages/VacancyList';
import VacancyForm from './pages/VacancyForm';
import CandidatePipeline from './pages/CandidatePipeline';
import InterviewSchedule from './pages/InterviewSchedule';
import MonitoringCenter from './pages/MonitoringCenter';

function PrivateRoute({ children }: { children: JSX.Element }) {
  const { user, loading } = useAuth();
  if (loading) return <div style={{ padding: 40 }}>Memuat...</div>;
  if (!user) return <Navigate to="/login" replace />;
  return children;
}

export default function App() {
  return (
    <Routes>
      <Route path="/login" element={<Login />} />
      <Route
        path="/*"
        element={
          <PrivateRoute>
            <Layout>
              <Routes>
                <Route path="/" element={<Dashboard />} />
                <Route path="/vacancies" element={<VacancyList />} />
                <Route path="/vacancies/new" element={<VacancyForm />} />
                <Route path="/pipeline" element={<CandidatePipeline />} />
                <Route path="/interviews" element={<InterviewSchedule />} />
                <Route path="/monitoring" element={<MonitoringCenter />} />
              </Routes>
            </Layout>
          </PrivateRoute>
        }
      />
    </Routes>
  );
}

import { useState, useEffect } from 'react';
import { BrowserRouter as Router, Routes, Route, Navigate } from 'react-router-dom';

import { AppProvider, useApp } from './context/AppContext';
import { useAdminAuth } from './context/AdminAuthContext';

import Sidebar from './components/Sidebar';
import Topbar from './components/Topbar';
import ProtectedRoute from './components/ProtectedRoute';

import OrdersPage from './pages/OrdersPage';
import DashboardPage from './pages/DashboardPage';
import ProductsPage from './pages/ProductsPage';
import CustomersPage from './pages/CustomersPage';
import FilesPage from './pages/FilesPage';
import ReportsPage from './pages/ReportsPage';
import SettingsPage from './pages/SettingsPage';
import NewOrderPage from './pages/NewOrderPage';
import LoginPage from './pages/LoginPage';
import StaffPage from './pages/StaffPage';
import ZonesPage from './pages/ZonesPage';
import MonitoringPage from './pages/MonitoringPage';

import { Plus } from 'lucide-react';

/* ================= LAYOUT ================= */

const Layout = ({ children }) => {
  const { setSidebarOpen } = useApp();
  const { logout, admin } = useAdminAuth();

  const [isMobile, setIsMobile] = useState(window.innerWidth < 768);

  useEffect(() => {
    const handleResize = () => {
      setIsMobile(window.innerWidth < 768);
    };

    window.addEventListener('resize', handleResize);
    return () => window.removeEventListener('resize', handleResize);
  }, []);

  return (
    <div className="min-h-screen bg-gray-50">

      {/* DESKTOP SIDEBAR */}
      <div className="hidden md:block">
        <Sidebar />
      </div>

      {/* MOBILE SIDEBAR */}
      <div className="md:hidden">
        <Sidebar isMobile onClose={() => setSidebarOpen(false)} />
      </div>

      {/* MAIN */}
      <div className="md:ml-64 flex flex-col min-h-screen">

        <Topbar showMenuButton={isMobile} />

        {/* USER STRIP */}
        <div className="px-6 pt-4 flex items-center justify-between">
          <div className="text-sm text-gray-500">
            {admin ? `Logged in as ${admin.name}` : ''}
          </div>

          <button
            onClick={logout}
            className="text-sm text-red-500 hover:underline"
          >
            Logout
          </button>
        </div>

        {/* PAGE CONTENT */}
        <main className="flex-1 p-6">
          {children}
        </main>

      </div>

      {/* FLOAT BUTTON (MOBILE) */}
      <button className="md:hidden fixed bottom-6 right-6 w-14 h-14 bg-[#9BCBBF] rounded-full flex items-center justify-center shadow-lg z-30">
        <Plus className="text-white" size={24} />
      </button>

    </div>
  );
};

/* ================= PROTECTED ROUTES ================= */

const ProtectedLayout = () => {
  return (
    <AppProvider>
      <Layout>

        <Routes>

          {/* DEFAULT */}
          <Route path="/" element={<Navigate to="/orders" replace />} />

          {/* CORE */}
          <Route path="/dashboard" element={<DashboardPage />} />
          <Route path="/orders" element={<OrdersPage />} />
          <Route path="/new-order" element={<NewOrderPage />} />

          {/* MANAGEMENT */}
          <Route path="/products" element={<ProductsPage />} />
          <Route path="/customers" element={<CustomersPage />} />
          <Route path="/files" element={<FilesPage />} />

          {/* NEW MODULES */}
          <Route path="/zones" element={<ZonesPage />} />
          <Route path="/staff" element={<StaffPage />} />
          <Route path="/monitoring" element={<MonitoringPage />} />

          {/* ANALYTICS */}
          <Route path="/reports" element={<ReportsPage />} />

          {/* SETTINGS */}
          <Route path="/settings" element={<SettingsPage />} />

        </Routes>

      </Layout>
    </AppProvider>
  );
};

/* ================= APP ================= */

const App = () => {
  return (
    <Router>

      <Routes>

        {/* LOGIN */}
        <Route path="/login" element={<LoginPage />} />

        {/* PROTECTED */}
        <Route
          path="/*"
          element={
            <ProtectedRoute>
              <ProtectedLayout />
            </ProtectedRoute>
          }
        />

      </Routes>

    </Router>
  );
};

export default App;

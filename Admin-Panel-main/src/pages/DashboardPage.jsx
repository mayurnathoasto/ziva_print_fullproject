import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { fetchAdminDashboard } from '../services/adminApi';

const DashboardPage = () => {
  const navigate = useNavigate();
  const [filter, setFilter] = useState('week');
  const [stats, setStats] = useState({});
  const [recentOrders, setRecentOrders] = useState([]);
  const [activities, setActivities] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    const loadDashboardData = async () => {
      try {
        setLoading(true);
        setError('');
        const data = await fetchAdminDashboard(filter);
        setStats(data.stats || {});
        setRecentOrders(data.recent_orders || []);
        setActivities(data.activities || []);
      } catch (err) {
        setError(err?.response?.data?.message || 'Unable to load dashboard.');
      } finally {
        setLoading(false);
      }
    };

    loadDashboardData();
  }, [filter]);

  const statusColor = (status) => {
    switch (status) {
      case 'processing':
        return 'bg-yellow-100 text-yellow-700';
      case 'printed':
        return 'bg-blue-100 text-blue-700';
      case 'shipped':
      case 'dispatched':
        return 'bg-green-100 text-green-700';
      default:
        return 'bg-gray-100 text-gray-700';
    }
  };

  if (loading) {
    return <div className="p-6">Loading dashboard...</div>;
  }

  return (
    <div className="p-6 bg-gray-50 min-h-screen">
      <div className="flex justify-between items-center mb-6">
        <div>
          <h1 className="text-xl font-semibold">Dashboard</h1>
          <p className="text-gray-500 text-sm">Business overview and performance tracking</p>
        </div>

        <div className="flex gap-2">
          {['today', 'week', 'month'].map((period) => (
            <button
              key={period}
              onClick={() => setFilter(period)}
              className={`px-3 py-1 text-sm rounded-lg border capitalize ${
                filter === period
                  ? 'bg-[#9BCBBF] text-white'
                  : 'bg-white text-gray-600'
              }`}
            >
              {period}
            </button>
          ))}
        </div>
      </div>

      {error ? (
        <div className="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {error}
        </div>
      ) : null}

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <Card title="Total Orders" value={stats.total_orders || 0} />
        <Card title="Revenue" value={`Rs ${Number(stats.revenue || 0).toLocaleString('en-IN')}`} />
        <Card title="Avg Order Value" value={`Rs ${Number(stats.avg_order_value || 0).toLocaleString('en-IN')}`} />
        <Card title="Processing Orders" value={stats.processing || 0} highlight="text-yellow-600" />
      </div>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <Card title="Products" value={stats.products || 0} />
        <Card title="Customers" value={stats.customers || 0} />
        <Card title="Vendors" value={stats.vendors || 0} />
      </div>

      <div className="bg-white p-5 rounded-xl border mb-6">
        <h2 className="text-lg font-semibold mb-4">Order Status Mix</h2>
        <div className="space-y-4">
          {[
            ['Processing', stats.processing || 0],
            ['Printed', stats.printed || 0],
            ['Shipped', stats.shipped || 0],
          ].map(([label, value]) => {
            const total = Math.max(stats.total_orders || 0, 1);
            const percentage = Math.round((value / total) * 100);
            return (
              <div key={label}>
                <div className="flex justify-between text-sm mb-1">
                  <span>{label}</span>
                  <span>{value}</span>
                </div>
                <div className="h-3 bg-gray-100 rounded-full">
                  <div
                    className="h-full bg-[#9BCBBF] rounded-full"
                    style={{ width: `${percentage}%` }}
                  />
                </div>
              </div>
            );
          })}
        </div>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div className="bg-white p-5 rounded-xl border">
          <div className="flex justify-between mb-4">
            <h2 className="text-lg font-semibold">Recent Orders</h2>
            <button onClick={() => navigate('/orders')} className="text-sm text-[#0F766E]">
              View all
            </button>
          </div>

          <div className="space-y-4">
            {recentOrders.length === 0 ? (
              <p className="text-sm text-gray-500">No orders found.</p>
            ) : recentOrders.map((order) => (
              <div
                key={order.id}
                onClick={() => navigate('/orders')}
                className="flex justify-between cursor-pointer hover:bg-gray-50 p-2 rounded"
              >
                <div>
                  <p className="font-medium text-sm">{order.order_number}</p>
                  <p className="text-gray-500 text-xs">{order.customer_name}</p>
                </div>

                <div className="text-right">
                  <p className="text-sm font-medium">Rs {Number(order.grand_total || 0).toFixed(2)}</p>
                  <span className={`text-xs px-2 py-1 rounded-full ${statusColor(order.status)}`}>
                    {order.status}
                  </span>
                </div>
              </div>
            ))}
          </div>
        </div>

        <div className="bg-white p-5 rounded-xl border">
          <h2 className="text-lg font-semibold mb-4">Activity</h2>
          <div className="space-y-4">
            {activities.length === 0 ? (
              <p className="text-sm text-gray-500">No activity found.</p>
            ) : activities.map((item, index) => (
              <div key={`${item.text}-${index}`} className="flex justify-between gap-4 text-sm">
                <span>{item.text}</span>
                <span className="text-gray-400">{item.time || '-'}</span>
              </div>
            ))}
          </div>
        </div>
      </div>
    </div>
  );
};

const Card = ({ title, value, highlight }) => (
  <div className="bg-white p-5 rounded-xl border">
    <p className="text-gray-500 text-sm">{title}</p>
    <h2 className={`text-2xl font-semibold mt-1 ${highlight || ''}`}>{value}</h2>
  </div>
);

export default DashboardPage;

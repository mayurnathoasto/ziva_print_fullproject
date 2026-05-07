import { useEffect, useMemo, useState } from 'react';
import OrdersTable from '../components/OrdersTable';
import { fetchAdminOrders } from '../services/adminApi';

const tabs = ['all', 'pending', 'processing', 'printed', 'shipped', 'dispatched'];

const OrdersPage = () => {
  const [orders, setOrders] = useState([]);
  const [activeTab, setActiveTab] = useState('all');
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [search, setSearch] = useState('');
  const [currentPage, setCurrentPage] = useState(1);
  const [rowsPerPage, setRowsPerPage] = useState(10);

  useEffect(() => {
    const loadOrders = async () => {
      try {
        setLoading(true);
        setError('');
        const data = await fetchAdminOrders({ per_page: 100 });
        setOrders(data?.data || []);
      } catch (err) {
        setError(err?.response?.data?.message || 'Unable to load orders.');
      } finally {
        setLoading(false);
      }
    };

    loadOrders();
  }, []);

  const filteredOrders = useMemo(() => {
    let data = [...orders];

    if (activeTab !== 'all') {
      data = data.filter((order) => order.status === activeTab);
    }

    if (search.trim()) {
      const query = search.toLowerCase();
      data = data.filter((order) => (
        (order.customer_name || '').toLowerCase().includes(query) ||
        (order.order_number || '').toLowerCase().includes(query) ||
        (order.customer_email || '').toLowerCase().includes(query)
      ));
    }

    return data;
  }, [orders, activeTab, search]);

  const totalPages = Math.max(Math.ceil(filteredOrders.length / rowsPerPage), 1);
  const paginatedOrders = filteredOrders.slice(
    (currentPage - 1) * rowsPerPage,
    currentPage * rowsPerPage
  );

  const statusCount = (status) => {
    if (status === 'all') return orders.length;
    return orders.filter((order) => order.status === status).length;
  };

  const handleExport = () => {
    const headers = ['Order', 'Customer', 'Status', 'Date', 'Amount'];
    const rows = filteredOrders.map((order) => [
      order.order_number,
      order.customer_name,
      order.status,
      order.created_at,
      order.grand_total,
    ]);

    const csv = [headers, ...rows].map((row) => row.join(',')).join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = 'orders.csv';
    link.click();
    URL.revokeObjectURL(link.href);
  };

  if (loading) {
    return <div className="p-6">Loading orders...</div>;
  }

  return (
    <div className="p-6 bg-gray-50 min-h-screen">
      <div className="flex flex-col md:flex-row md:justify-between mb-6 gap-4">
        <div>
          <h1 className="text-xl font-semibold">Recent Orders</h1>
          <p className="text-gray-500 text-sm">Manage and monitor customer orders</p>
        </div>

        <div className="flex gap-3">
          <input
            type="text"
            placeholder="Search orders..."
            value={search}
            onChange={(event) => {
              setSearch(event.target.value);
              setCurrentPage(1);
            }}
            className="px-3 py-2 border rounded-lg text-sm"
          />

          <button
            onClick={handleExport}
            className="px-4 py-2 border rounded-lg bg-white text-sm hover:bg-gray-100"
          >
            Export
          </button>
        </div>
      </div>

      {error ? (
        <div className="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {error}
        </div>
      ) : null}

      <div className="flex gap-6 border-b mb-4 overflow-x-auto">
        {tabs.map((tab) => (
          <button
            key={tab}
            onClick={() => {
              setActiveTab(tab);
              setCurrentPage(1);
            }}
            className={`pb-2 text-sm capitalize whitespace-nowrap ${
              activeTab === tab
                ? 'border-b-2 border-[#9BCBBF] text-[#9BCBBF]'
                : 'text-gray-500'
            }`}
          >
            {tab} ({statusCount(tab)})
          </button>
        ))}
      </div>

      <OrdersTable
        orders={paginatedOrders}
        currentPage={currentPage}
        setCurrentPage={setCurrentPage}
        rowsPerPage={rowsPerPage}
        setRowsPerPage={setRowsPerPage}
        totalPages={totalPages}
        totalItems={filteredOrders.length}
      />
    </div>
  );
};

export default OrdersPage;

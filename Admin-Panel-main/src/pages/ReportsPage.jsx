import { useEffect, useState } from "react";

const ReportsPage = () => {
  const [filter, setFilter] = useState("week");
  const [data, setData] = useState({});

  /* ================= LOAD DATA ================= */
  useEffect(() => {
    loadData(filter);
  }, [filter]);

  const loadData = (type) => {
    // 🔁 Replace with API later
    const mock = {
      today: { revenue: 5400, orders: 12 },
      week: { revenue: 84500, orders: 124 },
      month: { revenue: 324000, orders: 520 },
    };

    setData({
      revenue: mock[type].revenue,
      orders: mock[type].orders,
      avg: Math.round(mock[type].revenue / mock[type].orders),

      status: {
        processing: 32,
        printed: 16,
        shipped: 76,
      },

      topProducts: [
        { name: "Business Cards", sales: 120 },
        { name: "Flyers", sales: 80 },
        { name: "Banners", sales: 45 },
      ],
    });
  };

  /* ================= EXPORT ================= */

  const exportCSV = () => {
    const csv = `Revenue,Orders,Avg\n${data.revenue},${data.orders},${data.avg}`;
    const blob = new Blob([csv], { type: "text/csv" });

    const link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = "report.csv";
    link.click();
  };

  /* ================= UI ================= */

  return (
    <div className="p-6 bg-gray-50 min-h-screen">

      {/* HEADER */}
      <div className="flex justify-between mb-6">

        <div>
          <h1 className="text-xl font-semibold">Reports</h1>
          <p className="text-gray-500 text-sm">
            Business analytics & performance
          </p>
        </div>

        <div className="flex gap-3">

          {/* FILTER */}
          {["today", "week", "month"].map(f => (
            <button
              key={f}
              onClick={() => setFilter(f)}
              className={`px-3 py-1 rounded ${
                filter === f
                  ? "bg-[#9BCBBF] text-white"
                  : "bg-white border"
              }`}
            >
              {f}
            </button>
          ))}

          <button
            onClick={exportCSV}
            className="px-4 py-2 border rounded-lg"
          >
            Export
          </button>

        </div>

      </div>

      {/* KPI CARDS */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">

        <Card title="Revenue" value={`₹${data.revenue?.toLocaleString()}`} />
        <Card title="Orders" value={data.orders} />
        <Card title="Avg Order Value" value={`₹${data.avg}`} />

      </div>

      {/* CHART */}
      <div className="bg-white p-5 rounded-xl border mb-6">
        <h2 className="text-lg font-semibold mb-4">Revenue Trend</h2>

        <div className="flex items-end gap-3 h-32">
          {[40, 60, 30, 80, 55, 70, 90].map((h, i) => (
            <div
              key={i}
              className="bg-[#9BCBBF] w-6 rounded"
              style={{ height: `${h}%` }}
            />
          ))}
        </div>
      </div>

      {/* GRID */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {/* ORDER STATUS */}
        <div className="bg-white p-5 rounded-xl border">
          <h2 className="text-lg font-semibold mb-4">
            Order Status Breakdown
          </h2>

          {Object.entries(data.status || {}).map(([key, val]) => (
            <div key={key} className="mb-3">

              <div className="flex justify-between text-sm">
                <span className="capitalize">{key}</span>
                <span>{val}</span>
              </div>

              <div className="w-full bg-gray-200 h-2 rounded mt-1">
                <div
                  className="bg-[#9BCBBF] h-2 rounded"
                  style={{
                    width: `${(val / data.orders) * 100}%`,
                  }}
                />
              </div>

            </div>
          ))}

        </div>

        {/* TOP PRODUCTS */}
        <div className="bg-white p-5 rounded-xl border">
          <h2 className="text-lg font-semibold mb-4">
            Top Products
          </h2>

          {data.topProducts?.map((p, i) => (
            <div key={i} className="flex justify-between mb-3 text-sm">
              <span>{p.name}</span>
              <span className="font-medium">{p.sales} sales</span>
            </div>
          ))}

        </div>

      </div>

    </div>
  );
};

/* KPI CARD */
const Card = ({ title, value }) => (
  <div className="bg-white p-5 rounded-xl border">
    <p className="text-gray-500 text-sm">{title}</p>
    <h2 className="text-2xl font-semibold mt-1">{value}</h2>
  </div>
);

export default ReportsPage;
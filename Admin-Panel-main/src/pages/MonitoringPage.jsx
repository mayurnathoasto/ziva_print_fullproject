import { useState } from "react";

/* ================= DUMMY DATA ================= */
const vendors = [
  { id: 1, name: "PrintHub Delhi", orders: 120, success: 95, issues: 5 },
  { id: 2, name: "FastPrint NCR", orders: 80, success: 70, issues: 10 },
  { id: 3, name: "Mumbai Prints", orders: 60, success: 55, issues: 3 },
];

const MonitoringPage = () => {
  const [selectedVendor, setSelectedVendor] = useState("all");

  const filtered =
    selectedVendor === "all"
      ? vendors
      : vendors.filter(v => v.name === selectedVendor);

  const totalOrders = vendors.reduce((sum, v) => sum + v.orders, 0);
  const totalIssues = vendors.reduce((sum, v) => sum + v.issues, 0);

  return (
    <div className="p-6 bg-gray-50 min-h-screen">

      {/* HEADER */}
      <div className="flex justify-between mb-6">
        <div>
          <h1 className="text-xl font-semibold">3rd Party Monitoring</h1>
          <p className="text-gray-500 text-sm">
            Monitor vendor performance & issues
          </p>
        </div>

        <select
          className="border px-3 py-2 rounded"
          onChange={(e) => setSelectedVendor(e.target.value)}
        >
          <option value="all">All Vendors</option>
          {vendors.map(v => (
            <option key={v.id}>{v.name}</option>
          ))}
        </select>
      </div>

      {/* KPI */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <Card title="Total Vendors" value={vendors.length} />
        <Card title="Orders Processed" value={totalOrders} />
        <Card title="Issues Reported" value={totalIssues} />
      </div>

      {/* GRAPH */}
      <div className="bg-white p-5 rounded-xl border mb-6">
        <h2 className="font-semibold mb-4">Performance Trend</h2>

        <div className="flex items-end gap-3 h-32">
          {[30, 50, 40, 80, 60, 90].map((h, i) => (
            <div
              key={i}
              className="bg-[#9BCBBF] w-6 rounded"
              style={{ height: `${h}%` }}
            />
          ))}
        </div>
      </div>

      {/* TABLE */}
      <div className="bg-white rounded-xl border overflow-hidden">

        <table className="w-full text-sm">
          <thead className="border-b text-gray-500">
            <tr>
              <th className="p-4 text-left">Vendor</th>
              <th className="p-4">Orders</th>
              <th className="p-4">Success Rate</th>
              <th className="p-4">Issues</th>
              <th className="p-4">Health</th>
            </tr>
          </thead>

          <tbody>
            {filtered.map(v => (
              <tr key={v.id} className="border-b hover:bg-gray-50">

                <td className="p-4 font-medium">{v.name}</td>
                <td className="p-4">{v.orders}</td>

                <td className="p-4">
                  <span className="text-green-600">
                    {Math.round((v.success / v.orders) * 100)}%
                  </span>
                </td>

                <td className="p-4 text-red-500">{v.issues}</td>

                <td className="p-4">
                  <span className={`px-2 py-1 text-xs rounded ${
                    v.issues > 8
                      ? "bg-red-100 text-red-600"
                      : "bg-green-100 text-green-600"
                  }`}>
                    {v.issues > 8 ? "Critical" : "Healthy"}
                  </span>
                </td>

              </tr>
            ))}
          </tbody>

        </table>

      </div>

      {/* ALERTS */}
      <div className="bg-white p-5 rounded-xl border mt-6">
        <h2 className="font-semibold mb-3">Alerts</h2>

        {vendors
          .filter(v => v.issues > 8)
          .map(v => (
            <div
              key={v.id}
              className="text-sm text-red-600 border p-2 rounded mb-2"
            >
              ⚠️ High issue rate detected for {v.name}
            </div>
          ))}

        {vendors.filter(v => v.issues > 8).length === 0 && (
          <p className="text-gray-400 text-sm">No critical alerts</p>
        )}
      </div>

    </div>
  );
};

/* COMPONENT */
const Card = ({ title, value }) => (
  <div className="bg-white p-4 rounded-xl border">
    <p className="text-gray-500 text-sm">{title}</p>
    <h2 className="text-xl font-semibold">{value}</h2>
  </div>
);

export default MonitoringPage;
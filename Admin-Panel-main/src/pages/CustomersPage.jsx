import { useParams, useNavigate } from "react-router-dom";
import { useEffect, useState } from "react";

/* ✅ DUMMY DATA */
const dummyCustomers = [
  { id: 1, name: "Horizon Marketing", email: "horizon@gmail.com", phone: "9876543210" },
  { id: 2, name: "City Library", email: "library@gmail.com", phone: "9123456780" },
  { id: 3, name: "Emma Watson", email: "emma@gmail.com", phone: "9000000000" },
];

const dummyOrders = [
  { id: "ORD-001", customerId: 1, amount: 450, status: "shipped", date: "2024-10-24" },
  { id: "ORD-002", customerId: 1, amount: 1200, status: "printed", date: "2024-10-20" },
  { id: "ORD-003", customerId: 2, amount: 320, status: "processing", date: "2024-10-18" },
  { id: "ORD-004", customerId: 3, amount: 890, status: "shipped", date: "2024-10-15" },
];

const CustomerDetailPage = () => {
  const { id } = useParams();
  const navigate = useNavigate();

  const [customer, setCustomer] = useState(null);
  const [orders, setOrders] = useState([]);

  useEffect(() => {
    const foundCustomer = dummyCustomers.find(c => c.id === Number(id));
    const customerOrders = dummyOrders.filter(o => o.customerId === Number(id));

    setCustomer(foundCustomer);
    setOrders(customerOrders);
  }, [id]);

  if (!customer) {
    return <div className="p-6">Customer not found</div>;
  }

  const totalSpent = orders.reduce((sum, o) => sum + o.amount, 0);

  const statusColor = (status) => {
    switch (status) {
      case "processing":
        return "bg-yellow-100 text-yellow-700";
      case "printed":
        return "bg-blue-100 text-blue-700";
      case "shipped":
        return "bg-green-100 text-green-700";
      default:
        return "bg-gray-200";
    }
  };

  return (
    <div className="p-6 bg-gray-50 min-h-screen">

      {/* BACK BUTTON */}
      <button
        onClick={() => navigate("/customers")}
        className="mb-4 text-sm text-[#9BCBBF]"
      >
        ← Back to Customers
      </button>

      {/* CUSTOMER INFO */}
      <div className="bg-white p-6 rounded-xl border mb-6">

        <h1 className="text-xl font-semibold mb-2">{customer.name}</h1>

        <p className="text-gray-500 text-sm">{customer.email}</p>
        <p className="text-gray-500 text-sm">{customer.phone}</p>

      </div>

      {/* STATS */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">

        <Stat title="Total Orders" value={orders.length} />
        <Stat title="Total Spent" value={`₹${totalSpent}`} />

      </div>

      {/* ORDER HISTORY */}
      <div className="bg-white rounded-xl border">

        <div className="p-4 border-b font-semibold">
          Order History
        </div>

        {orders.length === 0 ? (
          <div className="p-6 text-center text-gray-500">
            No orders found
          </div>
        ) : (
          <table className="w-full text-sm">

            <thead className="border-b text-gray-500">
              <tr>
                <th className="p-4 text-left">Order ID</th>
                <th className="p-4">Date</th>
                <th className="p-4">Amount</th>
                <th className="p-4">Status</th>
              </tr>
            </thead>

            <tbody>
              {orders.map(order => (
                <tr key={order.id} className="border-b hover:bg-gray-50">

                  <td className="p-4 font-medium">{order.id}</td>
                  <td className="p-4">{order.date}</td>
                  <td className="p-4">₹{order.amount}</td>

                  <td className="p-4">
                    <span className={`px-2 py-1 text-xs rounded-full ${statusColor(order.status)}`}>
                      {order.status}
                    </span>
                  </td>

                </tr>
              ))}
            </tbody>

          </table>
        )}

      </div>

    </div>
  );
};

/* STAT CARD */
const Stat = ({ title, value }) => (
  <div className="bg-white p-4 rounded-xl border">
    <p className="text-gray-500 text-sm">{title}</p>
    <h2 className="text-xl font-semibold">{value}</h2>
  </div>
);

export default CustomerDetailPage;
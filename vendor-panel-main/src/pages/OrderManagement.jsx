import { useEffect, useMemo, useState } from 'react'
import { Link } from 'react-router-dom'
import VendorAppLayout from '../components/VendorAppLayout'
import {
  fetchVendorOrders,
  markVendorOrderProcessing,
  markVendorOrderDispatched,
} from '../services/vendorOrders'

function OrderManagement() {
  const [orders, setOrders] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [activeTab, setActiveTab] = useState('accepted')
  const [actionLoadingId, setActionLoadingId] = useState(null)

  const loadOrders = async () => {
    try {
      setLoading(true)
      setError('')

      const [acceptedData, processingData, dispatchedData] = await Promise.all([
        fetchVendorOrders({ assignment_status: 'accepted' }),
        fetchVendorOrders({ order_status: 'processing' }),
        fetchVendorOrders({ order_status: 'dispatched' }),
      ])

      const acceptedOrders = (acceptedData?.data || []).filter(
        (order) => order.status === 'pending' || order.status === 'accepted'
      )

      const processingOrders = processingData?.data || []
      const dispatchedOrders = dispatchedData?.data || []

      setOrders([
        ...acceptedOrders.map((order) => ({ ...order, _bucket: 'accepted' })),
        ...processingOrders.map((order) => ({ ...order, _bucket: 'processing' })),
        ...dispatchedOrders.map((order) => ({ ...order, _bucket: 'dispatched' })),
      ])
    } catch (err) {
      setError(err.message || 'Unable to load order management data.')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    loadOrders()
  }, [])

  const groupedOrders = useMemo(() => {
    return {
      accepted: orders.filter((order) => order._bucket === 'accepted'),
      processing: orders.filter((order) => order._bucket === 'processing'),
      dispatched: orders.filter((order) => order._bucket === 'dispatched'),
    }
  }, [orders])

  const visibleOrders = groupedOrders[activeTab] || []

  const handleMarkProcessing = async (orderId) => {
    try {
      setActionLoadingId(orderId)
      await markVendorOrderProcessing(orderId)
      await loadOrders()
    } catch (err) {
      alert(err.message || 'Unable to mark order as processing.')
    } finally {
      setActionLoadingId(null)
    }
  }

  const handleMarkDispatched = async (orderId) => {
    try {
      setActionLoadingId(orderId)
      await markVendorOrderDispatched(orderId)
      await loadOrders()
    } catch (err) {
      alert(err.message || 'Unable to mark order as dispatched.')
    } finally {
      setActionLoadingId(null)
    }
  }

  const tabs = [
    { key: 'accepted', label: 'Accepted', count: groupedOrders.accepted.length },
    { key: 'processing', label: 'Processing', count: groupedOrders.processing.length },
    { key: 'dispatched', label: 'Dispatched', count: groupedOrders.dispatched.length },
  ]

  return (
    <VendorAppLayout
      title="Order Management"
      subtitle="Manage accepted jobs through production and dispatch."
    >
      <div className="mb-6 flex flex-wrap gap-3">
        {tabs.map((tab) => {
          const isActive = activeTab === tab.key

          return (
            <button
              key={tab.key}
              onClick={() => setActiveTab(tab.key)}
              className={`rounded-full px-4 py-2 text-sm font-semibold transition ${
                isActive
                  ? 'bg-[#0F766E] text-white'
                  : 'bg-white border border-[#CBD5E1] text-[#334155]'
              }`}
            >
              {tab.label} ({tab.count})
            </button>
          )
        })}
      </div>

      {loading && (
        <div className="bg-white border rounded-2xl p-6 text-sm text-[#64748B]">
          Loading order management data...
        </div>
      )}

      {!loading && error && (
        <div className="bg-red-50 border rounded-2xl p-4 text-sm text-red-700">
          {error}
        </div>
      )}

      {!loading && !error && visibleOrders.length === 0 && (
        <div className="bg-white border rounded-2xl p-8 text-center">
          <h3 className="text-lg font-semibold">No {activeTab} orders</h3>
        </div>
      )}

      {!loading && !error && visibleOrders.length > 0 && (
        <div className="grid gap-4">
          {visibleOrders.map((order) => (
            <div
              key={order.id}
              className="bg-white border rounded-2xl p-5 shadow-sm"
            >
              <div className="flex flex-col lg:flex-row justify-between gap-4">

                {/* LEFT */}
                <div className="space-y-2">

                  <h3 className="text-lg font-semibold">
                    {order.order_number}
                  </h3>

                  <p className="text-sm">
                    <strong>Customer:</strong> {order.customer_name}
                  </p>

                  {/* ✅ NEW PHONE */}
                  <p className="text-sm">
                    <strong>Phone:</strong>{" "}
                    {order.customer_phone || order.phone || "—"}
                  </p>

                  {/* ✅ NEW EMAIL */}
                  <p className="text-sm">
                    <strong>Email:</strong>{" "}
                    {order.customer_email || order.email || "—"}
                  </p>

                  <p className="text-sm text-gray-500">
                    {order.city}, {order.state}
                  </p>

                  <p className="text-sm">
                    ₹{Number(order.grand_total || 0).toFixed(2)}
                  </p>

                </div>

                {/* RIGHT */}
                <div className="flex flex-col gap-2 min-w-[220px]">

                  <Link
                    to={`/incoming-orders/${order.id}`}
                    className="border px-4 py-2 rounded text-center"
                  >
                    View Details
                  </Link>

                  {activeTab === 'accepted' && (
                    <button
                      onClick={() => handleMarkProcessing(order.id)}
                      disabled={actionLoadingId === order.id}
                      className="bg-green-600 text-white px-4 py-2 rounded"
                    >
                      {actionLoadingId === order.id ? 'Please wait...' : 'Mark Processing'}
                    </button>
                  )}

                  {activeTab === 'processing' && (
                    <button
                      onClick={() => handleMarkDispatched(order.id)}
                      disabled={actionLoadingId === order.id}
                      className="bg-blue-600 text-white px-4 py-2 rounded"
                    >
                      {actionLoadingId === order.id ? 'Please wait...' : 'Mark Dispatched'}
                    </button>
                  )}

                </div>

              </div>
            </div>
          ))}
        </div>
      )}
    </VendorAppLayout>
  )
}

export default OrderManagement

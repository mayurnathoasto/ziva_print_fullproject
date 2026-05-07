import { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { RefreshCw } from 'lucide-react'
import {
  acceptVendorOrder,
  fetchVendorOrders,
  rejectVendorOrder,
} from '../services/vendorOrders'

function OrdersTable({ onOrdersChanged }) {

  const [orders, setOrders] = useState([])
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const [actionLoadingId, setActionLoadingId] = useState(null)
  const [rejectingOrderId, setRejectingOrderId] = useState(null)
  const [rejectReason, setRejectReason] = useState('')

  const loadOrders = async () => {
    try {
      setLoading(true)
      setError('')
      const data = await fetchVendorOrders({ assignment_status: 'pending' })
      setOrders(data?.data || [])
    } catch (err) {
      setError(err.message || 'Unable to load incoming orders.')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    loadOrders()
  }, [])

  const refreshDashboard = async () => {
    await loadOrders()
    if (onOrdersChanged) {
      await onOrdersChanged()
    }
  }

  const handleAccept = async (id) => {
    try {
      setActionLoadingId(id)
      await acceptVendorOrder(id)
      await refreshDashboard()
    } catch (err) {
      setError(err.message || 'Unable to accept order.')
    } finally {
      setActionLoadingId(null)
    }
  }

  const handleDecline = async (id) => {
    if (!rejectReason.trim()) {
      setError('Please enter a rejection reason.')
      return
    }

    try {
      setActionLoadingId(id)
      await rejectVendorOrder(id, rejectReason.trim())
      setRejectingOrderId(null)
      setRejectReason('')
      await refreshDashboard()
    } catch (err) {
      setError(err.message || 'Unable to decline order.')
    } finally {
      setActionLoadingId(null)
    }
  }

  return (
    <div className="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-sm">

      {/* Header Section */}
      <div className="p-6 border-b border-[#E2E8F0]">
        <div className="flex items-center justify-between flex-wrap gap-3">
          <div>
            <h3 className="text-lg font-semibold text-[#334155]">
              Action Required: Incoming Orders
            </h3>
            <p className="text-sm text-[#64748B]">
              Please accept or decline within 2 hours
            </p>
          </div>

          <div className="flex gap-3 flex-wrap">
            <button
              type="button"
              onClick={refreshDashboard}
              disabled={loading}
              className="inline-flex items-center gap-2 px-4 py-2 bg-[#9BCBBF] text-[#1E293B] text-sm font-medium rounded-lg hover:opacity-90 transition-all duration-200 disabled:opacity-60"
            >
              <RefreshCw size={16} />
              Refresh
            </button>
          </div>
        </div>
      </div>

      {error ? (
        <div className="mx-6 mt-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {error}
        </div>
      ) : null}

      {/* Table */}
      <div className="overflow-x-auto">
        <table className="w-full">

          {/* Clickable Header */}
          <thead>
            <tr className="bg-[#F8FAFC]">

              <th className="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase">
                Order ID
              </th>

              <th className="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase">
                Customer
              </th>

              <th className="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase">
                Location
              </th>

              <th className="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase">
                Total
              </th>

              <th className="px-6 py-3 text-left text-xs font-semibold text-[#64748B] uppercase">
                Actions
              </th>

            </tr>
          </thead>

          <tbody>
            {loading ? (
              <tr>
                <td colSpan={5} className="px-6 py-8 text-center text-sm text-[#64748B]">
                  Loading incoming orders...
                </td>
              </tr>
            ) : null}

            {!loading && orders.length === 0 ? (
              <tr>
                <td colSpan={5} className="px-6 py-8 text-center text-sm text-[#64748B]">
                  No pending incoming orders.
                </td>
              </tr>
            ) : null}

            {!loading && orders.map((order) => (
              <tr key={order.id} className="border-t border-[#E2E8F0] hover:bg-[#F1F5F9]">

                <td className="px-6 py-4 text-sm font-medium text-[#334155]">
                  {order.order_number}
                </td>

                <td className="px-6 py-4 text-sm text-[#334155]">
                  <div className="font-medium">{order.customer_name || 'Customer'}</div>
                  <div className="text-xs text-[#64748B]">{order.customer_phone || 'No phone'}</div>
                </td>

                <td className="px-6 py-4 text-sm text-[#334155]">
                  {order.city || '-'}, {order.state || '-'}
                </td>

                <td className="px-6 py-4 text-sm text-[#334155]">
                  Rs {Number(order.grand_total || 0).toFixed(2)}
                </td>

                <td className="px-6 py-4">
                  <div className="flex gap-2 flex-wrap items-start">
                    <Link
                      to={`/incoming-orders/${order.id}`}
                      className="px-4 py-2 border border-[#E2E8F0] text-[#334155] text-sm font-medium rounded-lg hover:bg-[#F1F5F9] transition-all duration-200"
                    >
                      View
                    </Link>

                    <button
                      onClick={() => handleAccept(order.id)}
                      disabled={actionLoadingId === order.id}
                      className="px-4 py-2 bg-[#9BCBBF] text-[#1E293B] text-sm font-medium rounded-lg hover:opacity-90 transition-all duration-200"
                    >
                      {actionLoadingId === order.id ? 'Please wait...' : 'Accept'}
                    </button>

                    {rejectingOrderId === order.id ? (
                      <div className="w-full max-w-xs rounded-xl border border-[#E2E8F0] bg-white p-3">
                        <textarea
                          value={rejectReason}
                          onChange={(e) => setRejectReason(e.target.value)}
                          placeholder="Rejection reason"
                          rows={2}
                          className="w-full rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm focus:outline-none focus:border-[#9BCBBF]"
                        />
                        <div className="mt-2 flex gap-2">
                          <button
                            onClick={() => handleDecline(order.id)}
                            disabled={actionLoadingId === order.id}
                            className="flex-1 rounded-lg bg-[#DC2626] px-3 py-2 text-sm font-semibold text-white disabled:opacity-60"
                          >
                            Submit
                          </button>
                          <button
                            onClick={() => {
                              setRejectingOrderId(null)
                              setRejectReason('')
                            }}
                            className="flex-1 rounded-lg border border-[#CBD5E1] px-3 py-2 text-sm font-semibold text-[#334155]"
                          >
                            Cancel
                          </button>
                        </div>
                      </div>
                    ) : (
                      <button
                        onClick={() => {
                          setRejectingOrderId(order.id)
                          setRejectReason('')
                          setError('')
                        }}
                        className="px-4 py-2 border border-[#E2E8F0] text-[#334155] text-sm font-medium rounded-lg hover:bg-[#F1F5F9] transition-all duration-200"
                      >
                        Decline
                      </button>
                    )}

                  </div>
                </td>

              </tr>
            ))}
          </tbody>

        </table>
      </div>

      {/* Footer */}
      <div className="p-4 border-t border-[#E2E8F0] text-center">
        <p className="text-sm text-[#64748B]">
          Showing {orders.length} incoming orders
        </p>
      </div>

    </div>
  )
}

export default OrdersTable

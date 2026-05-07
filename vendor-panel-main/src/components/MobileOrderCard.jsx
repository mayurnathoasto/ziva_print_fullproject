import { Link } from 'react-router-dom'
import { Clock, MapPin, RefreshCw } from 'lucide-react'

function MobileOrderCard({ order, loading, onRefresh }) {

  return (
    <div className="bg-white rounded-2xl p-5 shadow-md mb-4">

      {/* HEADER */}
      <div className="flex items-center justify-between mb-4">

        <span className="text-lg font-semibold text-[#334155]">
          {order?.order_number || 'Incoming Orders'}
        </span>

        <span className="px-3 py-1 bg-[#9BCBBF] text-[#0F172A] text-xs font-medium rounded-full">
          {loading ? 'Loading' : order ? 'New Order' : 'No Pending'}
        </span>
      </div>

      {order ? (
        <>
          <div className="flex items-center gap-2 mb-2">
            <MapPin size={16} className="text-[#64748B]" />
            <span className="text-sm text-[#334155]">
              {order.city || '-'}, {order.state || '-'}
            </span>
          </div>

          <div className="flex items-center gap-2 mb-4">
            <Clock size={16} className="text-[#64748B]" />
            <span className="text-sm text-[#334155]">
              Assigned: {order.assignment?.assigned_at || order.created_at || '-'}
            </span>
          </div>
        </>
      ) : (
        <p className="mb-4 text-sm text-[#64748B]">
          {loading ? 'Loading latest assigned jobs...' : 'No pending order needs action right now.'}
        </p>
      )}

      {/* ACTION BUTTONS */}
      <div className="flex gap-3 mb-4">

        <Link
          to={order ? `/incoming-orders/${order.id}` : '/incoming-orders'}
          className="flex-1 py-3 bg-[#9BCBBF] text-[#1E293B] font-medium rounded-xl hover:opacity-90 active:scale-95 transition"
        >
          {order ? 'View Order' : 'Open Orders'}
        </Link>

        <Link
          to="/order-management"
          className="flex-1 py-3 border border-[#E2E8F0] text-[#334155] font-medium rounded-xl hover:bg-[#F1F5F9] active:scale-95 transition"
        >
          Manage
        </Link>

      </div>

      <button
        onClick={onRefresh}
        disabled={loading}
        className="flex w-full items-center justify-center gap-2 py-2 border border-[#E2E8F0] rounded-lg text-sm hover:bg-[#F1F5F9] disabled:opacity-60"
      >
        <RefreshCw size={16} />
        Refresh
      </button>

    </div>
  )
}

export default MobileOrderCard

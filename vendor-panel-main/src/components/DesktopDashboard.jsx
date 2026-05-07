import { useEffect, useMemo, useState } from 'react'
import { Activity, DollarSign, Inbox } from 'lucide-react'
import Sidebar from './Sidebar'
import TopBar from './TopBar'
import StatsCard from './StatsCard'
import OrdersTable from './OrdersTable'
import ChartPlaceholder from './ChartPlaceholder'
import ResourceAllocation from './ResourceAllocation'
import { fetchVendorDashboard } from '../services/vendorDashboard'

function DesktopDashboard() {

  const [sidebarOpen, setSidebarOpen] = useState(false)
  const [dashboard, setDashboard] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  const loadDashboard = async () => {
    try {
      setLoading(true)
      setError('')
      const data = await fetchVendorDashboard()
      setDashboard(data)
    } catch (err) {
      setError(err.message || 'Unable to load dashboard.')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    loadDashboard()
  }, [])

  const stats = useMemo(() => {
    const pending = dashboard?.pending?.total || 0
    const processing = dashboard?.processing?.total || 0
    const dispatchedValue = dashboard?.dispatchedValue || 0

    return [
      { title: 'Pending Orders', value: pending, change: 'Live', positive: true, icon: Inbox },
      { title: 'Processing', value: processing, change: 'Live', positive: true, icon: Activity },
      {
        title: 'Dispatched Value',
        value: `Rs ${dispatchedValue.toLocaleString('en-IN', { maximumFractionDigits: 2 })}`,
        change: 'Current page',
        positive: true,
        icon: DollarSign,
      },
    ]
  }, [dashboard])

  const workloadResources = useMemo(() => {
    const accepted = dashboard?.accepted?.total || 0
    const processing = dashboard?.processing?.total || 0
    const dispatched = dashboard?.dispatched?.total || 0
    const total = Math.max(accepted + processing + dispatched, 1)

    return [
      { name: 'Accepted Queue', percentage: Math.round((accepted / total) * 100), alert: accepted > 10 },
      { name: 'Processing Load', percentage: Math.round((processing / total) * 100), alert: processing > 10 },
      { name: 'Dispatched Share', percentage: Math.round((dispatched / total) * 100), alert: false },
    ]
  }, [dashboard])

  const productionSummary = useMemo(() => {
    const accepted = dashboard?.accepted?.total || 0
    const processing = dashboard?.processing?.total || 0
    const dispatched = dashboard?.dispatched?.total || 0
    const total = Math.max(accepted + processing + dispatched, 1)

    return [
      { label: 'Accepted', value: accepted, percentage: Math.round((accepted / total) * 100) },
      { label: 'Processing', value: processing, percentage: Math.round((processing / total) * 100) },
      { label: 'Dispatched', value: dispatched, percentage: Math.round((dispatched / total) * 100) },
    ]
  }, [dashboard])

  return (
    <div className="min-h-screen bg-[#F8FAFC]">

      <Sidebar
        isOpen={sidebarOpen}
        onClose={() => setSidebarOpen(false)}
      />

      <div className="lg:ml-60">

        <TopBar onMenuClick={() => setSidebarOpen(true)} />

        <main className="p-6">

          {/* STATS */}
          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
            {stats.map((stat, idx) => (
              <StatsCard key={idx} {...stat} />
            ))}
          </div>

          {loading ? (
            <div className="mb-6 bg-white border border-[#E2E8F0] rounded-xl p-6 text-sm text-[#64748B]">
              Loading dashboard...
            </div>
          ) : null}

          {error ? (
            <div className="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
              {error}
            </div>
          ) : null}

          <OrdersTable onOrdersChanged={loadDashboard} />

          <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
            <ChartPlaceholder summary={productionSummary} />
            <ResourceAllocation resources={workloadResources} />
          </div>

        </main>

      </div>
    </div>
  )
}

export default DesktopDashboard

import { useEffect, useMemo, useState } from 'react'
import { Activity, AlertCircle, CheckCircle2, Inbox } from 'lucide-react'
import MobileHeader from './MobileHeader'
import MobileDrawer from './MobileDrawer'
import MobileOrderCard from './MobileOrderCard'
import MobileMetricCard from './MobileMetricCard'
import MobileKYCCard from './MobileKYCCard'
import ChartPlaceholder from './ChartPlaceholder'
import ResourceAllocation from './ResourceAllocation'
import { useVendorAuth } from '../context/VendorAuthContext'
import { fetchVendorDashboard } from '../services/vendorDashboard'

function MobileDashboard({ children }) {
  const [drawerOpen, setDrawerOpen] = useState(false)
  const { logout, vendor } = useVendorAuth()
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

  const mobileMetrics = useMemo(() => {
    return [
      { title: 'Pending', value: dashboard?.pending?.total || 0, color: '#9BCBBF', icon: Inbox },
      { title: 'Processing', value: dashboard?.processing?.total || 0, color: '#3B82F6', icon: Activity },
      { title: 'Dispatched', value: dashboard?.dispatched?.total || 0, color: '#22C55E', icon: CheckCircle2 },
      {
        title: 'KYC',
        value: vendor?.approval_status || '-',
        color: vendor?.approval_status === 'approved' ? '#22C55E' : '#EF4444',
        icon: AlertCircle,
      },
    ]
  }, [dashboard, vendor])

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
      <MobileHeader onMenuClick={() => setDrawerOpen(true)} />

      <MobileDrawer
        isOpen={drawerOpen}
        onClose={() => setDrawerOpen(false)}
      />

      <main className="p-4">
        {children ? (
          children
        ) : (
          <>
            <MobileOrderCard
              order={dashboard?.pending?.data?.[0] || null}
              loading={loading}
              onRefresh={loadDashboard}
            />

            {error ? (
              <div className="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {error}
              </div>
            ) : null}

            <div className="grid grid-cols-2 gap-4 mb-4">
              {mobileMetrics.map((metric, idx) => (
                <MobileMetricCard key={idx} {...metric} />
              ))}
            </div>

            <MobileKYCCard />

            <div className="space-y-4 mb-4">
              <ChartPlaceholder summary={productionSummary} />
              <ResourceAllocation resources={workloadResources} />
            </div>

            <button
              onClick={logout}
              className="w-full py-3 bg-[#EF4444] text-white font-medium rounded-xl mb-4 hover:opacity-90 active:scale-95 transition-all duration-200"
            >
              Sign Out
            </button>

            <p className="text-center text-xs text-[#64748B]">
              Vendor Portal v1.0.0
            </p>
          </>
        )}
      </main>
    </div>
  )
}

export default MobileDashboard

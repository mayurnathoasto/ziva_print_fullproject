import { Routes, Route } from 'react-router-dom'
import { useState, useEffect } from 'react'

import DesktopDashboard from './components/DesktopDashboard'
import MobileDashboard from './components/MobileDashboard'
import ProtectedRoute from './components/ProtectedRoute'

import IncomingOrders from './pages/IncomingOrders'
import VendorOrderDetails from './pages/VendorOrderDetails'
import OrderManagement from './pages/OrderManagement'
import ProductManagement from './pages/ProductManagement'
import ProfileKYC from './pages/ProfileKYC'
import ApexProfile from './pages/ApexProfile'
import Login from './pages/Login'

/* ✅ NEW PAGE */
import MachineRequirement from './pages/MachineRequirement'

function App() {
  const [isMobile, setIsMobile] = useState(window.innerWidth < 1024)

  useEffect(() => {
    const handleResize = () => {
      setIsMobile(window.innerWidth < 1024)
    }

    window.addEventListener('resize', handleResize)
    return () => window.removeEventListener('resize', handleResize)
  }, [])

  return (
    <Routes>

      {/* LOGIN */}
      <Route path="/login" element={<Login />} />

      {/* DASHBOARD */}
      <Route
        path="/"
        element={
          <ProtectedRoute>
            {isMobile ? <MobileDashboard /> : <DesktopDashboard />}
          </ProtectedRoute>
        }
      />

      {/* INCOMING ORDERS */}
      <Route
        path="/incoming-orders"
        element={
          <ProtectedRoute>
            <IncomingOrders />
          </ProtectedRoute>
        }
      />

      <Route
        path="/incoming-orders/:id"
        element={
          <ProtectedRoute>
            <VendorOrderDetails />
          </ProtectedRoute>
        }
      />

      {/* ORDER MANAGEMENT */}
      <Route
        path="/order-management"
        element={
          <ProtectedRoute>
            <OrderManagement />
          </ProtectedRoute>
        }
      />

      {/* PRODUCT MANAGEMENT */}
      <Route
        path="/product-management"
        element={
          <ProtectedRoute>
            <ProductManagement />
          </ProtectedRoute>
        }
      />

      {/* MACHINE REQUIREMENT (NEW) */}
      <Route
        path="/machine-requirement"
        element={
          <ProtectedRoute>
            <MachineRequirement />
          </ProtectedRoute>
        }
      />

      {/* PROFILE */}
      <Route
        path="/profile-kyc"
        element={
          <ProtectedRoute>
            <ProfileKYC />
          </ProtectedRoute>
        }
      />

      <Route
        path="/apex-profile"
        element={
          <ProtectedRoute>
            <ApexProfile />
          </ProtectedRoute>
        }
      />

    </Routes>
  )
}

export default App

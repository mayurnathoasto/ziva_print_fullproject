import { NavLink } from "react-router-dom";
import {
  LayoutDashboard,
  Inbox,
  ShoppingCart,
  Package,
  User,
  X,
  LogOut,
  Cpu,
} from "lucide-react";

import { useVendorAuth } from "../context/VendorAuthContext";

function Sidebar({ isOpen, onClose }) {
  const { vendor, logout } = useVendorAuth();

  /* ✅ FIXED: close only on mobile */
  const handleClose = () => {
    if (window.innerWidth < 1024) {
      if (onClose) onClose();
    }
  };

  const handleLogout = async () => {
    await logout();
  };

  const linkClass = ({ isActive }) =>
    `flex items-center gap-3 px-4 py-3 rounded-xl mb-2 transition-all duration-200
     ${
       isActive
         ? "bg-[#9BCBBF] text-[#1E293B] font-semibold"
         : "text-[#94A3B8] hover:bg-[#9BCBBF] hover:text-[#1E293B]"
     }`;

  return (
    <>
      {/* OVERLAY (ONLY MOBILE) */}
      {isOpen && (
        <div
          className="fixed inset-0 bg-black/50 z-40 lg:hidden"
          onClick={handleClose}
        />
      )}

      {/* SIDEBAR */}
      <div
        className={`fixed top-0 left-0 h-full w-64 bg-[#1E293B]
        flex flex-col justify-between
        z-50 transform transition-transform duration-300
        ${isOpen ? "translate-x-0" : "-translate-x-full"}
        lg:translate-x-0`}
      >

        {/* TOP */}
        <div>

          {/* CLOSE BUTTON (MOBILE ONLY) */}
          <button
            onClick={handleClose}
            className="absolute top-4 right-4 text-white lg:hidden"
          >
            <X size={22} />
          </button>

          {/* LOGO */}
          <div className="p-6 flex justify-center">
            <img src="/logo.png" alt="Logo" className="h-10 w-auto" />
          </div>

          {/* NAV */}
          <nav className="px-4">

            <NavLink to="/" end className={linkClass} onClick={handleClose}>
              <LayoutDashboard size={20} />
              Dashboard
            </NavLink>

            <NavLink
              to="/incoming-orders"
              className={linkClass}
              onClick={handleClose}
            >
              <Inbox size={20} />
              Incoming Orders
            </NavLink>

            <NavLink
              to="/order-management"
              className={linkClass}
              onClick={handleClose}
            >
              <ShoppingCart size={20} />
              Order Management
            </NavLink>

            <NavLink
              to="/product-management"
              className={linkClass}
              onClick={handleClose}
            >
              <Package size={20} />
              Product Management
            </NavLink>

            {/* ✅ MACHINE REQUIREMENT */}
            <NavLink
              to="/machine-requirement"
              className={linkClass}
              onClick={handleClose}
            >
              <Cpu size={20} />
              Machine Requirement
            </NavLink>

            <NavLink
              to="/profile-kyc"
              className={linkClass}
              onClick={handleClose}
            >
              <User size={20} />
              Profile & KYC
            </NavLink>

          </nav>
        </div>

        {/* BOTTOM PROFILE */}
        <div className="p-4 border-t border-[#334155] space-y-3">

          <NavLink
            to="/apex-profile"
            onClick={handleClose}
            className={({ isActive }) =>
              `flex items-center gap-3 p-3 rounded-xl transition-all duration-200
              ${
                isActive
                  ? "bg-[#9BCBBF] text-[#1E293B]"
                  : "text-white hover:bg-[#9BCBBF] hover:text-[#1E293B]"
              }`
            }
          >
            <div className="w-10 h-10 rounded-full bg-[#9BCBBF] flex items-center justify-center">
              <User size={18} className="text-[#1E293B]" />
            </div>

            <div>
              <p className="text-sm font-medium">
                {vendor?.business_name || "Vendor"}
              </p>
              <p className="text-xs text-[#CBD5E1]">
                {vendor?.email || "—"}
              </p>
            </div>
          </NavLink>

          {/* LOGOUT */}
          <button
            onClick={handleLogout}
            className="w-full flex items-center justify-center gap-2 px-4 py-3 bg-[#EF4444] text-white rounded-lg font-medium active:scale-95 transition"
          >
            <LogOut size={18} />
            Sign Out
          </button>

        </div>

      </div>
    </>
  );
}

export default Sidebar;
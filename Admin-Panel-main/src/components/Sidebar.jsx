import {
  LayoutDashboard,
  ShoppingCart,
  Package,
  Users,
  FolderOpen,
  BarChart3,
  Settings,
  UserCog,
  X
} from 'lucide-react';

import { useApp } from '../context/AppContext';
import { NavLink, useNavigate } from 'react-router-dom';

/* ICON MAP */
const iconMap = {
  LayoutDashboard,
  ShoppingCart,
  Package,
  Users,
  FolderOpen,
  BarChart3,
  Settings,
  UserCog
};

/* ✅ UPDATED MENU */
const menuItems = [
  { name: 'Dashboard', icon: 'LayoutDashboard', path: '/dashboard' },

  { name: 'Orders Management', icon: 'ShoppingCart', badge: 72, path: '/orders' },

  { name: 'Products', icon: 'Package', path: '/products' },

  { name: 'Zone & Vendor Management', icon: 'Users', path: '/zones' },

  /* 🔥 NEW */
  { name: 'Staff Management', icon: 'UserCog', path: '/staff' },

  { name: '3rd Party Monitoring', icon: 'FolderOpen', path: '/monitoring' },

  { name: 'Reports', icon: 'BarChart3', path: '/reports' },
];

const Sidebar = ({ isMobile = false, onClose }) => {
  const { sidebarOpen, setSidebarOpen } = useApp();
  const navigate = useNavigate();

  const handleClose = () => {
    if (isMobile) {
      setSidebarOpen(false);
      if (onClose) onClose();
    }
  };

  return (
    <>
      {/* MOBILE OVERLAY */}
      {isMobile && sidebarOpen && (
        <div
          className="fixed inset-0 bg-black/40 z-40"
          onClick={handleClose}
        />
      )}

      {/* SIDEBAR */}
      <div
        className={`
        ${isMobile
          ? `fixed left-0 top-0 h-full w-64 z-50 transform transition-transform duration-300
             ${sidebarOpen ? 'translate-x-0' : '-translate-x-full'}`
          : 'fixed left-0 top-0 h-screen w-64'
        }
        bg-gradient-to-b from-slate-900 via-slate-800 to-slate-900
        flex flex-col
      `}
      >

        {/* CLOSE BUTTON (MOBILE) */}
        {isMobile && (
          <button
            onClick={handleClose}
            className="absolute top-4 right-4 text-white"
          >
            <X size={22} />
          </button>
        )}

        {/* LOGO */}
        <div className="py-5 flex items-center justify-center">
          <img src="/logo.png" alt="Logo" className="h-9" />
        </div>

        {/* NEW ORDER */}
        <div className="px-4 mb-5">
          <button
            onClick={() => {
              navigate('/new-order');
              handleClose();
            }}
            className="w-full bg-[#9BCBBF] text-black py-2.5 rounded-lg text-sm font-medium hover:opacity-90"
          >
            + New Order
          </button>
        </div>

        {/* FOLDER LABEL */}
        <p className="px-4 text-xs text-gray-400 mb-2">FOLDERS</p>

        {/* MENU */}
        <nav className="flex-1 px-2 space-y-1">

          {menuItems.map((item) => {
            const Icon = iconMap[item.icon];

            return (
              <NavLink
                key={item.name}
                to={item.path}
                onClick={handleClose}
                className={({ isActive }) =>
                  `flex items-center justify-between px-3 py-2.5 rounded-lg text-sm transition
                  ${
                    isActive
                      ? 'bg-[#9BCBBF] text-black'
                      : 'text-gray-300 hover:bg-slate-700 hover:text-white'
                  }`
                }
              >

                <div className="flex items-center gap-3">
                  <Icon size={18} />
                  <span className="font-medium">{item.name}</span>
                </div>

                {item.badge && (
                  <span className="bg-slate-700 text-xs px-2 py-0.5 rounded-full">
                    {item.badge}
                  </span>
                )}

              </NavLink>
            );
          })}

        </nav>

        {/* SETTINGS */}
        <div className="p-3 border-t border-slate-700">
          <NavLink
            to="/settings"
            onClick={handleClose}
            className={({ isActive }) =>
              `flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm transition
              ${
                isActive
                  ? 'bg-[#9BCBBF] text-black'
                  : 'text-gray-300 hover:bg-slate-700 hover:text-white'
              }`
            }
          >
            <Settings size={18} />
            Settings
          </NavLink>
        </div>

      </div>
    </>
  );
};

export default Sidebar;
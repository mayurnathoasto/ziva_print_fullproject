import { useState } from "react";

const SettingsPage = () => {
  const [settings, setSettings] = useState({
    firstName: "Akash",
    lastName: "Tripathi",
    email: "akash.tripathi@zivaprint.com",
    phone: "+91 98765 43210",
    company: "ZIVAPRINT PRIVATE LIMITED",
    supportEmail: "support@zivaprint.com",
    address: "42nd Floor, Corporate Hub, Sector 62, Gurgaon, Haryana 122002, India",
    gst: "07AAAAA0000A1Z5",
    currency: "INR (₹) - Indian Rupee",
    twoFA: true,
  });

  const handleChange = (key, value) => {
    setSettings(prev => ({ ...prev, [key]: value }));
  };

  const save = () => alert("Changes saved (mock)");

  return (
    <div className="p-6 bg-gray-50 min-h-screen space-y-6">

      {/* ================= PROFILE HEADER ================= */}
      <div className="bg-white p-5 rounded-xl border flex justify-between items-center">

        <div className="flex items-center gap-4">

          <div className="w-14 h-14 rounded-full bg-gray-300 flex items-center justify-center text-lg font-bold">
            A
          </div>

          <div>
            <h2 className="font-semibold text-lg">
              {settings.firstName} {settings.lastName}
            </h2>
            <p className="text-gray-500 text-sm">{settings.email}</p>
            <p className="text-xs text-gray-400">
              Last login: 2 hours ago
            </p>
          </div>

        </div>

        <button className="px-4 py-2 border rounded-lg text-sm">
          View Public Profile
        </button>

      </div>

      {/* ================= PERSONAL INFO ================= */}
      <Card title="Personal Information" subtitle="Update your personal details">

        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <Input label="First Name" value={settings.firstName}
            onChange={(v)=>handleChange("firstName", v)} />

          <Input label="Last Name" value={settings.lastName}
            onChange={(v)=>handleChange("lastName", v)} />
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <Input label="Email Address" value={settings.email}
            onChange={(v)=>handleChange("email", v)} />

          <Input label="Phone Number" value={settings.phone}
            onChange={(v)=>handleChange("phone", v)} />
        </div>

        <SaveBtn onClick={save} />

      </Card>

      {/* ================= BUSINESS DETAILS ================= */}
      <Card title="Business Details" subtitle="Company information for billing & support">

        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <Input label="Company Name" value={settings.company}
            onChange={(v)=>handleChange("company", v)} />

          <Input label="Support Email" value={settings.supportEmail}
            onChange={(v)=>handleChange("supportEmail", v)} />
        </div>

        <Input label="Business Address" value={settings.address}
          onChange={(v)=>handleChange("address", v)} />

        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          <Input label="Tax ID / GSTIN" value={settings.gst}
            onChange={(v)=>handleChange("gst", v)} />

          <Input label="Base Currency" value={settings.currency}
            onChange={(v)=>handleChange("currency", v)} />
        </div>

        <SaveBtn onClick={save} />

      </Card>

      {/* ================= SECURITY ================= */}
      <Card title="Security & Privacy" subtitle="Manage account security">

        {/* PASSWORD */}
        <div className="flex justify-between items-center border p-3 rounded-lg">
          <div>
            <p className="font-medium">Password Management</p>
            <p className="text-xs text-gray-500">
              Change your password regularly
            </p>
          </div>

          <button className="px-3 py-1 border rounded text-sm">
            Change Password
          </button>
        </div>

        {/* 2FA */}
        <div className="flex justify-between items-center border p-3 rounded-lg mt-4">
          <div>
            <p className="font-medium">Two-Factor Authentication (2FA)</p>
            <p className="text-xs text-gray-500">
              Extra security for your account
            </p>
          </div>

          <Toggle
            value={settings.twoFA}
            onChange={(v)=>handleChange("twoFA", v)}
          />
        </div>

        {/* SESSIONS */}
        <div className="mt-4 space-y-3">

          <p className="font-medium text-sm">Active Sessions</p>

          <Session device="MacBook Pro - Chrome" location="Gurgaon" />
          <Session device="iPhone 13 - Safari" location="Delhi" />

        </div>

      </Card>

    </div>
  );
};

/* ================= COMPONENTS ================= */

const Card = ({ title, subtitle, children }) => (
  <div className="bg-white p-5 rounded-xl border space-y-4">
    <div>
      <h2 className="font-semibold">{title}</h2>
      <p className="text-xs text-gray-500">{subtitle}</p>
    </div>
    {children}
  </div>
);

const Input = ({ label, value, onChange }) => (
  <div>
    <label className="text-xs text-gray-500">{label}</label>
    <input
      value={value}
      onChange={(e)=>onChange(e.target.value)}
      className="w-full mt-1 px-3 py-2 border rounded-lg"
    />
  </div>
);

const SaveBtn = ({ onClick }) => (
  <div className="flex justify-end">
    <button
      onClick={onClick}
      className="px-4 py-2 bg-[#9BCBBF] text-white rounded-lg text-sm"
    >
      Save Changes
    </button>
  </div>
);

const Toggle = ({ value, onChange }) => (
  <button
    onClick={() => onChange(!value)}
    className={`w-10 h-5 rounded-full ${
      value ? "bg-green-500" : "bg-gray-300"
    } relative`}
  >
    <div
      className={`w-4 h-4 bg-white rounded-full absolute top-0.5 transition ${
        value ? "right-0.5" : "left-0.5"
      }`}
    />
  </button>
);

const Session = ({ device, location }) => (
  <div className="flex justify-between items-center border p-3 rounded-lg text-sm">

    <div>
      <p>{device}</p>
      <p className="text-xs text-gray-500">{location}</p>
    </div>

    <button className="text-red-500 text-xs">Revoke</button>

  </div>
);

export default SettingsPage;
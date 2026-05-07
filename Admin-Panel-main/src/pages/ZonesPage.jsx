import { useEffect, useState } from 'react';
import {
  createAdminZone,
  deleteAdminZone,
  fetchAdminZones,
  updateAdminZone,
} from '../services/adminApi';

const ZonesPage = () => {
  const [zones, setZones] = useState([]);
  const [summary, setSummary] = useState(null);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [showZoneModal, setShowZoneModal] = useState(false);
  const [editingZone, setEditingZone] = useState(null);
  const [zoneForm, setZoneForm] = useState({ name: '', is_active: true });

  const loadZones = async () => {
    try {
      setLoading(true);
      setError('');
      const data = await fetchAdminZones();
      setZones(data.zones || []);
      setSummary(data.summary || null);
    } catch (err) {
      setError(err?.response?.data?.message || 'Unable to load zones.');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadZones();
  }, []);

  const openAddModal = () => {
    setEditingZone(null);
    setZoneForm({ name: '', is_active: true });
    setError('');
    setSuccess('');
    setShowZoneModal(true);
  };

  const openEditModal = (zone) => {
    setEditingZone(zone);
    setZoneForm({ name: zone.name || '', is_active: !!zone.is_active });
    setError('');
    setSuccess('');
    setShowZoneModal(true);
  };

  const saveZone = async (event) => {
    event.preventDefault();

    try {
      setSaving(true);
      setError('');
      setSuccess('');

      const data = editingZone
        ? await updateAdminZone(editingZone.id, zoneForm)
        : await createAdminZone(zoneForm);

      setSuccess(data.message || 'Zone saved successfully.');
      setShowZoneModal(false);
      setEditingZone(null);
      setZoneForm({ name: '', is_active: true });
      await loadZones();
    } catch (err) {
      setError(err?.response?.data?.message || 'Unable to save zone.');
    } finally {
      setSaving(false);
    }
  };

  const handleDeleteZone = async (zone) => {
    if (!window.confirm(`Delete ${zone.name}? Cities in this zone will also be removed.`)) {
      return;
    }

    try {
      setError('');
      setSuccess('');
      const data = await deleteAdminZone(zone.id);
      setSuccess(data.message || 'Zone deleted successfully.');
      await loadZones();
    } catch (err) {
      setError(err?.response?.data?.message || 'Unable to delete zone.');
    }
  };

  if (loading) {
    return <div className="p-6">Loading zones...</div>;
  }

  return (
    <div className="p-6 bg-gray-50 min-h-screen">
      <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <Stat title="Total Zones" value={summary?.zones || 0} />
        <Stat title="Total Cities" value={summary?.cities || 0} />
        <Stat title="Total Vendors" value={summary?.vendors || 0} />
        <Stat title="Active Vendors" value={summary?.active_vendors || 0} />
      </div>

      <div className="flex justify-between mb-6">
        <div>
          <h1 className="text-xl font-semibold">Zone & Vendor Management</h1>
          <p className="text-gray-500 text-sm">Review service zones and assigned vendors</p>
        </div>

        <button
          onClick={openAddModal}
          className="px-4 py-2 bg-[#9BCBBF] text-white rounded-lg"
        >
          Add Zone
        </button>
      </div>

      {error ? (
        <div className="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
          {error}
        </div>
      ) : null}

      {success ? (
        <div className="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
          {success}
        </div>
      ) : null}

      <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
        {zones.length === 0 ? (
          <div className="bg-white p-6 rounded-xl border text-gray-500">No zones found.</div>
        ) : zones.map((zone) => (
          <div key={zone.id} className="bg-white p-5 rounded-xl border">
            <div className="flex justify-between items-start mb-4 gap-4">
              <div>
                <h2 className="font-semibold">{zone.name}</h2>
                <p className="text-xs text-gray-400">{zone.slug}</p>
                <p className="mt-1 text-xs text-gray-500">
                  {zone.cities_count} cities | {zone.vendors_count} vendors
                </p>
              </div>

              <div className="flex gap-2">
                <button onClick={() => openEditModal(zone)} className="text-sm text-blue-600">Edit</button>
                <button onClick={() => handleDeleteZone(zone)} className="text-sm text-red-500">Delete</button>
              </div>
            </div>

            {zone.vendors.length === 0 ? (
              <p className="text-sm text-gray-400">No vendors in this zone</p>
            ) : (
              <div className="space-y-2">
                {zone.vendors.map((vendor) => (
                  <div key={vendor.id} className="flex justify-between items-center border p-2 rounded gap-3">
                    <div>
                      <span className="text-sm font-medium">{vendor.name}</span>
                      <p className="text-xs text-gray-400">{vendor.email}</p>
                    </div>
                    <div className="flex items-center gap-2">
                      <span className={`text-xs px-2 py-1 rounded ${
                        vendor.status === 'active'
                          ? 'bg-green-100 text-green-700'
                          : 'bg-gray-200 text-gray-700'
                      }`}>
                        {vendor.status}
                      </span>
                      <span className={`text-xs px-2 py-1 rounded ${
                        vendor.is_online
                          ? 'bg-emerald-100 text-emerald-700'
                          : 'bg-slate-100 text-slate-600'
                      }`}>
                        {vendor.is_online ? 'online' : 'offline'}
                      </span>
                    </div>
                  </div>
                ))}
              </div>
            )}
          </div>
        ))}
      </div>

      {showZoneModal ? (
        <div className="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
          <form onSubmit={saveZone} className="bg-white p-6 rounded-xl w-full max-w-md space-y-4">
            <h2 className="font-semibold">{editingZone ? 'Edit Zone' : 'Add Zone'}</h2>
            <div>
              <label className="text-sm">Zone name</label>
              <input
                value={zoneForm.name}
                onChange={(event) => setZoneForm((prev) => ({ ...prev, name: event.target.value }))}
                className="w-full border px-3 py-2 rounded"
                required
              />
            </div>
            <label className="flex items-center gap-2 text-sm">
              <input
                type="checkbox"
                checked={zoneForm.is_active}
                onChange={(event) => setZoneForm((prev) => ({ ...prev, is_active: event.target.checked }))}
              />
              Active
            </label>
            <div className="flex justify-end gap-2">
              <button type="button" onClick={() => setShowZoneModal(false)} className="px-4 py-2 border rounded">Cancel</button>
              <button disabled={saving} className="px-4 py-2 bg-[#9BCBBF] text-white rounded disabled:opacity-60">
                {saving ? 'Saving...' : 'Save'}
              </button>
            </div>
          </form>
        </div>
      ) : null}
    </div>
  );
};

const Stat = ({ title, value }) => (
  <div className="bg-white p-4 rounded-xl border">
    <p className="text-gray-500 text-sm">{title}</p>
    <h2 className="text-xl font-semibold">{value}</h2>
  </div>
);

export default ZonesPage;

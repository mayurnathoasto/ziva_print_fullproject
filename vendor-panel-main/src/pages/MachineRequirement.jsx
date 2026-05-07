import { useEffect, useMemo, useState } from 'react'
import VendorAppLayout from '../components/VendorAppLayout'
import {
  createVendorMachine,
  deleteVendorMachine,
  fetchVendorMachines,
  toggleVendorMachineStatus,
  updateVendorMachine,
} from '../services/vendorMachines'

const emptyForm = {
  name: '',
  type: 'Printer',
  capacity_per_day: '',
  status: 'active',
  notes: '',
}

function MachineRequirement() {
  const [machines, setMachines] = useState([])
  const [summary, setSummary] = useState(null)
  const [loading, setLoading] = useState(true)
  const [saving, setSaving] = useState(false)
  const [actionLoadingId, setActionLoadingId] = useState(null)
  const [error, setError] = useState('')
  const [success, setSuccess] = useState('')
  const [showModal, setShowModal] = useState(false)
  const [editingMachine, setEditingMachine] = useState(null)
  const [form, setForm] = useState(emptyForm)

  const loadMachines = async () => {
    try {
      setLoading(true)
      setError('')
      const data = await fetchVendorMachines()
      setMachines(data.machines || [])
      setSummary(data.summary || null)
    } catch (err) {
      setError(err.message || 'Unable to load machines.')
    } finally {
      setLoading(false)
    }
  }

  useEffect(() => {
    loadMachines()
  }, [])

  const machineTypes = useMemo(() => {
    const existingTypes = machines.map((machine) => machine.type).filter(Boolean)
    return Array.from(new Set(['Printer', 'Cutter', 'Laminator', 'Binding', ...existingTypes]))
  }, [machines])

  const openCreateModal = () => {
    setEditingMachine(null)
    setForm(emptyForm)
    setError('')
    setSuccess('')
    setShowModal(true)
  }

  const openEditModal = (machine) => {
    setEditingMachine(machine)
    setForm({
      name: machine.name || '',
      type: machine.type || 'Printer',
      capacity_per_day: machine.capacity_per_day ?? '',
      status: machine.status || 'active',
      notes: machine.notes || '',
    })
    setError('')
    setSuccess('')
    setShowModal(true)
  }

  const closeModal = () => {
    setShowModal(false)
    setEditingMachine(null)
    setForm(emptyForm)
  }

  const updateField = (field, value) => {
    setForm((prev) => ({
      ...prev,
      [field]: value,
    }))
  }

  const handleSubmit = async (event) => {
    event.preventDefault()

    const payload = {
      name: form.name.trim(),
      type: form.type.trim(),
      capacity_per_day: Number(form.capacity_per_day || 0),
      status: form.status,
      notes: form.notes.trim() || null,
    }

    if (!payload.name || !payload.type) {
      setError('Machine name and type are required.')
      return
    }

    try {
      setSaving(true)
      setError('')
      setSuccess('')

      const data = editingMachine
        ? await updateVendorMachine(editingMachine.id, payload)
        : await createVendorMachine(payload)

      setSuccess(data.message || 'Machine saved successfully.')
      closeModal()
      await loadMachines()
    } catch (err) {
      setError(err.message || 'Unable to save machine.')
    } finally {
      setSaving(false)
    }
  }

  const handleToggleStatus = async (machineId) => {
    try {
      setActionLoadingId(machineId)
      setError('')
      setSuccess('')
      const data = await toggleVendorMachineStatus(machineId)
      setSuccess(data.message || 'Machine status updated.')
      await loadMachines()
    } catch (err) {
      setError(err.message || 'Unable to update machine status.')
    } finally {
      setActionLoadingId(null)
    }
  }

  const handleDelete = async (machineId) => {
    if (!window.confirm('Delete this machine?')) {
      return
    }

    try {
      setActionLoadingId(machineId)
      setError('')
      setSuccess('')
      const data = await deleteVendorMachine(machineId)
      setSuccess(data.message || 'Machine deleted successfully.')
      await loadMachines()
    } catch (err) {
      setError(err.message || 'Unable to delete machine.')
    } finally {
      setActionLoadingId(null)
    }
  }

  return (
    <VendorAppLayout
      title="Machine Requirement"
      subtitle="Manage machines and production capacity."
    >
      <div className="mb-6 grid gap-4 md:grid-cols-4">
        <div className="rounded-2xl border border-[#E2E8F0] bg-white p-4 shadow-sm">
          <p className="text-xs font-semibold uppercase text-[#64748B]">Machines</p>
          <p className="mt-2 text-2xl font-bold text-[#334155]">{summary?.total || 0}</p>
        </div>
        <div className="rounded-2xl border border-[#E2E8F0] bg-white p-4 shadow-sm">
          <p className="text-xs font-semibold uppercase text-[#64748B]">Active</p>
          <p className="mt-2 text-2xl font-bold text-emerald-600">{summary?.active || 0}</p>
        </div>
        <div className="rounded-2xl border border-[#E2E8F0] bg-white p-4 shadow-sm">
          <p className="text-xs font-semibold uppercase text-[#64748B]">Inactive</p>
          <p className="mt-2 text-2xl font-bold text-[#64748B]">{summary?.inactive || 0}</p>
        </div>
        <div className="rounded-2xl border border-[#E2E8F0] bg-white p-4 shadow-sm">
          <p className="text-xs font-semibold uppercase text-[#64748B]">Daily Capacity</p>
          <p className="mt-2 text-2xl font-bold text-[#334155]">{summary?.capacity_per_day || 0}</p>
        </div>
      </div>

      <div className="mb-4 flex justify-end">
        <button
          type="button"
          onClick={openCreateModal}
          className="rounded-xl bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white hover:opacity-95"
        >
          Add Machine
        </button>
      </div>

      {error ? (
        <div className="mb-4 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
          {error}
        </div>
      ) : null}

      {success ? (
        <div className="mb-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-700">
          {success}
        </div>
      ) : null}

      <div className="overflow-hidden rounded-2xl border border-[#E2E8F0] bg-white shadow-sm">
        <div className="overflow-x-auto">
          <table className="w-full text-sm">
            <thead className="border-b border-[#E2E8F0] bg-[#F8FAFC] text-xs uppercase text-[#64748B]">
              <tr>
                <th className="p-4 text-left">Machine</th>
                <th className="p-4 text-left">Type</th>
                <th className="p-4 text-left">Capacity</th>
                <th className="p-4 text-left">Status</th>
                <th className="p-4 text-right">Actions</th>
              </tr>
            </thead>

            <tbody>
              {loading ? (
                <tr>
                  <td colSpan={5} className="p-6 text-center text-[#64748B]">
                    Loading machines...
                  </td>
                </tr>
              ) : null}

              {!loading && machines.length === 0 ? (
                <tr>
                  <td colSpan={5} className="p-8 text-center text-[#64748B]">
                    No machines added yet.
                  </td>
                </tr>
              ) : null}

              {!loading && machines.map((machine) => (
                <tr key={machine.id} className="border-b border-[#E2E8F0] last:border-b-0">
                  <td className="p-4">
                    <div className="font-semibold text-[#334155]">{machine.name}</div>
                    {machine.notes ? (
                      <div className="mt-1 max-w-md text-xs text-[#64748B]">{machine.notes}</div>
                    ) : null}
                  </td>
                  <td className="p-4 text-[#475569]">{machine.type}</td>
                  <td className="p-4 text-[#475569]">{machine.capacity_per_day} jobs/day</td>
                  <td className="p-4">
                    <span className={`rounded-full px-3 py-1 text-xs font-semibold ${
                      machine.status === 'active'
                        ? 'bg-emerald-100 text-emerald-700'
                        : 'bg-slate-100 text-slate-600'
                    }`}>
                      {machine.status}
                    </span>
                  </td>
                  <td className="p-4">
                    <div className="flex flex-wrap justify-end gap-2">
                      <button
                        type="button"
                        onClick={() => openEditModal(machine)}
                        className="rounded-lg border border-[#CBD5E1] px-3 py-2 font-semibold text-[#334155]"
                      >
                        Edit
                      </button>
                      <button
                        type="button"
                        onClick={() => handleToggleStatus(machine.id)}
                        disabled={actionLoadingId === machine.id}
                        className="rounded-lg border border-[#CBD5E1] px-3 py-2 font-semibold text-[#334155] disabled:opacity-60"
                      >
                        Toggle
                      </button>
                      <button
                        type="button"
                        onClick={() => handleDelete(machine.id)}
                        disabled={actionLoadingId === machine.id}
                        className="rounded-lg bg-[#DC2626] px-3 py-2 font-semibold text-white disabled:opacity-60"
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {showModal ? (
        <div className="fixed inset-0 z-[60] flex items-center justify-center bg-black/40 p-4">
          <form
            onSubmit={handleSubmit}
            className="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl"
          >
            <div className="mb-5">
              <h2 className="text-lg font-semibold text-[#334155]">
                {editingMachine ? 'Edit Machine' : 'Add Machine'}
              </h2>
              <p className="mt-1 text-sm text-[#64748B]">
                Keep machine capacity current for production planning.
              </p>
            </div>

            <div className="space-y-4">
              <div>
                <label className="mb-2 block text-sm font-medium text-[#334155]">
                  Machine Name
                </label>
                <input
                  value={form.name}
                  onChange={(e) => updateField('name', e.target.value)}
                  className="w-full rounded-xl border border-[#CBD5E1] px-4 py-3 text-sm focus:outline-none focus:border-[#9BCBBF]"
                  required
                />
              </div>

              <div className="grid gap-4 md:grid-cols-2">
                <div>
                  <label className="mb-2 block text-sm font-medium text-[#334155]">
                    Type
                  </label>
                  <select
                    value={form.type}
                    onChange={(e) => updateField('type', e.target.value)}
                    className="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm focus:outline-none focus:border-[#9BCBBF]"
                  >
                    {machineTypes.map((type) => (
                      <option key={type} value={type}>{type}</option>
                    ))}
                  </select>
                </div>

                <div>
                  <label className="mb-2 block text-sm font-medium text-[#334155]">
                    Capacity / Day
                  </label>
                  <input
                    type="number"
                    min="0"
                    value={form.capacity_per_day}
                    onChange={(e) => updateField('capacity_per_day', e.target.value)}
                    className="w-full rounded-xl border border-[#CBD5E1] px-4 py-3 text-sm focus:outline-none focus:border-[#9BCBBF]"
                    required
                  />
                </div>
              </div>

              <div>
                <label className="mb-2 block text-sm font-medium text-[#334155]">
                  Status
                </label>
                <select
                  value={form.status}
                  onChange={(e) => updateField('status', e.target.value)}
                  className="w-full rounded-xl border border-[#CBD5E1] bg-white px-4 py-3 text-sm focus:outline-none focus:border-[#9BCBBF]"
                >
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                </select>
              </div>

              <div>
                <label className="mb-2 block text-sm font-medium text-[#334155]">
                  Notes
                </label>
                <textarea
                  rows={3}
                  value={form.notes}
                  onChange={(e) => updateField('notes', e.target.value)}
                  className="w-full rounded-xl border border-[#CBD5E1] px-4 py-3 text-sm focus:outline-none focus:border-[#9BCBBF]"
                />
              </div>
            </div>

            <div className="mt-6 flex justify-end gap-3">
              <button
                type="button"
                onClick={closeModal}
                className="rounded-xl border border-[#CBD5E1] px-4 py-2 text-sm font-semibold text-[#334155]"
              >
                Cancel
              </button>
              <button
                type="submit"
                disabled={saving}
                className="rounded-xl bg-[#0F766E] px-4 py-2 text-sm font-semibold text-white disabled:opacity-60"
              >
                {saving ? 'Saving...' : 'Save Machine'}
              </button>
            </div>
          </form>
        </div>
      ) : null}
    </VendorAppLayout>
  )
}

export default MachineRequirement

import { apiRequest } from './api'

export async function fetchVendorMachines() {
  return apiRequest('/vendor/machines')
}

export async function createVendorMachine(payload) {
  return apiRequest('/vendor/machines', {
    method: 'POST',
    body: JSON.stringify(payload),
  })
}

export async function updateVendorMachine(machineId, payload) {
  return apiRequest(`/vendor/machines/${machineId}`, {
    method: 'PUT',
    body: JSON.stringify(payload),
  })
}

export async function toggleVendorMachineStatus(machineId) {
  return apiRequest(`/vendor/machines/${machineId}/toggle-status`, {
    method: 'POST',
  })
}

export async function deleteVendorMachine(machineId) {
  return apiRequest(`/vendor/machines/${machineId}`, {
    method: 'DELETE',
  })
}

import api from './api';

export async function fetchAdminDashboard(period = 'week') {
  const res = await api.get('/admin/dashboard', {
    params: { period },
  });
  return res.data;
}

export async function fetchAdminOrders(params = {}) {
  const res = await api.get('/admin/orders', { params });
  return res.data;
}

export async function fetchAdminProducts(params = {}) {
  const res = await api.get('/admin/products', { params });
  return res.data;
}

export async function createAdminProduct(payload) {
  const config = payload instanceof FormData ? { headers: { 'Content-Type': 'multipart/form-data' } } : {};
  const res = await api.post('/admin/products', payload, config);
  return res.data;
}

export async function updateAdminProduct(productId, payload) {
  // If payload is FormData, we need to send as POST with _method=PUT 
  // because Laravel doesn't parse files on PUT requests.
  if (payload instanceof FormData) {
    payload.append('_method', 'PUT');
    const res = await api.post(`/admin/products/${productId}`, payload, {
      headers: { 'Content-Type': 'multipart/form-data' }
    });
    return res.data;
  }
  const res = await api.put(`/admin/products/${productId}`, payload);
  return res.data;
}

export async function toggleAdminProductStatus(productId) {
  const res = await api.post(`/admin/products/${productId}/toggle-status`);
  return res.data;
}

export async function deleteAdminProduct(productId) {
  const res = await api.delete(`/admin/products/${productId}`);
  return res.data;
}

export async function fetchAdminZones() {
  const res = await api.get('/admin/zones');
  return res.data;
}

export async function createAdminZone(payload) {
  const res = await api.post('/admin/zones', payload);
  return res.data;
}

export async function updateAdminZone(zoneId, payload) {
  const res = await api.put(`/admin/zones/${zoneId}`, payload);
  return res.data;
}

export async function deleteAdminZone(zoneId) {
  const res = await api.delete(`/admin/zones/${zoneId}`);
  return res.data;
}

import { useEffect, useMemo, useState } from 'react';
import {
  createAdminProduct,
  deleteAdminProduct,
  fetchAdminProducts,
  toggleAdminProductStatus,
  updateAdminProduct,
} from '../services/adminApi';

const emptyForm = {
  name: '',
  category_id: '',
  short_description: '',
  description: '',
  base_price: '',
  starting_price: '',
  status: 'active',
  requires_design_upload: false,
  is_featured: false,
  is_trending: false,
  sort_order: 0,
  image: null,
};

const ProductsPage = () => {
  const [products, setProducts] = useState([]);
  const [categories, setCategories] = useState([]);
  const [search, setSearch] = useState('');
  const [statusFilter, setStatusFilter] = useState('all');
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);
  const [actionLoadingId, setActionLoadingId] = useState(null);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState('');
  const [showModal, setShowModal] = useState(false);
  const [editProduct, setEditProduct] = useState(null);
  const [form, setForm] = useState(emptyForm);

  const loadProducts = async () => {
    try {
      setLoading(true);
      setError('');
      const data = await fetchAdminProducts({ per_page: 100 });
      setProducts(data.data || []);
      setCategories(data.categories || []);
    } catch (err) {
      setError(err?.response?.data?.message || 'Unable to load products.');
    } finally {
      setLoading(false);
    }
  };

  useEffect(() => {
    loadProducts();
  }, []);

  const filteredProducts = useMemo(() => {
    let data = [...products];

    if (statusFilter !== 'all') {
      data = data.filter((product) => product.status === statusFilter);
    }

    if (search.trim()) {
      const query = search.toLowerCase();
      data = data.filter((product) => (
        (product.name || '').toLowerCase().includes(query) ||
        (product.category || '').toLowerCase().includes(query)
      ));
    }

    return data;
  }, [products, search, statusFilter]);

  const statusCount = (status) => {
    if (status === 'all') return products.length;
    return products.filter((product) => product.status === status).length;
  };

  const openAddModal = () => {
    setEditProduct(null);
    setForm({
      ...emptyForm,
      category_id: categories[0]?.id || '',
    });
    setError('');
    setSuccess('');
    setShowModal(true);
  };

  const openEditModal = (product) => {
    setEditProduct(product);
    setForm({
      name: product.name || '',
      category_id: product.category_id || '',
      short_description: product.short_description || '',
      description: product.description || '',
      base_price: product.base_price ?? '',
      starting_price: product.starting_price ?? '',
      status: product.status || 'active',
      requires_design_upload: !!product.requires_design_upload,
      is_featured: !!product.is_featured,
      is_trending: !!product.is_trending,
      sort_order: product.sort_order || 0,
      image: null, // Keep null by default when editing, so we don't clear unless they upload a new one
    });
    setError('');
    setSuccess('');
    setShowModal(true);
  };

  const updateField = (field, value) => {
    setForm((prev) => ({
      ...prev,
      [field]: value,
    }));
  };

  const handleSubmit = async (event) => {
    event.preventDefault();

    if (!form.category_id) {
      setError('Please select a category before saving product.');
      return;
    }

    const formData = new FormData();
    formData.append('name', form.name);
    formData.append('category_id', Number(form.category_id));
    formData.append('short_description', form.short_description || '');
    formData.append('description', form.description || '');
    formData.append('base_price', Number(form.base_price || 0));
    formData.append('starting_price', Number(form.starting_price || 0));
    formData.append('status', form.status);
    formData.append('requires_design_upload', form.requires_design_upload ? 1 : 0);
    formData.append('is_featured', form.is_featured ? 1 : 0);
    formData.append('is_trending', form.is_trending ? 1 : 0);
    formData.append('sort_order', Number(form.sort_order || 0));

    if (form.image) {
      formData.append('image', form.image);
    }

    try {
      setSaving(true);
      setError('');
      setSuccess('');

      const data = editProduct
        ? await updateAdminProduct(editProduct.id, formData)
        : await createAdminProduct(formData);

      setSuccess(data.message || 'Product saved successfully.');
      setShowModal(false);
      setEditProduct(null);
      setForm(emptyForm);
      await loadProducts();
    } catch (err) {
      setError(err?.response?.data?.message || 'Unable to save product.');
    } finally {
      setSaving(false);
    }
  };

  const toggleStatus = async (productId) => {
    try {
      setActionLoadingId(productId);
      setError('');
      setSuccess('');
      const data = await toggleAdminProductStatus(productId);
      setSuccess(data.message || 'Product status updated.');
      await loadProducts();
    } catch (err) {
      setError(err?.response?.data?.message || 'Unable to update product status.');
    } finally {
      setActionLoadingId(null);
    }
  };

  const handleDelete = async (productId) => {
    if (!window.confirm('Delete this product?')) return;

    try {
      setActionLoadingId(productId);
      setError('');
      setSuccess('');
      const data = await deleteAdminProduct(productId);
      setSuccess(data.message || 'Product deleted successfully.');
      await loadProducts();
    } catch (err) {
      setError(err?.response?.data?.message || 'Unable to delete product.');
    } finally {
      setActionLoadingId(null);
    }
  };

  if (loading) {
    return <div className="p-6">Loading products...</div>;
  }

  return (
    <div className="p-6 bg-gray-50 min-h-screen">
      <div className="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <Stat title="Total" value={products.length} />
        <Stat title="Active" value={statusCount('active')} />
        <Stat title="Inactive" value={statusCount('inactive')} />
        <Stat title="Categories" value={categories.length} />
      </div>

      <div className="flex justify-between mb-6 gap-4">
        <div>
          <h1 className="text-xl font-semibold">Products</h1>
          <p className="text-gray-500 text-sm">Manage catalog products from database</p>
        </div>

        <div className="flex gap-3">
          <input
            type="text"
            placeholder="Search..."
            className="px-3 py-2 border rounded-lg text-sm"
            value={search}
            onChange={(event) => setSearch(event.target.value)}
          />

          <button
            onClick={openAddModal}
            className="px-4 py-2 bg-[#9BCBBF] text-white rounded-lg"
          >
            Add Product
          </button>
        </div>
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

      <div className="flex gap-4 mb-4">
        {['all', 'active', 'inactive'].map((status) => (
          <button
            key={status}
            onClick={() => setStatusFilter(status)}
            className={`px-3 py-1 rounded capitalize ${
              statusFilter === status ? 'bg-[#9BCBBF] text-white' : 'bg-white border'
            }`}
          >
            {status} ({statusCount(status)})
          </button>
        ))}
      </div>

      <div className="bg-white rounded-xl border overflow-hidden">
        {filteredProducts.length === 0 ? (
          <div className="p-6 text-center text-gray-500">No products found</div>
        ) : (
          <table className="w-full text-sm">
            <thead className="border-b text-gray-500 bg-gray-50">
              <tr>
                <th className="p-4 text-left">Product</th>
                <th className="p-4 text-left">Category</th>
                <th className="p-4 text-left">Starting Price</th>
                <th className="p-4 text-left">Base Price</th>
                <th className="p-4 text-left">Status</th>
                <th className="p-4 text-right">Actions</th>
              </tr>
            </thead>

            <tbody>
              {filteredProducts.map((product) => (
                <tr key={product.id} className="border-b hover:bg-gray-50">
                  <td className="p-4">
                    <div className="flex items-center gap-3">
                      {product.image_url ? (
                        <img src={product.image_url} alt={product.name} className="w-10 h-10 object-cover rounded bg-gray-100" />
                      ) : (
                        <div className="w-10 h-10 bg-gray-100 rounded flex items-center justify-center text-xs text-gray-400">No Img</div>
                      )}
                      <div>
                        <div className="font-medium">{product.name}</div>
                        <div className="text-xs text-gray-400">{product.slug}</div>
                      </div>
                    </div>
                  </td>
                  <td className="p-4">{product.category || '-'}</td>
                  <td className="p-4">Rs {Number(product.starting_price || 0).toFixed(2)}</td>
                  <td className="p-4">Rs {Number(product.base_price || 0).toFixed(2)}</td>
                  <td className="p-4">
                    <span className={`px-2 py-1 text-xs rounded-full ${
                      product.status === 'active'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-gray-200 text-gray-700'
                    }`}>
                      {product.status}
                    </span>
                  </td>
                  <td className="p-4">
                    <div className="flex gap-2 justify-end">
                      <button className="px-2 py-1 bg-gray-100 rounded" onClick={() => openEditModal(product)}>Edit</button>
                      <button
                        className="px-2 py-1 bg-blue-100 text-blue-600 rounded disabled:opacity-60"
                        onClick={() => toggleStatus(product.id)}
                        disabled={actionLoadingId === product.id}
                      >
                        Toggle
                      </button>
                      <button
                        className="px-2 py-1 bg-red-100 text-red-600 rounded disabled:opacity-60"
                        onClick={() => handleDelete(product.id)}
                        disabled={actionLoadingId === product.id}
                      >
                        Delete
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        )}
      </div>

      {showModal ? (
        <div className="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
          <form onSubmit={handleSubmit} className="bg-white p-6 rounded-xl w-full max-w-2xl space-y-4">
            <h2 className="text-lg font-semibold">{editProduct ? 'Edit Product' : 'Add Product'}</h2>

            <div className="grid md:grid-cols-2 gap-4">
              <Input label="Name" value={form.name} onChange={(value) => updateField('name', value)} required />
              <div>
                <label className="text-sm">Category</label>
                <select
                  value={form.category_id}
                  onChange={(event) => updateField('category_id', event.target.value)}
                  className="w-full border px-3 py-2 rounded"
                  required
                >
                  <option value="">Select category</option>
                  {categories.map((category) => (
                    <option key={category.id} value={category.id}>{category.name}</option>
                  ))}
                </select>
              </div>
              <Input label="Starting Price" type="number" value={form.starting_price} onChange={(value) => updateField('starting_price', value)} required />
              <Input label="Base Price" type="number" value={form.base_price} onChange={(value) => updateField('base_price', value)} required />
              
              <div>
                <label className="text-sm">Product Image</label>
                <input
                  type="file"
                  accept="image/*"
                  onChange={(event) => updateField('image', event.target.files[0])}
                  className="w-full border px-3 py-2 rounded text-sm bg-white"
                />
                {editProduct?.image_url && !form.image && (
                  <div className="mt-2 flex items-center gap-2">
                    <img src={editProduct.image_url} alt="Current" className="w-12 h-12 object-cover rounded" />
                    <span className="text-xs text-gray-500">Current Image</span>
                  </div>
                )}
              </div>
            </div>

            <Input label="Short Description" value={form.short_description} onChange={(value) => updateField('short_description', value)} />
            <div>
              <label className="text-sm">Description</label>
              <textarea
                value={form.description}
                onChange={(event) => updateField('description', event.target.value)}
                className="w-full border px-3 py-2 rounded"
                rows={3}
              />
            </div>

            <div className="grid md:grid-cols-4 gap-3">
              <label className="flex items-center gap-2 text-sm">
                <input type="checkbox" checked={form.requires_design_upload} onChange={(event) => updateField('requires_design_upload', event.target.checked)} />
                Design Upload
              </label>
              <label className="flex items-center gap-2 text-sm">
                <input type="checkbox" checked={form.is_featured} onChange={(event) => updateField('is_featured', event.target.checked)} />
                Featured
              </label>
              <label className="flex items-center gap-2 text-sm">
                <input type="checkbox" checked={form.is_trending} onChange={(event) => updateField('is_trending', event.target.checked)} />
                Trending
              </label>
              <select
                value={form.status}
                onChange={(event) => updateField('status', event.target.value)}
                className="border px-3 py-2 rounded text-sm"
              >
                <option value="active">Active</option>
                <option value="inactive">Inactive</option>
              </select>
            </div>

            <div className="flex justify-end gap-2">
              <button type="button" onClick={() => setShowModal(false)} className="px-4 py-2 border rounded">Cancel</button>
              <button disabled={saving} className="bg-[#9BCBBF] text-white px-4 py-2 rounded disabled:opacity-60">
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

const Input = ({ label, value, onChange, type = 'text', required = false }) => (
  <div>
    <label className="text-sm">{label}</label>
    <input
      type={type}
      value={value}
      onChange={(event) => onChange(event.target.value)}
      className="w-full border px-3 py-2 rounded"
      required={required}
    />
  </div>
);

export default ProductsPage;

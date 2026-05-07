import { useEffect, useMemo, useState } from "react";

/* ================= DUMMY STAFF ================= */
const dummyStaff = [
  {
    id: 1,
    name: "Akash Tripathi",
    email: "akash@zivaprint.com",
    role: "Admin",
    status: "active",
    salary: 50000,
    weekoff: "Sunday",
    address: "Delhi",
  },
  {
    id: 2,
    name: "Rohit Sharma",
    email: "rohit@zivaprint.com",
    role: "Manager",
    status: "active",
    salary: 35000,
    weekoff: "Saturday",
    address: "Mumbai",
  },
];

const StaffPage = () => {
  const [staff, setStaff] = useState([]);
  const [search, setSearch] = useState("");

  const [showModal, setShowModal] = useState(false);
  const [editUser, setEditUser] = useState(null);

  const [form, setForm] = useState({
    name: "",
    email: "",
    role: "Staff",
    status: "active",
    salary: "",
    weekoff: "",
    address: "",
    password: "",
    confirmPassword: "",
  });

  const [errors, setErrors] = useState({});

  useEffect(() => {
    setStaff(dummyStaff);
  }, []);

  /* ================= FILTER ================= */
  const filteredStaff = useMemo(() => {
    return staff.filter(u =>
      u.name.toLowerCase().includes(search.toLowerCase())
    );
  }, [staff, search]);

  /* ================= ACTIONS ================= */

  const openAdd = () => {
    setEditUser(null);
    setForm({
      name: "",
      email: "",
      role: "Staff",
      status: "active",
      salary: "",
      weekoff: "",
      address: "",
      password: "",
      confirmPassword: "",
    });
    setShowModal(true);
  };

  const openEdit = (user) => {
    setEditUser(user);
    setForm({ ...user, password: "", confirmPassword: "" });
    setShowModal(true);
  };

  const handleDelete = (id) => {
    if (!window.confirm("Delete this user?")) return;
    setStaff(prev => prev.filter(u => u.id !== id));
  };

  const toggleStatus = (id) => {
    setStaff(prev =>
      prev.map(u =>
        u.id === id
          ? { ...u, status: u.status === "active" ? "inactive" : "active" }
          : u
      )
    );
  };

  /* ================= SUBMIT ================= */

  const handleSubmit = (e) => {
    e.preventDefault();

    let newErrors = {};
    if (!form.name) newErrors.name = "Name required";
    if (!form.email) newErrors.email = "Email required";
    if (!form.salary) newErrors.salary = "Salary required";
    if (!form.weekoff) newErrors.weekoff = "Weekoff required";
    if (!form.address) newErrors.address = "Address required";

    if (!editUser && !form.password) {
      newErrors.password = "Password required";
    }

    if (form.password !== form.confirmPassword) {
      newErrors.confirmPassword = "Passwords do not match";
    }

    setErrors(newErrors);
    if (Object.keys(newErrors).length) return;

    const newUser = {
      id: editUser ? editUser.id : Date.now(),
      name: form.name,
      email: form.email,
      role: form.role,
      status: form.status,
      salary: form.salary,
      weekoff: form.weekoff,
      address: form.address,
    };

    if (editUser) {
      setStaff(prev =>
        prev.map(u => (u.id === editUser.id ? newUser : u))
      );
    } else {
      setStaff(prev => [...prev, newUser]);
    }

    setShowModal(false);
  };

  /* ================= STATS ================= */

  const total = staff.length;
  const active = staff.filter(u => u.status === "active").length;

  /* ================= UI ================= */

  return (
    <div className="p-6 bg-gray-50 min-h-screen">

      {/* STATS */}
      <div className="grid grid-cols-2 gap-4 mb-6">
        <Stat title="Total Staff" value={total} />
        <Stat title="Active Staff" value={active} />
      </div>

      {/* HEADER */}
      <div className="flex justify-between mb-6">
        <h1 className="text-xl font-semibold">Staff Management</h1>

        <div className="flex gap-3">
          <input
            placeholder="Search..."
            className="px-3 py-2 border rounded"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
          />

          <button
            onClick={openAdd}
            className="bg-[#9BCBBF] text-white px-4 py-2 rounded"
          >
            + Add Staff
          </button>
        </div>
      </div>

      {/* TABLE */}
      <div className="bg-white rounded-xl border overflow-hidden">
        <table className="w-full text-sm">

          <thead className="border-b">
            <tr>
              <th className="p-4 text-left">Name</th>
              <th>Email</th>
              <th>Salary</th>
              <th>Weekoff</th>
              <th>Status</th>
              <th className="text-right">Actions</th>
            </tr>
          </thead>

          <tbody>
            {filteredStaff.map(u => (
              <tr key={u.id} className="border-b">

                <td className="p-4">{u.name}</td>
                <td>{u.email}</td>
                <td>₹{u.salary}</td>
                <td>{u.weekoff}</td>

                <td>
                  <span className={`px-2 py-1 text-xs rounded ${
                    u.status === "active"
                      ? "bg-green-100 text-green-700"
                      : "bg-gray-200"
                  }`}>
                    {u.status}
                  </span>
                </td>

                <td className="flex gap-2 justify-end p-4">
                  <button onClick={() => openEdit(u)}>Edit</button>
                  <button onClick={() => toggleStatus(u.id)}>Toggle</button>
                  <button onClick={() => handleDelete(u.id)}>Delete</button>
                </td>

              </tr>
            ))}
          </tbody>

        </table>
      </div>

      {/* MODAL */}
      {showModal && (
        <div className="fixed inset-0 bg-black/40 flex items-center justify-center">

          <form onSubmit={handleSubmit} className="bg-white p-6 rounded-xl w-[400px] space-y-3">

            <h2 className="font-semibold">
              {editUser ? "Edit Staff" : "Add Staff"}
            </h2>

            <Input label="Name" value={form.name} onChange={v=>setForm({...form,name:v})} error={errors.name}/>
            <Input label="Email" value={form.email} onChange={v=>setForm({...form,email:v})} error={errors.email}/>
            <Input label="Salary" value={form.salary} onChange={v=>setForm({...form,salary:v})} error={errors.salary}/>
            <Input label="Weekoff" value={form.weekoff} onChange={v=>setForm({...form,weekoff:v})} error={errors.weekoff}/>
            <Input label="Address" value={form.address} onChange={v=>setForm({...form,address:v})} error={errors.address}/>

            <Input type="password" label="Password" value={form.password}
              onChange={v=>setForm({...form,password:v})} error={errors.password}/>

            <Input type="password" label="Confirm Password" value={form.confirmPassword}
              onChange={v=>setForm({...form,confirmPassword:v})} error={errors.confirmPassword}/>

            <div className="flex justify-end gap-2">
              <button type="button" onClick={()=>setShowModal(false)}>Cancel</button>
              <button className="bg-[#9BCBBF] text-white px-4 py-1 rounded">Save</button>
            </div>

          </form>

        </div>
      )}

    </div>
  );
};

/* COMPONENTS */

const Stat = ({ title, value }) => (
  <div className="bg-white p-4 rounded-xl border">
    <p className="text-gray-500 text-sm">{title}</p>
    <h2 className="text-xl font-semibold">{value}</h2>
  </div>
);

const Input = ({ label, value, onChange, error, type="text" }) => (
  <div>
    <label className="text-sm">{label}</label>
    <input
      type={type}
      value={value}
      onChange={(e)=>onChange(e.target.value)}
      className="w-full border px-3 py-2 rounded"
    />
    {error && <p className="text-red-500 text-xs">{error}</p>}
  </div>
);

export default StaffPage;
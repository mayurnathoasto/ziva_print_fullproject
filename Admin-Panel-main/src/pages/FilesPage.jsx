import { useEffect, useMemo, useState } from "react";

/* ================= DUMMY FILES ================= */
const dummyFiles = [
  {
    id: 1,
    name: "banner.jpg",
    size: "1.2 MB",
    type: "image",
    url: "https://via.placeholder.com/100",
    folder: "Marketing",
  },
  {
    id: 2,
    name: "invoice.pdf",
    size: "800 KB",
    type: "document",
    url: "",
    folder: "Finance",
  },
];

const FilesPage = () => {
  const [files, setFiles] = useState([]);
  const [folders, setFolders] = useState(["All", "Marketing", "Finance"]);
  const [activeFolder, setActiveFolder] = useState("All");

  const [search, setSearch] = useState("");

  /* ================= LOAD ================= */
  useEffect(() => {
    setFiles(dummyFiles);
  }, []);

  /* ================= FILTER ================= */
  const filteredFiles = useMemo(() => {
    let data = [...files];

    if (activeFolder !== "All") {
      data = data.filter(f => f.folder === activeFolder);
    }

    if (search) {
      data = data.filter(f =>
        f.name.toLowerCase().includes(search.toLowerCase())
      );
    }

    return data;
  }, [files, activeFolder, search]);

  /* ================= DRAG & DROP ================= */

  const handleDrop = (e) => {
    e.preventDefault();
    const file = e.dataTransfer.files[0];
    if (!file) return;

    addFile(file);
  };

  const handleDragOver = (e) => {
    e.preventDefault();
  };

  const handleUpload = (e) => {
    const file = e.target.files[0];
    if (!file) return;

    addFile(file);
  };

  const addFile = (file) => {
    const preview = file.type.startsWith("image/")
      ? URL.createObjectURL(file)
      : "";

    const newFile = {
      id: Date.now(),
      name: file.name,
      size: (file.size / 1024 / 1024).toFixed(2) + " MB",
      type: file.type.startsWith("image/") ? "image" : "document",
      url: preview,
      folder: activeFolder === "All" ? "General" : activeFolder,
    };

    setFiles(prev => [...prev, newFile]);
  };

  /* ================= FOLDER ================= */

  const createFolder = () => {
    const name = prompt("Enter folder name");
    if (!name) return;

    setFolders(prev => [...prev, name]);
  };

  /* ================= DELETE ================= */

  const handleDelete = (id) => {
    if (!window.confirm("Delete file?")) return;
    setFiles(prev => prev.filter(f => f.id !== id));
  };

  /* ================= UI ================= */

  return (
    <div className="p-6 bg-gray-50 min-h-screen">

      {/* HEADER */}
      <div className="flex justify-between mb-6">

        <div>
          <h1 className="text-xl font-semibold">Files</h1>
          <p className="text-gray-500 text-sm">Manage your files</p>
        </div>

        <div className="flex gap-3">

          <input
            type="text"
            placeholder="Search..."
            className="px-3 py-2 border rounded-lg text-sm"
            value={search}
            onChange={(e) => setSearch(e.target.value)}
          />

          <button
            onClick={createFolder}
            className="px-4 py-2 border rounded-lg"
          >
            + Folder
          </button>

          <label className="px-4 py-2 bg-[#9BCBBF] text-white rounded-lg cursor-pointer">
            Upload
            <input type="file" hidden onChange={handleUpload} />
          </label>

        </div>
      </div>

      {/* FOLDERS */}
      <div className="flex gap-3 mb-4 flex-wrap">
        {folders.map(folder => (
          <button
            key={folder}
            onClick={() => setActiveFolder(folder)}
            className={`px-3 py-1 rounded ${
              activeFolder === folder
                ? "bg-[#9BCBBF] text-white"
                : "bg-white border"
            }`}
          >
            {folder}
          </button>
        ))}
      </div>

      {/* DRAG AREA */}
      <div
        onDrop={handleDrop}
        onDragOver={handleDragOver}
        className="border-2 border-dashed border-gray-300 rounded-xl p-10 text-center mb-6 bg-white"
      >
        <p className="text-gray-500">
          Drag & drop files here or click upload
        </p>
      </div>

      {/* FILE GRID */}
      {filteredFiles.length === 0 ? (
        <div className="bg-white p-10 text-center rounded-xl border text-gray-500">
          No files found
        </div>
      ) : (
        <div className="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">

          {filteredFiles.map(file => (
            <div
              key={file.id}
              className="bg-white p-3 rounded-xl border hover:shadow-sm"
            >

              <div className="h-20 flex items-center justify-center bg-gray-100 rounded mb-2">

                {file.type === "image" ? (
                  <img src={file.url} className="h-full object-cover" />
                ) : (
                  <span className="text-xs text-gray-500">DOC</span>
                )}

              </div>

              <p className="text-xs font-medium truncate">{file.name}</p>
              <p className="text-xs text-gray-400">{file.size}</p>

              <div className="flex justify-between mt-2 text-xs">
                <button className="text-blue-600">Download</button>
                <button
                  onClick={() => handleDelete(file.id)}
                  className="text-red-600"
                >
                  Delete
                </button>
              </div>

            </div>
          ))}

        </div>
      )}

    </div>
  );
};

export default FilesPage;
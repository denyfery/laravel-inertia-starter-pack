import React, { useState } from 'react';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout';
import { Head, useForm, router } from '@inertiajs/react';

export default function Index({ roles, permissions }) {
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [isEditMode, setIsEditMode] = useState(false);
    const [editingRole, setEditingRole] = useState(null);

    const { data, setData, post, put, processing, errors, reset } = useForm({
        name: '',
        permissions: [],
    });

    // Pemicu Modal Tambah
    const openAddModal = () => {
        reset();
        setIsEditMode(false);
        setEditingRole(null);
        setIsModalOpen(true);
    };

    // Pemicu Modal Edit (Mengisi checkbox sesuai permission yang sudah dimiliki role)
    const openEditModal = (role) => {
        reset();
        setIsEditMode(true);
        setEditingRole(role);
        
        // Ambil hanya nama-nama permission-nya saja untuk dimasukkan ke array state
        const currentPermissions = role.permissions.map(p => p.name);
        
        setData({
            name: role.name,
            permissions: currentPermissions,
        });
        setIsModalOpen(true);
    };

    const handleCheckboxChange = (permissionName) => {
        if (data.permissions.includes(permissionName)) {
            setData('permissions', data.permissions.filter(p => p !== permissionName));
        } else {
            setData('permissions', [...data.permissions, permissionName]);
        }
    };

    const handleSubmit = (e) => {
        e.preventDefault();
        
        if (isEditMode) {
            // Jika mode edit, kirim data via PUT ke route roles.update
            put(route('roles.update', editingRole.id), {
                onSuccess: () => {
                    setIsModalOpen(false);
                    reset();
                }
            });
        } else {
            // Jika mode tambah, kirim data via POST ke route roles.store
            post(route('roles.store'), {
                onSuccess: () => {
                    setIsModalOpen(false);
                    reset();
                }
            });
        }
    };

    const handleDelete = (id) => {
        if (confirm('Apakah Anda yakin ingin menghapus Role ini? Pengguna yang memiliki role ini akan kehilangan hak aksesnya!')) {
            router.delete(route('roles.destroy', id), {
                onSuccess: () => console.log('Role berhasil dihapus'),
                onError: (err) => {
                    // Menangkap pesan error proteksi dari Laravel backend
                    alert(err.error || 'Gagal menghapus role.');
                }
            });
        }
    };

    return (
        <AuthenticatedLayout
            header={<h2 className="text-xl font-semibold leading-tight text-gray-800">Role & Permission Management</h2>}
        >
            <Head title="Role Management" />

            <div className="py-12">
                <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                    <div className="flex justify-end mb-4">
                        <button
                            onClick={openAddModal}
                            className="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition"
                        >
                            + Buat Role Baru
                        </button>
                    </div>

                    <div className="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                        <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead className="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Nama Role</th>
                                    <th className="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Hak Akses (Permissions)</th>
                                    <th className="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase">Aksi</th>
                                </tr>
                            </thead>
                            <tbody className="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                {roles.map((role) => (
                                    <tr key={role.id}>
                                        <td className="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-white">
                                            {role.name}
                                        </td>
                                        <td className="px-6 py-4 text-sm text-gray-500 dark:text-gray-300">
                                            <div className="flex flex-wrap gap-2">
                                                {role.permissions.map((perm) => (
                                                    <span key={perm.id} className="px-2 py-1 bg-green-100 text-green-800 text-xs rounded-full dark:bg-green-900 dark:text-green-200">
                                                        {perm.name}
                                                    </span>
                                                ))}
                                                {role.permissions.length === 0 && (
                                                    <span className="text-gray-400 italic text-xs">Belum ada hak akses</span>
                                                )}
                                            </div>
                                        </td>
                                        {/* KOLOM AKSI EDIT */}
                                        <td className="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            {role.name !== 'Super Admin' ? (
                                                <div className="inline-flex items-center gap-3">
                                                    <button
                                                        onClick={() => openEditModal(role)}
                                                        className="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900"
                                                    >
                                                        Edit Akses
                                                    </button>
                                                    <button
                                                        onClick={() => handleDelete(role.id)}
                                                        className="text-red-600 dark:text-red-400 hover:text-red-900"
                                                    >
                                                        Hapus
                                                    </button>
                                                </div>
                                            ) : (
                                                <span className="text-gray-400 italic text-xs">All Access (Locked)</span>
                                            )}
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {/* MODAL GABUNGAN (TAMBAH / EDIT) */}
            {isModalOpen && (
                <div className="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
                    <div className="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-md w-full shadow-xl">
                        <h3 className="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                             {isEditMode ? `Kelola Akses: ${editingRole?.name}` : 'Buat Role Baru'}
                        </h3>
                        <form onSubmit={handleSubmit}>
                            {/* Input nama hanya muncul jika dalam mode TAMBAH baru */}
                            {!isEditMode && (
                                <div className="mb-4">
                                    <label className="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Role</label>
                                    <input
                                        type="text"
                                        className="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                                        value={data.name}
                                        onChange={e => setData('name', e.target.value)}
                                        required
                                        placeholder="Misal: Editor, Content Creator"
                                    />
                                    {errors.name && <div className="text-red-500 text-xs mt-1">{errors.name}</div>}
                                </div>
                            )}

                            <div className="mb-4">
                                <label className="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    {isEditMode ? 'Centang Hak Akses Aktif:' : 'Pilih Hak Akses (Permissions)'}
                                </label>
                                <div className="grid grid-cols-2 gap-2 max-h-60 overflow-y-auto border p-2 rounded dark:border-gray-600">
                                    {permissions.map((perm) => (
                                        <label key={perm.id} className="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300">
                                            <input
                                                type="checkbox"
                                                checked={data.permissions.includes(perm.name)}
                                                onChange={() => handleCheckboxChange(perm.name)}
                                                className="rounded border-gray-300 text-indigo-600"
                                            />
                                            <span>{perm.name}</span>
                                        </label>
                                    ))}
                                </div>
                            </div>

                            <div className="flex justify-end space-x-2">
                                <button type="button" onClick={() => setIsModalOpen(false)} className="px-4 py-2 bg-gray-300 text-gray-700 rounded-md">Batal</button>
                                <button type="submit" disabled={processing} className="px-4 py-2 bg-indigo-600 text-white rounded-md">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
            )}
        </AuthenticatedLayout>
    );
}
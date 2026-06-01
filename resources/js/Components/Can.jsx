import React from 'react';
import { usePage } from '@inertiajs/react';

export default function Can({ permissions, children }) {
    const { auth } = usePage().props;
    
    const userPermissions = auth.permissions || [];
    const userRoles = auth.roles || []; // Kita ambil data roles juga

    // JALUR KHUSUS: Jika dia Super Admin, langsung munculkan semua tombol tanpa syarat!
    if (userRoles.includes('Super Admin')) {
        return <>{children}</>;
    }

    // Jika butuh memeriksa beberapa permission sekaligus (array)
    if (Array.isArray(permissions)) {
        const hasPermission = permissions.every(p => userPermissions.includes(p));
        return hasPermission ? <>{children}</> : null;
    }

    // Jika hanya satu permission (string biasa)
    return userPermissions.includes(permissions) ? <>{children}</> : null;
}
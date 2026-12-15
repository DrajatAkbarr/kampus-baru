import { Head } from '@inertiajs/react';
import AdminShell from '../../Components/AdminShell';
import AuthForm from '../../Components/AuthForm';

const fields = [
    { name: 'email', label: 'Email', type: 'email', autoComplete: 'email' },
    { name: 'password', label: 'Kata sandi', type: 'password', autoComplete: 'current-password' },
];

export default function AdminLogin() {
    return (
        <>
            <Head title="Masuk Admin" />
            <AuthForm
                title="Panel Admin"
                note="Khusus admin akademik."
                action="/masuk"
                fields={fields}
                submitLabel="Masuk"
            />
        </>
    );
}

AdminLogin.layout = (page) => <AdminShell>{page}</AdminShell>;

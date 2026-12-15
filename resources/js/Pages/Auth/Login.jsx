import { Head } from '@inertiajs/react';
import Shell from '../../Components/Shell';
import AuthForm from '../../Components/AuthForm';

const fields = [
    { name: 'email', label: 'Email', type: 'email', autoComplete: 'email' },
    { name: 'password', label: 'Kata sandi', type: 'password', autoComplete: 'current-password' },
];

export default function Login() {
    return (
        <>
            <Head title="Masuk" />
            <AuthForm
                title="Masuk"
                note="Portal untuk mahasiswa dan dosen."
                action="/masuk"
                fields={fields}
                submitLabel="Masuk"
            />
        </>
    );
}

Login.layout = (page) => <Shell>{page}</Shell>;

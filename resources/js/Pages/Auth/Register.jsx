import { Head } from '@inertiajs/react';
import Shell from '../../Components/Shell';
import AuthForm from '../../Components/AuthForm';

const fields = [
    { name: 'name', label: 'Nama lengkap', type: 'text', autoComplete: 'name' },
    { name: 'email', label: 'Email', type: 'email', autoComplete: 'email' },
    { name: 'password', label: 'Kata sandi', type: 'password', autoComplete: 'new-password' },
    { name: 'password_confirmation', label: 'Ulangi kata sandi', type: 'password', autoComplete: 'new-password' },
];

export default function Register() {
    return (
        <>
            <Head title="Daftar" />
            <AuthForm
                title="Daftar"
                note="Buat akun pelanggan SWK."
                action="/daftar"
                fields={fields}
                submitLabel="Buat akun"
                withRemember={false}
                footer={{ text: 'Sudah punya akun?', label: 'Masuk', href: '/masuk' }}
            />
        </>
    );
}

Register.layout = (page) => <Shell>{page}</Shell>;

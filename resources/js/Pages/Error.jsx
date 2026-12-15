import { Head, Link, usePage } from '@inertiajs/react';
import Shell from '../Components/Shell';
import AdminShell from '../Components/AdminShell';

const copy = {
    403: ['Ngapain, bang?', 'Aku pantau network-mu lho ya.'],
    404: ['Halaman tidak ditemukan', 'Alamat yang Anda tuju tidak ada atau sudah dipindahkan.'],
    419: ['Sesi berakhir', 'Halaman sudah terlalu lama terbuka. Muat ulang lalu coba lagi.'],
    429: ['Terlalu banyak percobaan', 'Tunggu sebentar sebelum mencoba lagi.'],
    500: ['Terjadi kesalahan', 'Kami sedang memperbaikinya. Silakan coba beberapa saat lagi.'],
    503: ['Sedang dalam perawatan', 'Kami segera kembali.'],
};

function ErrorPage({ status, detail }) {
    const { panel, auth } = usePage().props;
    const [title, text] = copy[status] ?? copy[500];
    const admin = panel === 'admin';
    const home = admin ? (auth?.user ? '/dashboard' : '/masuk') : '/';
    const homeLabel = admin ? (auth?.user ? 'Kembali ke dashboard' : 'Masuk') : 'Kembali ke beranda';

    return (
        <>
            <Head title={title} />
            <section className="error-page">
                <p className="error-code">{status}</p>
                <h1 className="error-title">{title}</h1>
                <p className="error-text">{status === 403 ? text : detail || text}</p>
                <Link href={home} className="error-link">
                    {homeLabel}
                </Link>
            </section>
        </>
    );
}

function ErrorLayout({ children }) {
    const { panel } = usePage().props;

    return panel === 'admin' ? <AdminShell>{children}</AdminShell> : <Shell>{children}</Shell>;
}

ErrorPage.layout = (page) => <ErrorLayout>{page}</ErrorLayout>;

export default ErrorPage;

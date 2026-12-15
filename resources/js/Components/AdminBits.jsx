import { useState } from 'react';
import { Link, router } from '@inertiajs/react';

export function Field({ label, error, children }) {
    return (
        <label className="field">
            <span className="field-label">{label}</span>
            {children}
            {error && <span className="field-error">{error}</span>}
        </label>
    );
}

export function Check({ label, checked, onChange }) {
    return (
        <label className="check">
            <input type="checkbox" checked={checked} onChange={(event) => onChange(event.target.checked)} />
            <span>{label}</span>
        </label>
    );
}

export function ConfirmDelete({ href, label = 'Hapus' }) {
    const [armed, setArmed] = useState(false);

    if (!armed) {
        return (
            <button type="button" className="link-btn is-danger" onClick={() => setArmed(true)}>
                {label}
            </button>
        );
    }

    return (
        <span className="confirm">
            <button type="button" className="link-btn is-danger" onClick={() => router.delete(href, { preserveScroll: true })}>
                Yakin hapus
            </button>
            <button type="button" className="link-btn" onClick={() => setArmed(false)}>
                Batal
            </button>
        </span>
    );
}

export function PageHead({ title, action }) {
    return (
        <div className="admin-head">
            <h1 className="auth-title">{title}</h1>
            {action && (
                <Link href={action.href} className="admin-add">
                    {action.label}
                </Link>
            )}
        </div>
    );
}

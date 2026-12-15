import { Link, useForm } from '@inertiajs/react';

export default function AuthForm({ title, note, action, fields, submitLabel, footer, withRemember = true }) {
    const form = useForm(Object.fromEntries(fields.map((field) => [field.name, ''])));

    const submit = (event) => {
        event.preventDefault();
        form.post(action, { onFinish: () => form.reset('password', 'password_confirmation') });
    };

    return (
        <section className="auth">
            <form className="auth-card" onSubmit={submit} noValidate>
                <h1 className="auth-title">{title}</h1>
                {note && <p className="auth-note">{note}</p>}

                {fields.map((field) => (
                    <label className="field" key={field.name}>
                        <span className="field-label">{field.label}</span>
                        <input
                            className="field-input"
                            type={field.type}
                            name={field.name}
                            autoComplete={field.autoComplete}
                            value={form.data[field.name]}
                            onChange={(event) => form.setData(field.name, event.target.value)}
                            aria-invalid={Boolean(form.errors[field.name])}
                        />
                        {form.errors[field.name] && <span className="field-error">{form.errors[field.name]}</span>}
                    </label>
                ))}

                {withRemember && (
                    <label className="remember">
                        <input type="checkbox" onChange={(event) => form.setData('remember', event.target.checked)} />
                        <span>Ingat saya</span>
                    </label>
                )}

                <button type="submit" className="auth-submit" disabled={form.processing}>
                    {form.processing ? 'Memproses…' : submitLabel}
                </button>

                {footer && (
                    <p className="auth-footer">
                        {footer.text} <Link href={footer.href}>{footer.label}</Link>
                    </p>
                )}
            </form>
        </section>
    );
}

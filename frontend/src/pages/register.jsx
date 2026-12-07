import { useState } from 'react';
import { Link } from 'react-router-dom';

export default function Register() {
    const [errors, setErrors] = useState();
    document.title = 'Register';

    const handleSubmit = (e) => {
        e.preventDefault();
        setErrors('');

        if (!response.ok) {
            setErrors(data.message || 'Invalid request data');
            return;
        }

        const name = e.target.name.value;
        const email = e.target.email.value;
        const password = e.target.password.value;

        Register({ name, email, password }, setErrors);
    }

    const Register = async () => {
        const response = await fetch('http://127.0.0.1:8000/api/register', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                Authorization: `Bearer ${localStorage.getItem('token')}`
            },
            body: JSON.stringify({ email, password })
        });
        const json = await response.json()

    }

    return (
        <>
            <header className="border-b border-chalkline bg-floodlight/95 backdrop-blur sticky top-0 z-30">
                <div className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
                    <div className="flex items-center gap-6">
                        <Link aria-current="page" className="font-display text-2xl tracking-wide text-pitch active"
                            to='/fixture-list' data-discover="true">FWC26</Link>
                        <nav className="hidden sm:flex items-center gap-6 font-medium text-ink/70">
                            <Link aria-current="page" className="text-pitch active" to='/fixture-list'
                                data-discover="true">Fixtures</Link>
                        </nav>
                    </div>
                    <div className="flex items-center gap-6">
                        <Link to='/login' className="hover:text-pitch transition-colors">Login</Link><Link to='/register'
                            className="hover:text-pitch transition-colors">Register</Link>
                    </div>
                </div>
            </header>
            <main className="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8 py-10">
                <div className="mx-auto max-w-md">
                    <div className="text-center mb-8">
                        <h1 className="font-display text-4xl text-pitch">
                            Register
                        </h1>
                    </div>

                    {errors && (
                        <div id="login-error-banner"
                            className="mb-6 rounded-card border border-alert/30 bg-alert/5 px-4 py-3 text-sm text-alert" role="alert"
                            data-testid="register-error">
                            Invalid request data
                            {errors}
                        </div>
                    )}

                    <form id="register-form" onSubmit={handleSubmit}
                        className="bg-white border border-chalkline rounded-card shadow-ticket p-6 sm:p-8 space-y-5"
                        action="fixture-list.html">
                        <div>
                            <label htmlFor="name" className="block text-sm font-semibold text-ink mb-1.5">Name</label>
                            <input id="name"
                                autoComplete="name" placeholder="John Doe"
                                className="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
                                aria-describedby="name-error" data-testid="name" type="text" name="name" />
                            <p className={'text-danger'}>{errors?.['name']?.[0]}</p>
                        </div>
                        <div>
                            <label htmlFor="email" className="block text-sm font-semibold text-ink mb-1.5">Email address</label>
                            <input
                                id="email" autoComplete="email" placeholder="you@example.com"
                                className="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
                                aria-describedby="email-error" data-testid="email" type="email" name="email" />
                            <p className={'text-danger'}>{errors?.['email']?.[0]}</p>
                        </div>
                        <div>
                            <div className="flex items-center justify-between mb-1.5">
                                <label htmlFor="password" className="block text-sm font-semibold text-ink">Password</label>
                            </div>
                            <input id="password" autoComplete="current-password" placeholder="Enter your password"
                                className="w-full rounded-lg border border-chalkline bg-floodlight px-3.5 py-2.5 text-sm text-ink placeholder:text-ink/35 focus:border-pitch focus:ring-2 focus:ring-pitch/15 outline-none transition-colors"
                                aria-describedby="password-error" data-testid="password" type="password"
                                name="password" />
                            <p className={'text-danger'}>{errors?.['password']?.[0]}</p>
                        </div>
                        <button type="submit" id="register-submit" data-testid="register-submit"
                            className="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-pitch px-4 py-3 text-sm font-semibold text-floodlight hover:bg-pitch-light active:bg-pitch transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
                            Register
                        </button>
                    </form>
                    <p className="mt-6 text-center text-sm text-ink/60">
                        Already have an account?
                        <Link data-testid="nav-to-login" className="font-semibold text-pitch hover:text-pitch-light transition-colors"
                            to='/login'>Login</Link>
                    </p>
                </div>
            </main>
        </>
    )
}
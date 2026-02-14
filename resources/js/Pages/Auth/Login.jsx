import React, { useState } from 'react';
import Layout from '@/Components/Layout';
import { router } from '@inertiajs/react';
import axios from 'axios';

export default function Login() {
    const [email, setEmail] = useState('');
    const [password, setPassword] = useState('');
    const [error, setError] = useState('');
    const [loading, setLoading] = useState(false);

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setLoading(true);

        try {
            const response = await axios.post('/api/login', { email, password });

            const { token, user } = response.data.data;

            // تخزين التوكن والمستخدم
            localStorage.setItem('auth_token', token);
            localStorage.setItem('auth_user', JSON.stringify(user));

            // ضبط التوكن بالهيدر
            axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;

            router.visit('/dashboard');

        } catch (err) {
            if (err.response && err.response.data) {
                const msg = err.response.data.message;

                if (msg?.includes('verify your email')) {
                    setError(
                        <div>
                            <p>الحساب غير مفعل بعد.</p>
                            <button
                                onClick={() => router.visit(`/verify-email?email=${email}`)}
                                className="text-sky-600 font-bold underline mt-1 text-sm"
                            >
                                اضغط هنا لتفعيل الحساب
                            </button>
                        </div>
                    );
                } else {
                    setError(msg || 'حدث خطأ في تسجيل الدخول');
                }
            } else {
                setError('الخادم غير متاح، يرجى المحاولة لاحقاً');
            }
        } finally {
            setLoading(false);
        }
    };

    return (
        <Layout title="تسجيل الدخول">
            <div className="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg mt-10 fade-in">
                <h2 className="text-2xl font-bold text-center mb-6 text-sky-600">تسجيل الدخول</h2>

                {error && (
                    <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm">
                        {error}
                    </div>
                )}

                <form onSubmit={handleSubmit}>
                    <div className="mb-4">
                        <label className="block text-slate-700 mb-2">البريد الإلكتروني</label>
                        <input
                            type="email"
                            required
                            className="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-sky-600 focus:outline-none"
                            placeholder="name@example.com"
                            value={email}
                            onChange={(e) => setEmail(e.target.value)}
                        />
                    </div>

                    <div className="mb-6">
                        <label className="block text-slate-700 mb-2">كلمة المرور</label>
                        <input
                            type="password"
                            required
                            className="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-sky-600 focus:outline-none"
                            placeholder="******"
                            value={password}
                            onChange={(e) => setPassword(e.target.value)}
                        />
                    </div>

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full bg-sky-600 text-white py-3 rounded-lg font-bold hover:bg-sky-700 transition disabled:opacity-50"
                    >
                        {loading ? 'جاري الدخول...' : 'دخول'}
                    </button>

                    <p className="mt-4 text-center text-sm">
                        ليس لديك حساب؟
                        <a href="/register" className="text-sky-600 font-bold hover:underline mr-1">
                            إنشاء حساب
                        </a>
                    </p>
                </form>
            </div>
        </Layout>
    );
}

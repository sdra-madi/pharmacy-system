import React, { useState, useEffect } from 'react';
import Layout from '@/Components/Layout';
import { router } from '@inertiajs/react';
import axios from 'axios';

export default function VerifyEmail() {
    const [email, setEmail] = useState('');
    const [code, setCode] = useState('');
    const [loading, setLoading] = useState(false);
    const [error, setError] = useState('');
    const [timeLeft, setTimeLeft] = useState(600); // 10 دقائق بالثواني

    // عند تحميل الصفحة، نحضر الإيميل من الرابط
    useEffect(() => {
        const params = new URLSearchParams(window.location.search);
        const emailParam = params.get('email');
        if (emailParam) {
            setEmail(emailParam);
        }

        // مؤقت العد التنازلي (10 دقائق)
        const timer = setInterval(() => {
            setTimeLeft((prev) => {
                if (prev <= 1) {
                    clearInterval(timer);
                    return 0;
                }
                return prev - 1;
            });
        }, 1000);

        return () => clearInterval(timer);
    }, []);

    const formatTime = (seconds) => {
        const m = Math.floor(seconds / 60);
        const s = seconds % 60;
        return `${m}:${s < 10 ? '0' : ''}${s}`;
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setError('');
        setLoading(true);

        try {
            await axios.post('/api/verify_email', { email, code });
            
            // نجح التحقق
            alert('تم تفعيل الحساب بنجاح! يمكنك الآن تسجيل الدخول.');
            router.visit('/login');

        } catch (err) {
            if (err.response && err.response.data) {
                setError(err.response.data.message || 'الكود غير صحيح أو منتهي الصلاحية');
            } else {
                setError('حدث خطأ ما، يرجى المحاولة لاحقاً');
            }
        } finally {
            setLoading(false);
        }
    };

    return (
        <Layout title="تفعيل الحساب">
            <div className="max-w-md mx-auto bg-white p-8 rounded-2xl shadow-lg mt-10 fade-in">
                <div className="text-center mb-6">
                    <div className="w-16 h-16 bg-sky-100 text-sky-600 rounded-full flex items-center justify-center text-2xl mx-auto mb-4">
                        <i className="fa-solid fa-envelope-open-text"></i>
                    </div>
                    <h2 className="text-2xl font-bold text-slate-800">تفعيل الحساب</h2>
                    <p className="text-slate-500 text-sm mt-2">
                        لقد أرسلنا كود مكون من 6 أرقام إلى بريدك الإلكتروني
                    </p>
                    {email && <p className="font-bold text-sky-600 text-sm">{email}</p>}
                </div>

                {timeLeft > 0 ? (
                    <div className="text-center mb-6">
                        <span className="text-red-500 font-bold text-sm bg-red-50 px-3 py-1 rounded-full">
                            ينتهي الكود خلال: {formatTime(timeLeft)}
                        </span>
                    </div>
                ) : (
                    <div className="text-center mb-6">
                        <span className="text-gray-500 font-bold text-sm bg-gray-100 px-3 py-1 rounded-full">
                            انتهت صلاحية الكود
                        </span>
                    </div>
                )}

                <form onSubmit={handleSubmit}>
                    <div className="mb-6">
                        <label className="block text-slate-700 mb-2 text-center font-bold">كود التفعيل (OTP)</label>
                        <input 
                            type="text" 
                            inputMode="numeric" // لفتح لوحة الأرقام في الموبايل
                            maxLength="6"
                            placeholder="000000"
                            className="w-full text-center text-2xl tracking-widest border border-gray-300 rounded-lg p-4 focus:ring-2 focus:ring-sky-600 focus:outline-none font-mono"
                            value={code}
                            onChange={(e) => {
                                // السماح بالأرقام فقط
                                const val = e.target.value.replace(/[^0-9]/g, '');
                                setCode(val);
                            }}
                            disabled={timeLeft === 0}
                        />
                    </div>

                    {error && (
                        <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 text-sm text-center">
                            {error}
                        </div>
                    )}

                    <button 
                        type="submit" 
                        disabled={loading || timeLeft === 0 || code.length !== 6}
                        className="w-full bg-sky-600 text-white py-3 rounded-lg font-bold hover:bg-sky-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        {loading ? 'جاري التحقق...' : 'تأكيد الكود'}
                    </button>
                </form>

                <div className="mt-6 text-center text-sm">
                    <p className="text-slate-500 mb-2">لم يصلك الكود؟</p>
                    {/* ملاحظة: لا يوجد رابط إعادة إرسال في الـ API الحالي، لذا هذا زر وهمي أو يمكنك ربطه بصفحة التسجيل مجدداً إذا سمحت بذلك */}
                    <button 
                        onClick={() => router.visit('/register')} 
                        className="text-sky-600 font-bold hover:underline"
                    >
                        العودة للتسجيل
                    </button>
                </div>
            </div>
        </Layout>
    );
}
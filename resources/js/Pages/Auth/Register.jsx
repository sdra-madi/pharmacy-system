import React, { useState } from 'react';
import Layout from '@/Components/Layout';
import { router } from '@inertiajs/react';
import axios from 'axios';

export default function Register() {

    const syrianCities = [
        'دمشق',
        'ريف دمشق',
        'حلب',
        'حمص',
        'حماة',
        'اللاذقية',
        'طرطوس',
        'إدلب',
        'درعا',
        'السويداء',
        'القنيطرة',
        'دير الزور',
        'الرقة',
        'الحسكة'
    ];

    const workDayOptions = [
        { label: 'الأحد - الخميس', value: 'Sunday-Thursday' },
        { label: 'الاثنين - الجمعة', value: 'Monday-Friday' },
        { label: 'طوال الأسبوع', value: 'Sunday-Saturday' },
    ];

    const [formData, setFormData] = useState({
        name: '',
        email: '',
        password: '',
        password_confirmation: '',
        phone: '',
        city: 'دمشق',
        role: 'pharmacy',
        worktime_from: '',
        worktime_to: '',
        workdayes: '',
    });

    const [errors, setErrors] = useState({});
    const [loading, setLoading] = useState(false);

    const handleChange = (e) => {
        setFormData({
            ...formData,
            [e.target.name]: e.target.value
        });
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setErrors({});
        setLoading(true);

        const payload = {
            ...formData,
            worktime_from: formData.worktime_from
                ? `${formData.worktime_from}:00`
                : null,
            worktime_to: formData.worktime_to
                ? `${formData.worktime_to}:00`
                : null,
            workdayes: formData.role === 'warehouse'
                ? formData.workdayes
                : null,
        };

        try {
            await axios.post('/api/register', payload);
            alert('تم التسجيل بنجاح! يرجى تفقد بريدك الإلكتروني.');
            router.visit(`/verify-email?email=${formData.email}`);
        } catch (err) {
            if (err.response?.data?.errors) {
                setErrors(err.response.data.errors);
            } else {
                alert('حدث خطأ أثناء التسجيل');
            }
        } finally {
            setLoading(false);
        }
    };

    return (
        <Layout title="إنشاء حساب">
            <div className="max-w-lg mx-auto bg-white p-8 rounded-2xl shadow-lg mt-10 fade-in">
                
                <div className="text-center mb-8">
                    <h2 className="text-2xl font-bold text-slate-800">إنشاء حساب جديد</h2>
                    <p className="text-slate-500 text-sm mt-2">انضم إلينا وابدأ رحلتك في عالم الصيدلة</p>
                </div>

                <form onSubmit={handleSubmit}>

                    {/* نوع الحساب */}
                    <div className="mb-5">
                        <label className="block mb-2 font-bold text-slate-700 flex items-center gap-2">
                            <i className="fa-solid fa-user-tag text-sky-500"></i>
                            نوع الحساب
                        </label>
                        <div className="relative">
                            <select
                                name="role"
                                value={formData.role}
                                onChange={handleChange}
                                className="w-full border border-gray-300 rounded-lg p-3 bg-white focus:ring-2 focus:ring-sky-600 focus:outline-none appearance-none cursor-pointer"
                                required
                            >
                                <option value="pharmacy">صيدلية</option>
                                <option value="warehouse">مستودع</option>
                            </select>
                            <i className="fa-solid fa-chevron-down absolute left-3 top-4 text-gray-400 pointer-events-none"></i>
                        </div>
                    </div>

                    {/* الاسم */}
                    <div className="mb-4">
                        <label className="block mb-2 font-medium text-slate-700">
                            {formData.role === 'warehouse' ? 'اسم المستودع' : 'اسم الصيدلية'}
                        </label>
                        <div className="relative">
                            <span className="absolute right-3 top-3.5 text-gray-400">
                                <i className="fa-solid fa-store"></i>
                            </span>
                            <input
                                type="text"
                                name="name"
                                required
                                placeholder="أدخل الاسم هنا..."
                                value={formData.name}
                                onChange={handleChange}
                                className="w-full border border-gray-300 rounded-lg p-3 pr-10 focus:ring-2 focus:ring-sky-600 focus:outline-none transition"
                            />
                        </div>
                        {errors.name && (
                            <span className="text-red-500 text-xs mt-1 block">
                                {errors.name[0]}
                            </span>
                        )}
                    </div>

                    {/* البريد والهاتف */}
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label className="block mb-2 font-medium text-slate-700">البريد الإلكتروني</label>
                            <div className="relative">
                                <span className="absolute right-3 top-3.5 text-gray-400">
                                    <i className="fa-solid fa-envelope"></i>
                                </span>
                                <input
                                    type="email"
                                    name="email"
                                    required
                                    placeholder="name@example.com"
                                    value={formData.email}
                                    onChange={handleChange}
                                    className="w-full border border-gray-300 rounded-lg p-3 pr-10 focus:ring-2 focus:ring-sky-600 focus:outline-none transition"
                                />
                            </div>
                            {errors.email && (
                                <span className="text-red-500 text-xs mt-1 block">
                                    {errors.email[0]}
                                </span>
                            )}
                        </div>

                        <div>
                            <label className="block mb-2 font-medium text-slate-700">رقم الهاتف</label>
                            <div className="relative">
                                <span className="absolute right-3 top-3.5 text-gray-400">
                                    <i className="fa-solid fa-phone"></i>
                                </span>
                                <input
                                    type="number"
                                    name="phone"
                                    required
                                    placeholder="09xxxxxxxx"
                                    value={formData.phone}
                                    onChange={handleChange}
                                    className="w-full border border-gray-300 rounded-lg p-3 pr-10 focus:ring-2 focus:ring-sky-600 focus:outline-none transition"
                                />
                            </div>
                            {errors.phone && (
                                <span className="text-red-500 text-xs mt-1 block">
                                    {errors.phone[0]}
                                </span>
                            )}
                        </div>
                    </div>

                    {/* المدينة */}
                    <div className="mb-4">
                        <label className="block mb-2 font-medium text-slate-700">المحافظة</label>
                        <div className="relative">
                            <span className="absolute right-3 top-3.5 text-gray-400">
                                <i className="fa-solid fa-location-dot"></i>
                            </span>
                            <select
                                name="city"
                                value={formData.city}
                                onChange={handleChange}
                                className="w-full border border-gray-300 rounded-lg p-3 pr-10 bg-white focus:ring-2 focus:ring-sky-600 focus:outline-none appearance-none cursor-pointer"
                            >
                                {syrianCities.map(city => (
                                    <option key={city} value={city}>
                                        {city}
                                    </option>
                                ))}
                            </select>
                            <i className="fa-solid fa-chevron-down absolute left-3 top-4 text-gray-400 pointer-events-none"></i>
                        </div>
                    </div>

                    {/* كلمات المرور */}
                    <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label className="block mb-2 font-medium text-slate-700">كلمة المرور</label>
                            <div className="relative">
                                <span className="absolute right-3 top-3.5 text-gray-400">
                                    <i className="fa-solid fa-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    name="password"
                                    required
                                    placeholder="******"
                                    value={formData.password}
                                    onChange={handleChange}
                                    className="w-full border border-gray-300 rounded-lg p-3 pr-10 focus:ring-2 focus:ring-sky-600 focus:outline-none transition"
                                />
                            </div>
                            {errors.password && (
                                <span className="text-red-500 text-xs mt-1 block">
                                    {errors.password[0]}
                                </span>
                            )}
                        </div>
                        <div>
                            <label className="block mb-2 font-medium text-slate-700">تأكيد كلمة المرور</label>
                            <div className="relative">
                                <span className="absolute right-3 top-3.5 text-gray-400">
                                    <i className="fa-solid fa-lock"></i>
                                </span>
                                <input
                                    type="password"
                                    name="password_confirmation"
                                    required
                                    placeholder="******"
                                    value={formData.password_confirmation}
                                    onChange={handleChange}
                                    className="w-full border border-gray-300 rounded-lg p-3 pr-10 focus:ring-2 focus:ring-sky-600 focus:outline-none transition"
                                />
                            </div>
                        </div>
                    </div>

                    {/* بيانات المستودع (Conditional) */}
                    {formData.role === 'warehouse' && (
                        <div className="bg-blue-50 p-5 rounded-xl border border-blue-100 mb-6 fade-in">
                            <h4 className="font-bold text-slate-700 mb-4 flex items-center gap-2 text-blue-800">
                                <i className="fa-solid fa-warehouse"></i>
                                تفاصيل العمل (للمستودعات)
                            </h4>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label className="block mb-2 text-sm font-medium text-slate-700">بداية الدوام</label>
                                    <input
                                        type="time"
                                        name="worktime_from"
                                        required
                                        value={formData.worktime_from}
                                        onChange={handleChange}
                                        className="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-sky-600 focus:outline-none"
                                    />
                                </div>
                                <div>
                                    <label className="block mb-2 text-sm font-medium text-slate-700">نهاية الدوام</label>
                                    <input
                                        type="time"
                                        name="worktime_to"
                                        required
                                        value={formData.worktime_to}
                                        onChange={handleChange}
                                        className="w-full border border-gray-300 rounded-lg p-2.5 focus:ring-2 focus:ring-sky-600 focus:outline-none"
                                    />
                                </div>
                            </div>

                            <div>
                                <label className="block mb-2 text-sm font-medium text-slate-700">أيام العمل</label>
                                <div className="relative">
                                    <select
                                        name="workdayes"
                                        value={formData.workdayes}
                                        onChange={handleChange}
                                        required
                                        className="w-full border border-gray-300 rounded-lg p-3 bg-white focus:ring-2 focus:ring-sky-600 focus:outline-none appearance-none cursor-pointer"
                                    >
                                        <option value="">اختر أيام العمل</option>
                                        {workDayOptions.map(option => (
                                            <option
                                                key={option.value}
                                                value={option.value}
                                            >
                                                {option.label}
                                            </option>
                                        ))}
                                    </select>
                                    <i className="fa-solid fa-chevron-down absolute left-3 top-4 text-gray-400 pointer-events-none"></i>
                                </div>
                                {errors.workdayes && (
                                    <span className="text-red-500 text-xs mt-1 block">
                                        {errors.workdayes[0]}
                                    </span>
                                )}
                            </div>
                        </div>
                    )}

                    <button
                        type="submit"
                        disabled={loading}
                        className="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition disabled:opacity-50 shadow-md mt-2"
                    >
                        {loading ? (
                            <span className="flex items-center justify-center gap-2">
                                <i className="fa-solid fa-circle-notch fa-spin"></i> جاري التسجيل...
                            </span>
                        ) : (
                            'إنشاء حساب'
                        )}
                    </button>
                    
                    <p className="mt-4 text-center text-sm text-slate-500">
                        لديك حساب بالفعل؟ 
                        <a href="/login" className="text-sky-600 font-bold hover:underline mr-1">تسجيل الدخول</a>
                    </p>

                </form>
            </div>
        </Layout>
    );
}
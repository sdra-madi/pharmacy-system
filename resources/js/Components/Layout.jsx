import React, { useEffect, useState } from 'react';
import { Link, Head } from '@inertiajs/react';

export default function Layout({ children, title }) {
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
    const [user, setUser] = useState(null);

    useEffect(() => {
        const storedUser = localStorage.getItem('auth_user');
        if (storedUser) {
            setUser(JSON.parse(storedUser));
        }
    }, []);

    return (
        <div className="bg-gray-50 text-slate-800 flex flex-col min-h-screen font-sans" dir="rtl">
            <Head title={title} />

            <header className="bg-white shadow-md sticky top-0 z-50">
                <div className="container mx-auto px-4 py-3 flex justify-between items-center">
                    <Link href="/" className="flex items-center gap-2 text-sky-600 font-bold text-2xl cursor-pointer">
                        <i className="fa-solid fa-notes-medical"></i>
                        <span>فارما تك</span>
                    </Link>

                    <nav className="hidden md:flex gap-6 font-medium text-slate-600">
                        <Link href="/" className="hover:text-sky-600 transition border-b-2 border-sky-600 pb-1">الرئيسية</Link>

                        {user?.role === 'warehouse' && (
                            <Link href="/warehouses" className="hover:text-sky-600 transition border-b-2 border-transparent pb-1">
                                المستودعات
                            </Link>
                        )}

                        {user?.role === 'pharmacy' && (
                            <Link href="/medicines" className="hover:text-sky-600 transition border-b-2 border-transparent pb-1">
                                الأدوية
                            </Link>
                        )}

                        {user && (
                            <Link href="/dashboard" className="hover:text-sky-600 transition border-b-2 border-transparent pb-1">
                                الإدارة
                            </Link>
                        )}
                    </nav>

                    <div className="flex items-center gap-4">
                        {user ? (
                            <Link href="/dashboard" className="bg-sky-600 text-white px-4 py-2 rounded-lg hover:bg-sky-700 transition hidden sm:block">
                                لوحة التحكم
                            </Link>
                        ) : (
                            <Link href="/login" className="bg-sky-600 text-white px-4 py-2 rounded-lg hover:bg-sky-700 transition hidden sm:block">
                                دخول
                            </Link>
                        )}

                        <button className="md:hidden text-2xl text-slate-700" onClick={() => setMobileMenuOpen(!mobileMenuOpen)}>
                            <i className="fa-solid fa-bars"></i>
                        </button>
                    </div>
                </div>

                {mobileMenuOpen && (
                    <div className="md:hidden bg-white border-t p-4 flex flex-col gap-3 shadow-lg">
                        <Link href="/" className="block py-2">الرئيسية</Link>

                        {user?.role === 'warehouse' && (
                            <Link href="/warehouses" className="block py-2">المستودعات</Link>
                        )}

                        {user?.role === 'pharmacy' && (
                            <Link href="/medicines" className="block py-2">الأدوية</Link>
                        )}

                        {user ? (
                            <Link href="/dashboard" className="block py-2 text-sky-600 font-bold">لوحة التحكم</Link>
                        ) : (
                            <Link href="/login" className="block py-2 text-sky-600 font-bold">تسجيل الدخول</Link>
                        )}
                    </div>
                )}
            </header>

            <main className="container mx-auto px-4 py-8 flex-grow">
                {children}
            </main>

            <footer className="bg-slate-900 text-slate-300 py-8 mt-auto">
                <div className="container mx-auto px-4 text-center">
                    <p className="text-sm">© جميع الحقوق محفوظة</p>
                </div>
            </footer>
        </div>
    );
}

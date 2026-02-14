import React, { useState, useEffect } from 'react';
import Layout from '@/Components/Layout';
import axios from 'axios';
import { Link } from '@inertiajs/react';

export default function Home() {
    const [warehouses, setWarehouses] = useState([]);
    const [medicines, setMedicines] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        const fetchData = async () => {
            try {
                // جلب المستودعات
                const whRes = await axios.get('/api/warehouses');
                // ملاحظة: الـ API المرسل يعتمد على توكن (auth:sanctum)، 
                // إذا أردت عرضها للزوار يجب إزالة الميدلويير من الراوتس أو التعامل معه.
                // هنا سنفترض أننا مسجلين دخول أو أن الراوت مفتوح للتجربة.
                setWarehouses(whRes.data.warehouses || []);
                
                // جلب الأدوية (نحتاج رابط API لجلب كل الأدوية أو المميزة، سأستخدم رابط افتراضي للتجربة)
                // بما أن API المرسل لعرض الأدوية يحتاج warehouse ID، سأضع بيانات وهمية مؤقتة 
                // أو نعدل الـ Call لجلبها من مكان آخر.
                // للتجربة سأستخدم بيانات وهمية كما في ملف HTML الأصلي لأن الـ API الحالي يحتاج معرف مستودع.
                setMedicines([
                    { id: 1, name: "بانادول إكسترا", price: 15, img: "https://picsum.photos/seed/med1/300/300" },
                    { id: 2, name: "فيتامين سي فوار", price: 22, img: "https://picsum.photos/seed/med2/300/300" },
                    { id: 3, name: "شراب سعال", price: 18, img: "https://picsum.photos/seed/med3/300/300" },
                ]);

            } catch (error) {
                console.error("Error fetching data:", error);
            } finally {
                setLoading(false);
            }
        };

        // التأكد من وجود التوكن قبل الطلب (لأن الراوتات محمية بـ Sanctum)
        const token = localStorage.getItem('auth_token');
        if (token) {
            axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
            fetchData();
        } else {
            // لو ما في توكن، نعرض بيانات فارغة أو نوجه للدخول
            setLoading(false);
        }
    }, []);

    return (
        <Layout title="الرئيسية">
            {loading ? (
                <div className="text-center py-20">جاري التحميل...</div>
            ) : (
                <div className="fade-in">
                    {/* البانر الرئيسي */}
                    <div className="bg-gradient-to-l from-sky-500 to-blue-600 rounded-2xl p-8 md:p-12 text-white text-center mb-12 shadow-lg">
                        <h1 className="text-3xl md:text-5xl font-bold mb-4">صحتك أولويتنا</h1>
                        <p className="text-lg md:text-xl opacity-90 mb-8 max-w-2xl mx-auto">منصة تجمع بين أفضل المستودعات الطبية وأحدث الأدوية بأسعار تنافسية.</p>
                        <Link href="/medicines" className="inline-block bg-white text-sky-600 px-8 py-3 rounded-full font-bold text-lg hover:bg-gray-100 transition shadow-md">تسوق الآن</Link>
                    </div>

                    {/* الأدوية */}
                    <h2 className="text-2xl font-bold mb-6 text-slate-800 border-r-4 border-sky-600 pr-3">الأكثر مبيعاً</h2>
                    <div className="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                        {medicines.map(med => (
                            <div key={med.id} className="bg-white rounded-xl shadow-sm hover:shadow-lg transition overflow-hidden flex flex-col h-full">
                                <div className="h-48">
                                    <img src={med.img} alt={med.name} className="w-full h-full object-cover" />
                                </div>
                                <div className="p-4 flex flex-col flex-grow">
                                    <h3 className="font-bold text-lg mb-2 text-slate-800">{med.name}</h3>
                                    <div className="mt-auto flex justify-between items-center">
                                        <span className="font-bold text-xl text-slate-800">{med.price} ل.س</span>
                                    </div>
                                    <button className="mt-4 w-full bg-slate-900 text-white py-2 rounded-lg hover:bg-slate-700 transition">
                                        أضف للسلة
                                    </button>
                                </div>
                            </div>
                        ))}
                    </div>

                    {/* المستودعات */}
                    <h2 className="text-2xl font-bold mb-6 text-slate-800 border-r-4 border-sky-600 pr-3">مستودعات مميزة</h2>
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {warehouses.map(wh => (
                            <div key={wh.id} className="bg-white rounded-xl shadow-sm hover:shadow-lg transition overflow-hidden">
                                <div className="p-6">
                                    <h3 className="font-bold text-lg text-slate-800 mb-2">{wh.user ? wh.user.name : 'مستودع'}</h3>
                                    <p className="text-gray-500 text-sm mb-4"><i className="fa-solid fa-location-dot ml-1"></i> {wh.user ? wh.user.city : 'غير محدد'}</p>
                                    <Link href={`/warehouses/${wh.id}/medicines`} className="block w-full text-center border border-sky-600 text-sky-600 py-2 rounded-lg hover:bg-sky-50 transition font-semibold">
                                        زيارة المستودع
                                    </Link>
                                </div>
                            </div>
                        ))}
                    </div>
                </div>
            )}
        </Layout>
    );
}
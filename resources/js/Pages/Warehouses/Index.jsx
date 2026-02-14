import React, { useState, useEffect } from 'react';
import Layout from '@/Components/Layout';
import { Link } from '@inertiajs/react';
import axios from 'axios';

export default function WarehouseIndex() {
    const [warehouses, setWarehouses] = useState([]);
    const [loading, setLoading] = useState(true);

    useEffect(() => {
        fetchWarehouses();
    }, []);

    const fetchWarehouses = async () => {
        try {
            const res = await axios.get('/api/warehouses');
            setWarehouses(res.data.warehouses || []);
        } catch (error) {
            console.error("Error fetching warehouses", error);
        } finally {
            setLoading(false);
        }
    };

    return (
        <Layout title="المستودعات">
            <div className="fade-in">
                <div className="text-center mb-10">
                    <h2 className="text-3xl font-bold text-slate-800">كل المستودعات</h2>
                    <p className="text-slate-500 mt-2">تصفح قائمة شركائنا من المستودعات الموثوقة</p>
                </div>

                {loading ? (
                    <div className="text-center py-10">جاري التحميل...</div>
                ) : (
                    <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        {warehouses.map(wh => (
                            <div key={wh.id} className="bg-white rounded-xl shadow-sm hover:shadow-lg transition overflow-hidden">
                                <div className="p-6">
                                    <div className="flex justify-between items-start mb-2">
                                        <h3 className="font-bold text-lg text-slate-800">{wh.user ? wh.user.name : 'مستودع'}</h3>
                                        <span className="bg-yellow-100 text-yellow-700 text-xs font-bold px-2 py-1 rounded flex items-center gap-1">
                                            <i className="fa-solid fa-star text-xs"></i> 4.8
                                        </span>
                                    </div>
                                    <p className="text-gray-500 text-sm mb-4">
                                        <i className="fa-solid fa-location-dot ml-1"></i> 
                                        {wh.user ? wh.user.city : 'غير محدد'}
                                    </p>
                                    
                                    <Link 
                                        href={`/warehouse/${wh.id}/medicines`}
                                        className="block w-full text-center border border-sky-600 text-sky-600 py-2 rounded-lg hover:bg-sky-50 transition font-semibold"
                                    >
                                        عرض الأدوية
                                    </Link>
                                </div>
                            </div>
                        ))}
                        {warehouses.length === 0 && <p className="col-span-3 text-center text-gray-500">لا توجد مستودعات متاحة في مدينتك حالياً.</p>}
                    </div>
                )}
            </div>
        </Layout>
    );
}
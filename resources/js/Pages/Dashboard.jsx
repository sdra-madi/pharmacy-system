import React, { useState, useEffect } from 'react';
import Layout from '@/Components/Layout';
import axios from 'axios';

export default function Dashboard() {
    const [orders, setOrders] = useState([]);
    const [loading, setLoading] = useState(true);
    const [stats, setStats] = useState({ total: 0, pending: 0, completed: 0 });

    useEffect(() => {
        fetchOrders();
    }, []);

    const fetchOrders = async () => {
        try {
            const res = await axios.get('/api/orders');
            const data = res.data.orders;
            
            setOrders(data);

            // حساب الإحصائيات بسيط
            setStats({
                total: data.length,
                pending: data.filter(o => o.status === 'pending').length,
                completed: data.filter(o => o.status === 'completed').length,
            });
        } catch (error) {
            console.error("Error fetching dashboard data", error);
        } finally {
            setLoading(false);
        }
    };

    const getStatusColor = (status) => {
        switch(status) {
            case 'pending': return 'text-yellow-600 bg-yellow-100';
            case 'accepted': return 'text-blue-600 bg-blue-100';
            case 'completed': return 'text-green-600 bg-green-100';
            case 'cancelled': return 'text-red-600 bg-red-100';
            default: return 'text-gray-600 bg-gray-100';
        }
    };

    if (loading) return <Layout title="الإدارة"><div className="text-center py-20">جاري تحميل البيانات...</div></Layout>;

    return (
        <Layout title="لوحة التحكم">
            <div className="fade-in">
                {/* ترحيب */}
                <div className="flex items-center gap-4 mb-8">
                    <div className="w-16 h-16 bg-slate-200 rounded-full flex items-center justify-center text-3xl text-slate-500">
                        <i className="fa-solid fa-user-doctor"></i>
                    </div>
                    <div>
                        <h2 className="text-2xl font-bold">مرحباً، الصيدلة</h2>
                        <p className="text-slate-500">نظرة عامة على نشاطك</p>
                    </div>
                </div>

                {/* بطاقات الإحصائيات */}
                <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div className="bg-white p-6 rounded-xl shadow-sm border-t-4 border-blue-500">
                        <p className="text-slate-500 mb-1">إجمالي الطلبات</p>
                        <h3 className="text-3xl font-bold text-slate-800">{stats.total}</h3>
                    </div>
                    <div className="bg-white p-6 rounded-xl shadow-sm border-t-4 border-yellow-500">
                        <p className="text-slate-500 mb-1">طلبات قيد الانتظار</p>
                        <h3 className="text-3xl font-bold text-slate-800">{stats.pending}</h3>
                    </div>
                    <div className="bg-white p-6 rounded-xl shadow-sm border-t-4 border-green-500">
                        <p className="text-slate-500 mb-1">طلبات مكتملة</p>
                        <h3 className="text-3xl font-bold text-slate-800">{stats.completed}</h3>
                    </div>
                </div>

                {/* جدول الطلبات */}
                <div className="bg-white p-6 rounded-xl shadow-sm">
                    <h3 className="text-xl font-bold mb-4">آخر الطلبات</h3>
                    {orders.length === 0 ? (
                        <p className="text-gray-500 text-center py-4">لا توجد طلبات حتى الآن</p>
                    ) : (
                        <div className="overflow-x-auto">
                            <table className="w-full text-right">
                                <thead className="bg-gray-100 text-slate-600">
                                    <tr>
                                        <th className="p-3 rounded-tr-lg">رقم الطلب</th>
                                        <th className="p-3">المستودع</th>
                                        <th className="p-3">المجموع</th>
                                        <th className="p-3">الحالة</th>
                                        <th className="p-3 rounded-tl-lg">التاريخ</th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-gray-100">
                                    {orders.map(order => (
                                        <tr key={order.id} className="hover:bg-gray-50">
                                            <td className="p-3 font-medium">#ORDER-{order.id}</td>
                                            <td className="p-3">{order.warehouse?.user?.name || 'غير معروف'}</td>
                                            <td className="p-3 font-bold">{order.total_amount} ل.س</td>
                                            <td className="p-3">
                                                <span className={`text-xs font-bold px-2 py-1 rounded-full ${getStatusColor(order.status)}`}>
                                                    {order.status}
                                                </span>
                                            </td>
                                            <td className="p-3 text-sm text-gray-500">{new Date(order.created_at).toLocaleDateString('ar-EG')}</td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>
                    )}
                </div>
            </div>
        </Layout>
    );
}
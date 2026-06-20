// Data Management using LocalStorage

const initializeData = () => {
    if (!localStorage.getItem('members')) {
        localStorage.setItem('members', JSON.stringify([
            { id: 1, flatNo: 'A-101', name: 'John Doe', contact: '9876543210', status: 'owner' },
            { id: 2, flatNo: 'B-205', name: 'Jane Smith', contact: '9123456789', status: 'tenant' }
        ]));
    }
    if (!localStorage.getItem('notices')) {
        localStorage.setItem('notices', JSON.stringify([
            { id: 1, title: 'Society Meeting', content: 'Discussion on garden repairs.', date: '2026-05-15', expiry: '2026-05-20' },
            { id: 2, title: 'Water Tank Cleaning', content: 'No water from 10am to 2pm.', date: '2026-05-12', expiry: '2026-05-13' }
        ]));
    }
    if (!localStorage.getItem('maintenance')) {
        localStorage.setItem('maintenance', JSON.stringify([
            { id: 1, memberId: 1, amount: 1500, status: 'unpaid', date: '2026-05-30' },
            { id: 2, memberId: 2, amount: 1200, status: 'paid', date: '2026-05-10' }
        ]));
    }
};

document.addEventListener('DOMContentLoaded', () => {
    initializeData();
    
    // Fill Dashboard Data
    if (document.getElementById('totalMembersCount')) {
        const members = JSON.parse(localStorage.getItem('members'));
        const notices = JSON.parse(localStorage.getItem('notices'));
        const bills = JSON.parse(localStorage.getItem('maintenance'));
        const user = JSON.parse(sessionStorage.getItem('loggedInUser'));

        document.getElementById('userFullName').textContent = user.fullName;
        document.getElementById('totalMembersCount').textContent = members.length;
        document.getElementById('totalNoticesCount').textContent = notices.length;
        document.getElementById('pendingBillsCount').textContent = bills.filter(b => b.status === 'unpaid').length;

        // Recent Payments
        const table = document.getElementById('recentPaymentsTable');
        bills.slice(-5).reverse().forEach(bill => {
            const member = members.find(m => m.id == bill.memberId);
            const row = `<tr>
                <td>${member ? member.name : 'Unknown'}</td>
                <td>₹${bill.amount}</td>
                <td><span class="status-badge ${bill.status === 'paid' ? 'badge-success' : 'badge-warning'}">${bill.status}</span></td>
            </tr>`;
            table.innerHTML += row;
        });

        // Recent Notices
        const list = document.getElementById('recentNoticesList');
        notices.slice(-2).reverse().forEach(n => {
            const item = `<div style="margin-bottom:1rem; border-bottom:1px solid #eee; padding-bottom:0.5rem;">
                <h4 style="font-size:0.9rem;">${n.title}</h4>
                <p style="font-size:0.8rem; color:var(--text-muted);">${n.content.substring(0, 50)}...</p>
            </div>`;
            list.innerHTML += item;
        });
    }
});

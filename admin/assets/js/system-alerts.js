/**
 * AutoTech System Alerts - Generic Confirmation Modal
 * Matches the project's Glassmorphism theme.
 */

window.showConfirm = function(options) {
    const {
        title = 'تأكيد العملية',
        text = 'هل أنت متأكد من القيام بهذه الخطوة؟',
        icon = 'fa-exclamation-triangle',
        confirmText = 'تأكيد',
        cancelText = 'إلغاء',
        confirmColor = '#ff4757', // Default to danger red
        onConfirm = () => {}
    } = options;

    // Create Modal HTML
    const modalHTML = `
        <div id="systemConfirmModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.4); backdrop-filter:blur(8px); z-index:100000; justify-content:center; align-items:center; transition: 0.3s opacity; opacity:0; font-family: 'Cairo', sans-serif; direction: rtl;">
            <div style="background:rgba(255,255,255,0.9); border:1px solid rgba(255,255,255,0.5); backdrop-filter:blur(20px); padding:40px 30px; border-radius:30px; text-align:center; width:90%; max-width:420px; box-shadow:0 20px 50px rgba(0,0,0,0.15); transform: scale(0.9); transition: 0.3s transform;">
                <div style="width: 85px; height: 85px; background: ${confirmColor}15; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto 25px; border: 2px solid ${confirmColor}; box-shadow: 0 0 20px ${confirmColor}40;">
                    <i class="fas ${icon}" style="font-size:38px; color:${confirmColor};"></i>
                </div>
                <h2 style="margin-bottom:12px; font-weight:900; color: #0f172a; font-size: 26px;">${title}</h2>
                <p style="margin-bottom:35px; color: #475569; font-weight: 600; font-size: 15px; line-height: 1.6;">${text}</p>
                <div style="display:flex; gap:15px;">
                    <button id="systemConfirmBtn" style="flex:1; padding:12px 15px; border-radius:50px; border:none; background:${confirmColor}; color:white; font-weight:bold; cursor:pointer; transition:0.3s; box-shadow: 0 5px 15px ${confirmColor}60; font-family: 'Cairo', sans-serif; font-size: 16px;">${confirmText}</button>
                    <button id="systemCancelBtn" style="flex:1; padding:12px 15px; border-radius:50px; border:1px solid rgba(0,0,0,0.1); background:rgba(0,0,0,0.05); color:#0f172a; font-weight:bold; cursor:pointer; transition:0.3s; font-family: 'Cairo', sans-serif; font-size: 16px;">${cancelText}</button>
                </div>
            </div>
        </div>
    `;
    
    // Remove existing if any
    const existing = document.getElementById('systemConfirmModal');
    if(existing) existing.remove();
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    const modal = document.getElementById('systemConfirmModal');
    const modalContent = modal.querySelector('div');
    const confirmBtn = document.getElementById('systemConfirmBtn');
    const cancelBtn = document.getElementById('systemCancelBtn');

    // Show modal with animation
    modal.style.display = 'flex';
    setTimeout(() => {
        modal.style.opacity = '1';
        modalContent.style.transform = 'scale(1)';
    }, 10);

    const closeModal = () => {
        modalContent.style.transform = 'scale(0.9)';
        modal.style.opacity = '0';
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    };

    cancelBtn.addEventListener('click', closeModal);
    confirmBtn.addEventListener('click', () => {
        closeModal();
        onConfirm();
    });

    modal.addEventListener('click', (e) => {
        if(e.target === modal) closeModal();
    });

    // Hover effects
    confirmBtn.addEventListener('mouseover', () => { confirmBtn.style.transform = 'translateY(-2px)'; confirmBtn.style.boxShadow = `0 8px 20px ${confirmColor}80`; });
    confirmBtn.addEventListener('mouseout', () => { confirmBtn.style.transform = 'translateY(0)'; confirmBtn.style.boxShadow = `0 5px 15px ${confirmColor}60`; });
    cancelBtn.addEventListener('mouseover', () => { cancelBtn.style.background = 'rgba(0,0,0,0.1)'; cancelBtn.style.transform = 'translateY(-2px)'; });
    cancelBtn.addEventListener('mouseout', () => { cancelBtn.style.background = 'rgba(0,0,0,0.05)'; cancelBtn.style.transform = 'translateY(0)'; });
};

// Automatic Binding for Logout
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.logout').forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            const target = link.getAttribute('href');
            window.showConfirm({
                title: 'تسجيل الخروج',
                text: 'هل أنت متأكد من رغبتك في مغادرة النظام؟',
                icon: 'fa-sign-out-alt',
                confirmText: 'خروج الآن',
                cancelText: 'بقاء',
                confirmColor: '#ff4757',
                onConfirm: () => { window.location.href = target; }
            });
        });
    });
});

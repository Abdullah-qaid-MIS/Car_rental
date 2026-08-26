document.addEventListener('DOMContentLoaded', () => {
    const logoutLinks = document.querySelectorAll('.logout');
    
    // Create Modal HTML and inject it into the body
    const modalHTML = `
        <div id="logoutModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(255,255,255,0.4); backdrop-filter:blur(10px); z-index:10000; justify-content:center; align-items:center; transition: 0.3s opacity;">
            <div style="background: rgba(255, 255, 255, 0.95); border:1px solid rgba(255,255,255,0.5); backdrop-filter:blur(15px); padding:40px; border-radius:30px; text-align:center; width:90%; max-width:400px; box-shadow: 0 20px 50px rgba(0,0,0,0.15); transform: scale(0.9); transition: 0.3s transform;">
                <div style="width: 80px; height: 80px; background: rgba(255, 71, 87, 0.1); border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto 20px; border: 2px solid rgba(255, 71, 87, 0.5); box-shadow: 0 0 20px rgba(255, 71, 87, 0.2);">
                    <i class="fas fa-sign-out-alt" style="font-size:35px; color:#ff4757;"></i>
                </div>
                <h2 style="margin-bottom:10px; font-weight:900; color: #1e293b; font-family: 'Cairo', sans-serif;">تسجيل الخروج</h2>
                <p style="margin-bottom:30px; color: #475569; font-weight:600; font-family: 'Cairo', sans-serif;">هل أنت متأكد من رغبتك في مغادرة النظام؟</p>
                <div style="display:flex; gap:15px;">
                    <button id="confirmLogout" style="flex:1; padding:12px; border-radius:50px; border:none; background:#ff4757; color:white; font-size: 16px; font-weight:bold; cursor:pointer; transition:0.3s; font-family: 'Cairo', sans-serif; box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);">خروج</button>
                    <button id="cancelLogout" style="flex:1; padding:12px; border-radius:50px; border:1px solid rgba(0,0,0,0.1); background:#f8fafc; color:#1e293b; font-size: 16px; font-weight:bold; cursor:pointer; transition:0.3s; font-family: 'Cairo', sans-serif; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">إلغاء</button>
                </div>
            </div>
        </div>
    `;
    
    document.body.insertAdjacentHTML('beforeend', modalHTML);
    
    const modal = document.getElementById('logoutModal');
    const modalContent = modal.querySelector('div');
    const confirmBtn = document.getElementById('confirmLogout');
    const cancelBtn = document.getElementById('cancelLogout');
    let logoutTarget = '';

    logoutLinks.forEach(link => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            logoutTarget = link.getAttribute('href');
            
            // Show modal with animation
            modal.style.display = 'flex';
            setTimeout(() => {
                modal.style.opacity = '1';
                modalContent.style.transform = 'scale(1)';
            }, 10);
        });
    });

    const closeModal = () => {
        modalContent.style.transform = 'scale(0.9)';
        modal.style.opacity = '0';
        setTimeout(() => {
            modal.style.display = 'none';
        }, 300);
    };

    cancelBtn.addEventListener('click', closeModal);
    
    confirmBtn.addEventListener('click', () => {
        window.location.href = logoutTarget;
    });

    // Close on outside click
    modal.addEventListener('click', (e) => {
        if(e.target === modal) closeModal();
    });

    // Hover effects
    confirmBtn.addEventListener('mouseover', () => { confirmBtn.style.background = '#ff6b81'; confirmBtn.style.transform = 'translateY(-2px)'; });
    confirmBtn.addEventListener('mouseout', () => { confirmBtn.style.background = '#ff4757'; confirmBtn.style.transform = 'translateY(0)'; });
    cancelBtn.addEventListener('mouseover', () => { cancelBtn.style.background = '#e2e8f0'; cancelBtn.style.transform = 'translateY(-2px)'; });
    cancelBtn.addEventListener('mouseout', () => { cancelBtn.style.background = '#f8fafc'; cancelBtn.style.transform = 'translateY(0)'; });
});

document.querySelector('form').addEventListener('submit', function(e) {
    e.preventDefault();
    
    // محاكاة عملية إنشاء الحساب
    const btn = document.querySelector('.submit-btn');
    btn.innerText = 'جاري المعالجة...';
    btn.style.opacity = '0.7';
    
    setTimeout(() => {
        alert('تم إنشاء الحساب بنجاح!');
        btn.innerText = 'إنشاء الحساب';
        btn.style.opacity = '1';
    }, 2000);
});
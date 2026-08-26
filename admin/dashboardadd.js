// إزالة e.preventDefault() للسماح للنموذج بالإرسال إلى PHP
document.getElementById('addCarForm').addEventListener('submit', function(e) {
    const submitBtn = document.querySelector('.btn-submit');
    submitBtn.innerText = 'جاري الحفظ وإعادة التوجيه...';
    submitBtn.style.opacity = '0.7';
    // لا نضع e.preventDefault() هنا لكي يعمل كود الـ PHP في الخلفية
});
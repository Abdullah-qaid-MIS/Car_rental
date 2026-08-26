document.addEventListener('DOMContentLoaded', function() {
    // 1. جلب معرف المستخدم من الرابط (URL)
    const urlParams = new URLSearchParams(window.location.search);
    const userId = urlParams.get('id');

    if (userId) {
        fetchUserDetails(userId);
    } else {
        alert("لم يتم توفير معرف مستخدم صالح للتعديل.");
        window.location.href = '../config/dashborduser.php';
    }

    // 2. جلب بيانات المستخدم وتعبئتها في النموذج
    function fetchUserDetails(id) {
        fetch('get_user_details.php?id=' + id)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const user = data.user;
                    document.getElementById('userId').value = user.Id;
                    document.getElementById('fullName').value = user.full_name;
                    document.getElementById('userName').value = user.user_name;
                    document.getElementById('email').value = user.email;
                    document.getElementById('phoneNumber').value = user.phone_number || '';
                    if (document.getElementById('isActive')) {
                        document.getElementById('isActive').value = (user.is_active != null) ? user.is_active : 1;
                    }
                    document.getElementById('createdAt').value = user.created_at || '';
                    document.getElementById('updatedAt').value = user.updated_at || '';
                } else {
                    alert('خطأ أثناء جلب البيانات: ' + data.message);
                    window.location.href = '../config/dashborduser.php';
                }
            })
            .catch(err => {
                console.error('Error fetching user:', err);
                alert("حدث خطأ أثناء تحميل بيانات المستخدم.");
            });
    }

    // 3. معالجة تحديث وحفظ البيانات (Submit)
    document.getElementById('userForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const saveBtn = document.querySelector('.btn-save');
        const originalText = saveBtn.innerHTML;
        
        saveBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري الحفظ...';
        saveBtn.style.opacity = '0.7';
        saveBtn.disabled = true;

        const formData = new FormData(this);

        fetch('update_user.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            alert(data.message);
            if (data.success) {
                window.location.href = '../config/dashborduser.php';
            } else {
                saveBtn.innerHTML = originalText;
                saveBtn.style.opacity = '1';
                saveBtn.disabled = false;
            }
        })
        .catch(err => {
            console.error('Error updating user:', err);
            alert("حدث خطأ في الاتصال بالخادم أثناء تحديث البيانات.");
            saveBtn.innerHTML = originalText;
            saveBtn.style.opacity = '1';
            saveBtn.disabled = false;
        });
    });
});
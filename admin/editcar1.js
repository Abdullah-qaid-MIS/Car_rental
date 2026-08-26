document.addEventListener('DOMContentLoaded', function() {
    // 1. جلب رقم السيارة من الرابط (URL) إذا وجد
    const urlParams = new URLSearchParams(window.location.search);
    const carId = urlParams.get('id');

    if (carId) {
        fetchCarDetails(carId);
    }

    // 2. دالة لجلب بيانات السيارة وتعبئتها في النموذج
    function fetchCarDetails(id) {
        fetch('get_car_details.php?id=' + id)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const car = data.car;
                    document.getElementById('car_Id').value = car.car_Id;
                    document.getElementById('car_name').value = car.car_name;
                    document.getElementById('brand').value = car.brand;
                    document.getElementById('car_model').value = car.car_model;
                    document.getElementById('car_year').value = car.car_year;
                    document.getElementById('color').value = car.color;
                    document.getElementById('Price').value = car.Price;
                    if(car.quantity !== undefined && car.quantity !== null) document.getElementById('quantity').value = car.quantity;
                    document.getElementById('plate_number').value = car.plate_number;
                    document.getElementById('fuel_type').value = car.fuel_type;
                    
                    if (car.seats) document.getElementById('seats').value = car.seats;
                    if (car.transmission) document.getElementById('transmission').value = car.transmission;
                    
                    document.getElementById('status').value = car.status;
                    document.getElementById('description').value = car.description;
                } else {
                    alert('خطأ: ' + data.message);
                }
            })
            .catch(err => console.error('Error fetching car:', err));
    }


    // 4. معالجة التحديث (Submit)
    document.getElementById('carForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Show premium loading spinner
        Swal.fire({
            title: 'جاري الحفظ والتحديث...',
            text: 'يرجى الانتظار بينما يتم حفظ التغييرات للسيارة.',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            },
            background: '#0f172a',
            color: '#fff'
        });

        const formData = new FormData(this);

        fetch('update_car.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                Swal.fire({
                    title: 'تم التحديث بنجاح!',
                    text: 'تم تحديث بيانات السيارة بنجاح وحفظ كافة التعديلات في النظام.',
                    icon: 'success',
                    confirmButtonText: 'رائع',
                    confirmButtonColor: '#01d28e',
                    iconColor: '#01d28e',
                    background: '#0f172a',
                    color: '#fff',
                    customClass: {
                        popup: 'swal2-glass-style'
                    }
                }).then(() => {
                    window.location.href = '../config/editcar.php';
                });
            } else {
                Swal.fire({
                    title: 'فشل التحديث',
                    text: data.message,
                    icon: 'error',
                    confirmButtonText: 'حسناً',
                    confirmButtonColor: '#ff4757',
                    iconColor: '#ff4757',
                    background: '#0f172a',
                    color: '#fff',
                    customClass: {
                        popup: 'swal2-glass-style'
                    }
                });
            }
        })
        .catch(err => {
            console.error('Error updating:', err);
            Swal.fire({
                title: 'خطأ في الاتصال',
                text: 'حدث خطأ غير متوقع أثناء الاتصال بالخادم.',
                icon: 'error',
                confirmButtonText: 'حسناً',
                confirmButtonColor: '#ff4757',
                iconColor: '#ff4757',
                background: '#0f172a',
                color: '#fff',
                customClass: {
                    popup: 'swal2-glass-style'
                }
            });
        });
    });

    // 5. معالجة اسم الملف عند اختيار صورة
    document.getElementById('carImage').addEventListener('change', function() {
        const fileName = this.files[0] ? this.files[0].name : "اختر صورة جديدة إذا أردت التغيير";
        document.querySelector('.file-custom').innerText = fileName;
    });
});
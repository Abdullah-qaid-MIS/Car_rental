document.addEventListener('DOMContentLoaded', () => {
    // Check if session exists and redirect automatically
    fetch('../config/get_session_info.php')
        .then(res => res.json())
        .then(session => {
            if (session.loggedIn) {
                if (session.role_id == 1 || session.role_id == 3) {
                    window.location.replace('../config/dashboard.html');
                } else {
                    window.location.replace('../user_dashboard.html');
                }
            }
        })
        .catch(err => console.error('Session check error:', err));

    // Clear inputs on pageshow (when navigating back)
    window.addEventListener('pageshow', function(event) {
        document.getElementById('login-username').value = '';
        document.getElementById('login-password').value = '';
    });

    const loginForm = document.getElementById('login-form');
    const signupForm = document.getElementById('signup-form');
    
    const toSignupBtn = document.getElementById('to-signup');
    const toLoginBtn = document.getElementById('to-login');

    const loginBtn = document.getElementById('login-btn');
    const signupBtn = document.getElementById('signup-btn');

    const loginError = document.getElementById('login-error');
    const signupError = document.getElementById('signup-error');

    function showError(element, message) {
        const span = element.querySelector('span');
        span.textContent = message;
        element.style.display = 'flex';
        // إضافة اهتزاز للبطاقة عند الخطأ
        const card = element.closest('.card');
        card.style.animation = 'shake 0.4s ease';
        setTimeout(() => card.style.animation = '', 400);
    }

    // الانتقال لإنشاء حساب
    toSignupBtn.addEventListener('click', () => {
        loginForm.classList.add('hidden');
        loginError.style.display = 'none';
        setTimeout(() => {
            loginForm.style.display = 'none';
            signupForm.style.display = 'block';
            setTimeout(() => {
                signupForm.classList.remove('hidden');
                signupForm.style.opacity = '1';
                signupForm.style.transform = 'scale(1)';
            }, 50);
        }, 300);
    });

    // العودة لتسجيل الدخول
    toLoginBtn.addEventListener('click', () => {
        signupForm.classList.add('hidden');
        signupError.style.display = 'none';
        setTimeout(() => {
            signupForm.style.display = 'none';
            loginForm.style.display = 'block';
            setTimeout(() => {
                loginForm.classList.remove('hidden');
                loginForm.style.opacity = '1';
                loginForm.style.transform = 'scale(1)';
            }, 50);
        }, 300);
    });

    const forgotPasswordForm = document.getElementById('forgot-password-form');
    const toForgotPasswordBtn = document.getElementById('to-forgot-password');
    const forgotToLoginBtn = document.getElementById('forgot-to-login');
    const forgotError = document.getElementById('forgot-error');
    const verifyEmailBtn = document.getElementById('verify-email-btn');
    const resetPasswordBtn = document.getElementById('reset-password-btn');
    
    // الانتقال لاستعادة كلمة المرور
    if (toForgotPasswordBtn) {
        toForgotPasswordBtn.addEventListener('click', (e) => {
            e.preventDefault();
            loginForm.classList.add('hidden');
            loginError.style.display = 'none';
            setTimeout(() => {
                loginForm.style.display = 'none';
                forgotPasswordForm.style.display = 'block';
                setTimeout(() => {
                    forgotPasswordForm.classList.remove('hidden');
                    forgotPasswordForm.style.opacity = '1';
                    forgotPasswordForm.style.transform = 'scale(1)';
                }, 50);
            }, 300);
        });
    }

    // العودة من استعادة كلمة المرور لتسجيل الدخول
    if (forgotToLoginBtn) {
        forgotToLoginBtn.addEventListener('click', () => {
            forgotPasswordForm.classList.add('hidden');
            forgotError.style.display = 'none';
            setTimeout(() => {
                forgotPasswordForm.style.display = 'none';
                loginForm.style.display = 'block';
                
                // إعادة تعيين نموذج استعادة كلمة المرور ليعود كما كان
                document.getElementById('forgot-step-2').style.display = 'none';
                if (document.getElementById('forgot-success-msg')) {
                    document.getElementById('forgot-success-msg').style.display = 'none';
                }
                document.getElementById('forgot-step-1').style.display = 'block';
                document.getElementById('forgot-email').value = '';
                document.getElementById('new-password').value = '';

                setTimeout(() => {
                    loginForm.classList.remove('hidden');
                    loginForm.style.opacity = '1';
                    loginForm.style.transform = 'scale(1)';
                }, 50);
            }, 300);
        });
    }

    // التحقق من البريد الإلكتروني
    if (verifyEmailBtn) {
        verifyEmailBtn.addEventListener('click', async () => {
            const email = document.getElementById('forgot-email').value;
            forgotError.style.display = 'none';

            if (!email) {
                showError(forgotError, 'يرجى إدخال البريد الإلكتروني');
                return;
            }

            const formData = new FormData();
            formData.append('email', email);
            formData.append('action', 'verify_email');

            const originalBtnContent = verifyEmailBtn.innerHTML;
            verifyEmailBtn.innerHTML = '<i class="fas fa-circle-notch fa-spin"></i> جاري الإرسال...';
            verifyEmailBtn.disabled = true;
            verifyEmailBtn.style.opacity = '1';
            verifyEmailBtn.style.background = '#1e293b';
            verifyEmailBtn.style.color = '#ffffff';
            verifyEmailBtn.style.cursor = 'wait';

            try {
                const response = await fetch('../config/reset_password.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'email_sent') {
                    document.getElementById('forgot-step-1').style.display = 'none';
                    document.getElementById('forgot-success-msg').style.display = 'block';
                } else if (data.status === 'success') {
                    document.getElementById('forgot-step-1').style.display = 'none';
                    document.getElementById('forgot-step-2').style.display = 'block';
                } else {
                    showError(forgotError, data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                showError(forgotError, 'حدث خطأ أثناء الاتصال بالخادم');
            } finally {
                verifyEmailBtn.innerHTML = originalBtnContent;
                verifyEmailBtn.disabled = false;
                verifyEmailBtn.style.opacity = '1';
                verifyEmailBtn.style.background = '';
                verifyEmailBtn.style.color = '';
                verifyEmailBtn.style.cursor = '';
            }
        });
    }

    // حفظ كلمة المرور الجديدة
    if (resetPasswordBtn) {
        resetPasswordBtn.addEventListener('click', async () => {
            const email = document.getElementById('forgot-email').value;
            const newPassword = document.getElementById('new-password').value;
            forgotError.style.display = 'none';

            const token = resetPasswordBtn.dataset.token || '';

            if (!newPassword) {
                showError(forgotError, 'يرجى إدخال كلمة المرور الجديدة');
                return;
            }

            const formData = new FormData();
            formData.append('new_password', newPassword);
            formData.append('token', token);
            formData.append('action', 'reset_password');

            try {
                const response = await fetch('../config/reset_password.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await response.json();

                if (data.status === 'success') {
                    alert('تم تغيير كلمة المرور بنجاح. يمكنك الآن تسجيل الدخول.');
                    forgotToLoginBtn.click();
                    // Reset forms
                    document.getElementById('forgot-step-2').style.display = 'none';
                    document.getElementById('forgot-step-1').style.display = 'block';
                    document.getElementById('forgot-email').value = '';
                    document.getElementById('new-password').value = '';
                } else {
                    showError(forgotError, data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                showError(forgotError, 'حدث خطأ أثناء الاتصال بالخادم');
            }
        });
    }

    // معالجة تسجيل الدخول
    loginBtn.addEventListener('click', async () => {
        const username = document.getElementById('login-username').value;
        const password = document.getElementById('login-password').value;

        loginError.style.display = 'none';

        if (!username || !password) {
            showError(loginError, 'يرجى إدخال اسم المستخدم وكلمة المرور');
            return;
        }

        const formData = new FormData();
        formData.append('username', username);
        formData.append('password', password);

        try {
            const response = await fetch('../config/login_handler.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.status === 'success') {
                if (data.role_id == 1 || data.role_id == 3) {
                    window.location.href = '../config/dashboard.html';
                } else {
                    window.location.href = '../user_dashboard.html';
                }
            } else {
                showError(loginError, data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            showError(loginError, 'حدث خطأ أثناء الاتصال بالخادم');
        }
    });

    // معالجة إنشاء حساب
    signupBtn.addEventListener('click', async () => {
        const fullname = document.getElementById('signup-fullname').value;
        const username = document.getElementById('signup-username').value;
        const email = document.getElementById('signup-email').value;
        const phone = document.getElementById('signup-phone').value;
        const password = document.getElementById('signup-password').value;

        signupError.style.display = 'none';

        if (!fullname || !username || !email || !password) {
            showError(signupError, 'يرجى تعبئة الحقول المطلوبة');
            return;
        }

        const formData = new FormData();
        formData.append('fullname', fullname);
        formData.append('username', username);
        formData.append('email', email);
        formData.append('phone', phone);
        formData.append('password', password);

        try {
            const response = await fetch('../config/signup_handler.php', {
                method: 'POST',
                body: formData
            });
            const data = await response.json();

            if (data.status === 'success') {
                alert('تم إنشاء الحساب بنجاح، يمكنك الآن تسجيل الدخول');
                toLoginBtn.click();
            } else {
                showError(signupError, data.message);
            }
        } catch (error) {
            console.error('Error:', error);
            showError(signupError, 'حدث خطأ أثناء الاتصال بالخادم');
        }
    });

    // التحقق من المعلمات في الرابط لعرض نموذج إنشاء الحساب مباشرة
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get('action') === 'signup') {
        if (loginForm && signupForm) {
            loginForm.classList.add('hidden');
            loginForm.style.display = 'none';
            signupForm.style.display = 'block';
            setTimeout(() => {
                signupForm.classList.remove('hidden');
                signupForm.style.opacity = '1';
                signupForm.style.transform = 'scale(1)';
            }, 50);
        }
    }

    // التحقق من المعلمات لاستعادة كلمة المرور
    if (urlParams.get('action') === 'reset' && urlParams.get('token')) {
        if (loginForm && forgotPasswordForm) {
            loginForm.classList.add('hidden');
            loginForm.style.display = 'none';
            forgotPasswordForm.style.display = 'block';
            document.getElementById('forgot-step-1').style.display = 'none';
            document.getElementById('forgot-step-2').style.display = 'block';
            setTimeout(() => {
                forgotPasswordForm.classList.remove('hidden');
                forgotPasswordForm.style.opacity = '1';
                forgotPasswordForm.style.transform = 'scale(1)';
            }, 50);
            
            if (resetPasswordBtn) {
                resetPasswordBtn.dataset.token = urlParams.get('token');
            }
        }
    }
});
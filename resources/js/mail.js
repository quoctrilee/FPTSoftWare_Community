document.addEventListener('DOMContentLoaded', () => {
    const slider = document.getElementById('card-slider');
    const cardPersonal = document.getElementById('card-personal');
    const cardAccount = document.getElementById('card-account');
    const toAccountBtn = document.getElementById('to-account-card');
    const backBtn = document.getElementById('back-to-personal');
    const submitBtn = document.getElementById('submit-register');

    const verificationModal = document.getElementById('verificationModal');
    const verifyButton = document.getElementById('verifyButton');
    const verificationError = document.getElementById('verification-error');
    const verificationCodeInput = document.getElementById('verification-code');

    function goToSlide(index) {
        if (!slider) return;
        const offset = index * -100; // percentage
        slider.style.transform = `translateX(${offset}%)`;
    }

    function openModal() {
        if (verificationModal) {
            verificationModal.classList.remove('hidden');
        }
    }
    function closeModal() {
        if (verificationModal) {
            verificationModal.classList.add('hidden');
        }
    }

    toAccountBtn && toAccountBtn.addEventListener('click', () => {
        // validate personal fields quickly on client
        const name = document.getElementById('name').value.trim();
        const birthday = document.getElementById('birthday').value.trim();
        const location = document.getElementById('location').value.trim();
        if (!name || !birthday || !location) {
            alert('Vui lòng nhập đủ thông tin cá nhân.');
            return;
        }
        goToSlide(1);
    });

    backBtn && backBtn.addEventListener('click', () => {
        goToSlide(0);
    });

    submitBtn && submitBtn.addEventListener('click', async () => {
        // collect all fields
        const payload = {
            name: document.getElementById('name').value.trim(),
            username: document.getElementById('username').value.trim(),
            email: document.getElementById('email').value.trim(),
            password: document.getElementById('password').value,
            password_confirmation: document.getElementById('password_confirmation').value,
            birthday: document.getElementById('birthday').value,
            location: document.getElementById('location').value
        };

        // quick check
        if (!payload.name || !payload.username || !payload.email || !payload.password || !payload.password_confirmation || !payload.birthday || !payload.location) {
            alert('Vui lòng nhập đầy đủ thông tin ở cả 2 thẻ.');
            return;
        }

        try {
            const res = await fetch(window.routes?.register ?? '/register', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value
                },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.status === 'verification_required') {
                openModal();
                // attach verify handler for this email
                const email = data.email;
                verifyButton.onclick = async () => {
                    verificationError && verificationError.classList.add('hidden');
                    const code = verificationCodeInput.value.trim();
                    if (!code) {
                        verificationError.textContent = 'Vui lòng nhập mã xác thực';
                        verificationError.classList.remove('hidden');
                        return;
                    }
                    const verifyRes = await fetch(window.routes?.verifyEmail ?? '/verify-email', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value
                        },
                        body: JSON.stringify({ email, verification_code: code })
                    });
                    const verifyData = await verifyRes.json();
                    if (verifyData.status === 'success') {
                        closeModal();
                        alert('Đăng ký thành công! Hãy đăng nhập.');
                        window.location.href = (window.routes && window.routes.login) || '/login';
                    } else {
                        verificationError.textContent = verifyData.message || 'Mã xác thực không hợp lệ';
                        verificationError.classList.remove('hidden');
                    }
                };
            } else {
                alert(data.message || 'Đã có lỗi xảy ra');
            }
        } catch (e) {
            alert('Không thể gửi yêu cầu. Vui lòng thử lại.');
        }
    });
});



document.getElementById('signupForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        first_name: document.getElementById('first_name').value,
        last_name: document.getElementById('last_name').value,
        username: document.getElementById('username').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        dob: document.getElementById('dob').value || null,
        role: document.getElementById('role').value
    };
    
    // Client-side validation
    if (!formData.first_name || !formData.last_name || !formData.username || 
        !formData.email || !formData.password || !formData.role) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please fill in all required fields'
        });
        return;
    }
    
    if (formData.password.length < 8) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Password must be at least 8 characters long'
        });
        return;
    }
    
    try {
        const response = await fetch('/auth/signup.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Account Created!',
                text: 'Your account has been created successfully',
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                window.location.href = '/login.html';
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Signup Failed',
                text: data.message || 'An error occurred'
            });
        }
    } catch (error) {
        console.error('Signup error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An error occurred. Please try again.'
        });
    }
});
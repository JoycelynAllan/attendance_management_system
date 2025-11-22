document.getElementById('loginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const username = document.getElementById('username').value;
    const password = document.getElementById('password').value;
    
    // Client-side validation
    if (!username || !password) {
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            text: 'Please fill in all fields'
        });
        return;
    }
    
    try {
        const response = await fetch('/auth/login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ username, password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Login Successful',
                text: `Welcome back, ${data.first_name}!`,
                timer: 2000,
                showConfirmButton: false
            }).then(() => {
                // Redirect based on role
                if (data.role === 'faculty') {
                    window.location.href = '/dashboard/faculty_dashboard.php';
                } else if (data.role === 'student') {
                    window.location.href = '/dashboard/student_dashboard.php';
                } else {
                    window.location.href = '/index.php';
                }
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Login Failed',
                text: data.message || 'Invalid credentials'
            });
        }
    } catch (error) {
        console.error('Login error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An error occurred. Please try again.'
        });
    }
});
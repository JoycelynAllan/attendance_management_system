// Handle create course form
document.getElementById('createCourseForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const formData = {
        course_code: document.getElementById('course_code').value,
        course_name: document.getElementById('course_name').value,
        description: document.getElementById('description').value,
        credit_hours: document.getElementById('credit_hours').value
    };
    
    try {
        const response = await fetch('/dashboard/components/create_course.php', {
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
                title: 'Course Created',
                text: data.message,
                timer: 2000
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Creation Failed',
                text: data.message
            });
        }
    } catch (error) {
        console.error('Create course error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An error occurred. Please try again.'
        });
    }
});

// Handle approve/reject enrollment requests
document.addEventListener('DOMContentLoaded', () => {
    // Approve buttons
    const approveButtons = document.querySelectorAll('.approve-btn');
    approveButtons.forEach(btn => {
        btn.addEventListener('click', async function() {
            const auditId = this.getAttribute('data-audit-id');
            
            const result = await Swal.fire({
                title: 'Approve Request',
                text: 'Approve this student enrollment?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, approve',
                cancelButtonText: 'Cancel'
            });
            
            if (result.isConfirmed) {
                await manageRequest('approve', auditId);
            }
        });
    });
    
    // Reject buttons
    const rejectButtons = document.querySelectorAll('.reject-btn');
    rejectButtons.forEach(btn => {
        btn.addEventListener('click', async function() {
            const auditId = this.getAttribute('data-audit-id');
            
            const result = await Swal.fire({
                title: 'Reject Request',
                text: 'Reject this student enrollment?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, reject',
                cancelButtonText: 'Cancel'
            });
            
            if (result.isConfirmed) {
                await manageRequest('reject', auditId);
            }
        });
    });
});

async function manageRequest(action, auditId) {
    try {
        const response = await fetch('/dashboard/components/manage_requests.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ action, audit_id: auditId })
        });
        
        const data = await response.json();
        
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Success',
                text: data.message,
                timer: 2000
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Failed',
                text: data.message
            });
        }
    } catch (error) {
        console.error('Manage request error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'An error occurred. Please try again.'
        });
    }
}
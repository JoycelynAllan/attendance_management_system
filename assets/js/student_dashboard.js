// Handle join course requests
document.addEventListener('DOMContentLoaded', () => {
    const joinButtons = document.querySelectorAll('.join-course-btn');
    
    joinButtons.forEach(btn => {
        btn.addEventListener('click', async function() {
            const courseId = this.getAttribute('data-course-id');
            
            const result = await Swal.fire({
                title: 'Join Course',
                text: 'Send a request to join this course?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Yes, send request',
                cancelButtonText: 'Cancel'
            });
            
            if (result.isConfirmed) {
                try {
                    const response = await fetch('/dashboard/components/join_course.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ course_id: courseId })
                    });
                    
                    const data = await response.json();
                    
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Request Sent',
                            text: data.message,
                            timer: 2000
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Request Failed',
                            text: data.message
                        });
                    }
                } catch (error) {
                    console.error('Join course error:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An error occurred. Please try again.'
                    });
                }
            }
        });
    });
});
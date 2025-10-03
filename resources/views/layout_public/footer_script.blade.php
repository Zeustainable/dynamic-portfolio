<!-- =================================== JAVASCRIPT | BOOTSTRAP & POPPER ================================== -->

<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
<script type="text/javascript" src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- ======================================== JAVASCRIPT | IZITOAST ======================================= -->

<script type="text/javascript" src="/assets/js/Default/Izi_toast_script.js" defer></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/izitoast@1.4.0/dist/js/iziToast.min.js"></script>

<!-- ====================================== JAVASCRIPT | BACK TO TOP ====================================== -->

<script type="text/javascript" src="/assets/js/Default/Default_script.js"></script>

<!-- ======================================== JAVASCRIPT | CONTACT ======================================== -->

<script type="text/javascript" src="/assets/js/Home/Contact_script.js" defer></script>
<script type="text/javascript" src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>
<script>
    document.getElementById('contactForm').addEventListener('submit', async function(e) {
        e.preventDefault();
        
        const submitBtn = document.getElementById('submitBtn');
        const btnText = document.getElementById('btnText');
        const btnSpinner = document.getElementById('btnSpinner');
        
        // Disable button and show loading
        submitBtn.disabled = true;
        btnText.classList.add('d-none');
        btnSpinner.classList.remove('d-none');
        
        // Get form data
        const formData = {
            fullName: document.getElementById('fullName').value,
            email: document.getElementById('email').value,
            subject: document.getElementById('subject').value,
            message: document.getElementById('message').value
        };
        
        try {
            const response = await emailjs.send(
                'service_rdas282',
                'template_f51lk8n',
                {
                    from_name: formData.fullName,
                    from_email: formData.email,
                    subject: formData.subject,
                    message: formData.message,
                    time: new Date().toLocaleString()
                },
                '136smFUKKk4wsT3HD'
            );
            
            showToast('success', 'Message Sent!', 'I\'ll get back to you soon.');
            
            // Reset form
            document.getElementById('contactForm').reset();
            
        } catch (error) {
            showToast('error', 'Failed!', 'Could not send message. Please try again later.');
            console.error('Error:', error);
        } finally {
            submitBtn.disabled = false;
            btnText.classList.remove('d-none');
            btnSpinner.classList.add('d-none');
        }
    });
</script>

<!-- ====================================================================================================== -->
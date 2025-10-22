/**
 * Script JavaScript pour le formulaire de contact
 */

document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contact-form');
    if (!form) {
        console.log('Formulaire de contact non trouvé');
        return;
    }
    
    console.log('Script de contact chargé');
    
    const successMessage = document.getElementById('form-success');
    const errorMessage = document.getElementById('form-error');
    
    // Vérifier que contact_ajax est disponible
    if (typeof contact_ajax === 'undefined') {
        console.error('contact_ajax non défini - vérifiez wp_localize_script');
        return;
    }
    
    // Validation en temps réel
    const inputs = form.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('blur', validateField);
        input.addEventListener('input', clearFieldError);
    });
    
    function validateField(e) {
        const field = e.target;
        const value = field.value.trim();
        
        // Supprimer les erreurs précédentes
        clearFieldError(e);
        
        // Validation selon le type de champ
        if (field.hasAttribute('required') && !value) {
            showFieldError(field, contact_ajax.messages.required);
            return false;
        }
        
        if (field.type === 'email' && value) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                showFieldError(field, contact_ajax.messages.email_invalid);
                return false;
            }
        }
        
        if (field.type === 'tel' && value) {
            const phoneRegex = /^[\d\s\-\+\(\)\.]{10,}$/;
            if (!phoneRegex.test(value)) {
                showFieldError(field, contact_ajax.messages.phone_invalid);
                return false;
            }
        }
        
        return true;
    }
    
    function showFieldError(field, message) {
        field.style.borderColor = 'var(--contact-danger)';
        
        // Créer ou mettre à jour le message d'erreur
        let errorElement = field.parentNode.querySelector('.field-error');
        if (!errorElement) {
            errorElement = document.createElement('small');
            errorElement.className = 'field-error';
            errorElement.style.color = 'var(--contact-danger)';
            errorElement.style.fontSize = '0.8rem';
            errorElement.style.marginTop = '5px';
            errorElement.style.display = 'block';
            field.parentNode.appendChild(errorElement);
        }
        errorElement.textContent = message;
    }
    
    function clearFieldError(e) {
        const field = e.target;
        field.style.borderColor = '';
        
        const errorElement = field.parentNode.querySelector('.field-error');
        if (errorElement) {
            errorElement.remove();
        }
    }
    
    // Soumission du formulaire via AJAX
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        
        console.log('Soumission du formulaire');
        
        // Masquer les messages précédents
        successMessage.classList.remove('show');
        errorMessage.classList.remove('show');
        
        // Valider tous les champs
        let isValid = true;
        inputs.forEach(input => {
            if (!validateField({ target: input })) {
                isValid = false;
            }
        });
        
        if (!isValid) {
            errorMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + contact_ajax.messages.error;
            errorMessage.classList.add('show');
            errorMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }
        
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        
        // État de chargement
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + contact_ajax.messages.sending;
        
        // Préparer les données du formulaire
        const formData = new FormData(form);
        formData.append('action', 'contact_form_submit');
        formData.append('contact_nonce', contact_ajax.nonce);
        
        console.log('Envoi vers:', contact_ajax.ajax_url);
        
        // Envoyer via AJAX
        fetch(contact_ajax.ajax_url, {
            method: 'POST',
            body: formData,
            credentials: 'same-origin'
        })
        .then(response => {
            console.log('Réponse reçue:', response);
            if (!response.ok) {
                throw new Error('Erreur réseau: ' + response.status);
            }
            return response.json();
        })
        .then(data => {
            console.log('Données reçues:', data);
            if (data.success) {
                // Succès
                successMessage.innerHTML = '<i class="fas fa-check-circle"></i> ' + data.data.message;
                successMessage.classList.add('show');
                successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
                form.reset();
                
                // Masquer le message après 5 secondes
                setTimeout(() => {
                    successMessage.classList.remove('show');
                }, 5000);
            } else {
                // Erreur
                const errorMsg = data.data.messages ? data.data.messages.join(' ') : data.data.message;
                errorMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + errorMsg;
                errorMessage.classList.add('show');
                errorMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            errorMessage.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + contact_ajax.messages.error;
            errorMessage.classList.add('show');
            errorMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
        })
        .finally(() => {
            // Restaurer le bouton
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        });
    });
    
    // Animation au scroll pour les éléments de contact
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observer les cartes de la sidebar
    document.querySelectorAll('.sidebar-card').forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});

// Gestion du redimensionnement pour l'accessibilité
window.addEventListener('resize', function() {
    // Ajuster la hauteur de la textarea sur mobile
    const textarea = document.getElementById('contact_message');
    if (textarea) {
        if (window.innerWidth < 768) {
            textarea.style.minHeight = '120px';
        } else {
            textarea.style.minHeight = '140px';
        }
    }
});
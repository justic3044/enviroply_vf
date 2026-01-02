
// --- PUBLIC MODAL LOGIC ---
function getServiceById(id) {
    if(typeof serviceDataPHP !== 'undefined') {
        return serviceDataPHP.find(item => item.id === id);
    }
    return null;
}

function openServiceModal(id) {
    const service = getServiceById(id);
    if (service) {
        document.getElementById('serviceModalTitle').innerText = service.title;
        document.getElementById('serviceModalBody').innerText = service.long_desc || service.short_desc;
        
        const listContainer = document.getElementById('serviceModalList');
        listContainer.innerHTML = '';
        
        if (service.features && Array.isArray(service.features)) {
            service.features.forEach(feat => {
                listContainer.innerHTML += `<li class="list-group-item"><i class="fas fa-check text-success me-2"></i>${feat}</li>`;
            });
        }
        new bootstrap.Modal(document.getElementById('serviceModal')).show();
    }
}

// --- LOGIN / NAVBAR LOGIC ---
function handleLogin(e) {
    e.preventDefault();
    const u = document.getElementById('username').value;
    const p = document.getElementById('password').value;

    if (u === 'admin' && p === 'admin123') {
        activateAdminMode();
        const modalEl = document.getElementById('loginModal');
        const modalInstance = bootstrap.Modal.getInstance(modalEl);
        modalInstance.hide();
    } else {
        document.getElementById('login-error').classList.remove('d-none');
    }
}

function activateAdminMode() {
    document.getElementById('public-website').classList.add('d-none');
    document.getElementById('admin-panel').style.display = 'block';
    
    // Toggle Navbars
    document.getElementById('public-nav').classList.add('d-none');
    document.getElementById('admin-nav').classList.remove('d-none');
}

function logout() {
    document.getElementById('public-website').classList.remove('d-none');
    document.getElementById('admin-panel').style.display = 'none';

    // Toggle Navbars Back
    document.getElementById('public-nav').classList.remove('d-none');
    document.getElementById('admin-nav').classList.add('d-none');

    document.getElementById('username').value = '';
    document.getElementById('password').value = '';
    document.getElementById('login-error').classList.add('d-none');
}

// --- ADMIN: ADD SERVICE LOGIC ---
function addServiceFromModal() {
    const title = document.getElementById('new_svc_title').value;
    const shortDesc = document.getElementById('new_svc_short').value;
    const longDesc = document.getElementById('new_svc_long').value;
    const features = document.getElementById('new_svc_features').value;

    if(!title) {
        alert("Title is required.");
        return;
    }

    // Auto-generate ID: svc_ + timestamp + random
    const id = 'svc_' + Date.now() + '_' + Math.floor(Math.random() * 1000);

    const container = document.getElementById('services-container');
    const newIndex = container.children.length;

    const template = `
    <div class="card mb-3 shadow-sm border-0 service-item">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <span class="fw-bold text-secondary service-number">New Service</span>
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeService(this)">
                <i class="fas fa-trash-alt"></i>
            </button>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small text-muted">System ID</label>
                    <input type="text" name="services[${newIndex}][id]" class="form-control fw-bold" value="${id}" readonly style="background-color: #e9ecef; font-family: monospace;">
                </div>
                <div class="col-md-8">
                    <label class="form-label small text-muted">Service Title</label>
                    <input type="text" name="services[${newIndex}][title]" class="form-control fw-bold" value="${title}">
                </div>
                <div class="col-12">
                    <label class="form-label small text-muted">Short Description</label>
                    <input type="text" name="services[${newIndex}][short_desc]" class="form-control" value="${shortDesc}">
                </div>
                <div class="col-12">
                    <label class="form-label small text-muted">Long Description</label>
                    <textarea name="services[${newIndex}][long_desc]" class="form-control" rows="2">${longDesc}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label small text-muted">Features List (One per line)</label>
                    <textarea name="services[${newIndex}][features_text]" class="form-control font-monospace text-secondary" rows="4">${features}</textarea>
                </div>
            </div>
        </div>
    </div>`;

    container.insertAdjacentHTML('beforeend', template);
    reindexServices(); 

    const modalEl = document.getElementById('addServiceModal');
    const modalInstance = bootstrap.Modal.getInstance(modalEl);
    modalInstance.hide();
    document.getElementById('addServiceForm').reset();
}

function removeService(btn) {
    if(confirm('Are you sure you want to delete this service?')) {
        btn.closest('.service-item').remove();
        reindexServices();
    }
}

function reindexServices() {
    const items = document.querySelectorAll('.service-item');
    items.forEach((item, index) => {
        item.querySelector('.service-number').innerText = `Service #${index + 1}`;
        item.querySelectorAll('input, textarea').forEach(input => {
             const name = input.getAttribute('name');
             if(name) {
                 const newName = name.replace(/services\[\d+\]/, `services[${index}]`);
                 input.setAttribute('name', newName);
             }
        });
    });
}

window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('status') && urlParams.get('status') === 'saved') {
        activateAdminMode();
        window.history.replaceState({}, document.title, window.location.pathname);
        alert('Content saved successfully!');
    }
});

// Manipulação do upload de arquivo
const fileInput = document.getElementById('curriculo');
const fileLabel = document.getElementById('fileName');
const form = document.getElementById('curriculoForm');
const successMessage = document.getElementById('successMessage');

// Atualizar nome do arquivo quando selecionado
fileInput.addEventListener('change', function(e) {
    if (this.files && this.files.length > 0) {
        const fileName = this.files[0].name;
        const fileSize = (this.files[0].size / 1024 / 1024).toFixed(2);
        
        // Validar tamanho do arquivo (máximo 5MB)
        if (fileSize > 5) {
            alert('O arquivo é muito grande! Máximo permitido: 5MB');
            this.value = '';
            fileLabel.textContent = 'Clique para selecionar ou arraste seu arquivo';
            return;
        }
        
        fileLabel.textContent = `✓ ${fileName} (${fileSize}MB)`;
        fileLabel.style.color = '#28a745';
    }
});

// Drag and Drop
const fileUploadArea = document.querySelector('.file-upload');

fileUploadArea.addEventListener('dragover', function(e) {
    e.preventDefault();
    this.style.backgroundColor = '#ffe8d6';
});

fileUploadArea.addEventListener('dragleave', function(e) {
    e.preventDefault();
    this.style.backgroundColor = '';
});

fileUploadArea.addEventListener('drop', function(e) {
    e.preventDefault();
    this.style.backgroundColor = '';
    
    const files = e.dataTransfer.files;
    if (files && files.length > 0) {
        fileInput.files = files;
        
       
        const event = new Event('change', { bubbles: true });
        fileInput.dispatchEvent(event);
    }
});


form.addEventListener('submit', function(e) {
    e.preventDefault();
    
    
    const areas = document.querySelectorAll('input[name="area"]:checked');
    if (areas.length === 0) {
        alert('Por favor, selecione pelo menos uma área de interesse');
        return;
    }
    
    
    if (!fileInput.files || fileInput.files.length === 0) {
        alert('Por favor, selecione um arquivo de currículo');
        return;
    }
    
   
    const fileSize = fileInput.files[0].size / 1024 / 1024;
    if (fileSize > 5) {
        alert('O arquivo é muito grande! Máximo permitido: 5MB');
        return;
    }
    
    
    const validExtensions = ['pdf', 'doc', 'docx'];
    const fileName = fileInput.files[0].name;
    const fileExtension = fileName.split('.').pop().toLowerCase();
    
    if (!validExtensions.includes(fileExtension)) {
        alert('Tipo de arquivo inválido! Aceitos: PDF, DOC, DOCX');
        return;
    }
    
   
    submitForm();
});

function submitForm() {
    
    form.style.display = 'none';
    successMessage.style.display = 'block';
    
   
    successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
    
  
    setTimeout(() => {
        form.reset();
        fileLabel.textContent = 'Clique para selecionar ou arraste seu arquivo';
        fileLabel.style.color = '#0c0e34';
        form.style.display = 'flex';
        successMessage.style.display = 'none';
    }, 3000);
}

// Validação em tempo real de email
const emailInput = document.getElementById('email');
emailInput.addEventListener('blur', function() {
    const email = this.value;
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    
    if (email && !emailRegex.test(email)) {
        this.style.borderColor = '#dc3545';
        this.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.1)';
    } else {
        this.style.borderColor = '#e0e0e0';
        this.style.boxShadow = 'none';
    }
});


const telefoneInput = document.getElementById('telefone');
telefoneInput.addEventListener('input', function() {
    let value = this.value.replace(/\D/g, '');
    
    if (value.length > 0) {
        if (value.length <= 2) {
            value = `(${value}`;
        } else if (value.length <= 6) {
            value = `(${value.slice(0, 2)}) ${value.slice(2)}`;
        } else if (value.length <= 10) {
            value = `(${value.slice(0, 2)}) ${value.slice(2, 6)}-${value.slice(6)}`;
        } else {
            value = `(${value.slice(0, 2)}) ${value.slice(2, 7)}-${value.slice(7, 11)}`;
        }
    }
    
    this.value = value;
});

const inputs = document.querySelectorAll('input, select, textarea');
inputs.forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.01)';
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
    });
});

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href !== '#' && document.querySelector(href)) {
            e.preventDefault();
            document.querySelector(href).scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});


console.log('Página de Currículos BrasLuz carregada com sucesso!');

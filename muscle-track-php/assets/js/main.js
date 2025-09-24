// Funções utilitárias globais
window.MuscleTrack = {
    // Configurações
    config: {
        apiBase: window.location.origin + '/api/',
        sessionId: null
    },
    
    // Inicialização
    init: function() {
        this.setupEventListeners();
        this.loadSessionId();
    },
    
    // Carregar session ID do PHP
    loadSessionId: function() {
        // O session ID será passado via PHP quando necessário
        const sessionMeta = document.querySelector('meta[name="session-id"]');
        if (sessionMeta) {
            this.config.sessionId = sessionMeta.content;
        }
    },
    
    // Event listeners globais
    setupEventListeners: function() {
        // Fechar alerts clicáveis
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('alert-close')) {
                e.target.closest('.alert').remove();
            }
        });
        
        // Confirmação para ações destrutivas
        document.addEventListener('click', function(e) {
            if (e.target.hasAttribute('data-confirm')) {
                const message = e.target.getAttribute('data-confirm');
                if (!confirm(message)) {
                    e.preventDefault();
                    return false;
                }
            }
        });
        
        // Auto-hide alerts após 5 segundos
        document.querySelectorAll('.alert').forEach(function(alert) {
            if (!alert.classList.contains('alert-permanent')) {
                setTimeout(function() {
                    alert.style.opacity = '0';
                    setTimeout(function() {
                        if (alert.parentNode) {
                            alert.remove();
                        }
                    }, 300);
                }, 5000);
            }
        });
    },
    
    // Utilitários de API
    api: {
        request: function(endpoint, options = {}) {
            const url = MuscleTrack.config.apiBase + endpoint;
            const defaultOptions = {
                headers: {
                    'Content-Type': 'application/json'
                }
            };
            
            const finalOptions = Object.assign(defaultOptions, options);
            
            return fetch(url, finalOptions)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .catch(error => {
                    console.error('API Error:', error);
                    throw error;
                });
        },
        
        get: function(endpoint) {
            return this.request(endpoint, { method: 'GET' });
        },
        
        post: function(endpoint, data) {
            return this.request(endpoint, {
                method: 'POST',
                body: JSON.stringify(data)
            });
        },
        
        put: function(endpoint, data) {
            return this.request(endpoint, {
                method: 'PUT',
                body: JSON.stringify(data)
            });
        },
        
        delete: function(endpoint) {
            return this.request(endpoint, { method: 'DELETE' });
        }
    },
    
    // Utilitários de UI
    ui: {
        showAlert: function(message, type = 'info') {
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            alertDiv.innerHTML = `
                <span>${message}</span>
                <button class="alert-close" style="float: right; background: none; border: none; font-size: 1.2em; cursor: pointer;">&times;</button>
            `;
            
            const container = document.querySelector('.container') || document.body;
            container.insertBefore(alertDiv, container.firstChild);
            
            // Auto-hide após 5 segundos
            setTimeout(function() {
                alertDiv.style.opacity = '0';
                setTimeout(function() {
                    if (alertDiv.parentNode) {
                        alertDiv.remove();
                    }
                }, 300);
            }, 5000);
        },
        
        showLoading: function(element) {
            if (element) {
                element.disabled = true;
                element.innerHTML = '<span>Carregando...</span>';
            }
        },
        
        hideLoading: function(element, originalText) {
            if (element) {
                element.disabled = false;
                element.innerHTML = originalText;
            }
        },
        
        formatDate: function(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('pt-BR');
        },
        
        formatDateTime: function(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('pt-BR') + ' ' + date.toLocaleTimeString('pt-BR', { hour: '2-digit', minute: '2-digit' });
        },
        
        formatDuration: function(minutes) {
            const hours = Math.floor(minutes / 60);
            const mins = minutes % 60;
            
            if (hours > 0) {
                return `${hours}h ${mins}m`;
            }
            return `${mins}m`;
        }
    },
    
    // Utilitários de formulário
    form: {
        serialize: function(form) {
            const formData = new FormData(form);
            const data = {};
            
            for (let [key, value] of formData.entries()) {
                data[key] = value;
            }
            
            return data;
        },
        
        validate: {
            email: function(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            },
            
            phone: function(phone) {
                const cleaned = phone.replace(/\D/g, '');
                return cleaned.length >= 10 && cleaned.length <= 11;
            },
            
            required: function(value) {
                return value && value.trim().length > 0;
            },
            
            minLength: function(value, min) {
                return value && value.length >= min;
            },
            
            maxLength: function(value, max) {
                return !value || value.length <= max;
            },
            
            number: function(value, min = null, max = null) {
                const num = parseFloat(value);
                if (isNaN(num)) return false;
                if (min !== null && num < min) return false;
                if (max !== null && num > max) return false;
                return true;
            }
        }
    },
    
    // Utilitários de localStorage
    storage: {
        set: function(key, value) {
            try {
                localStorage.setItem(key, JSON.stringify(value));
                return true;
            } catch (e) {
                console.error('Storage error:', e);
                return false;
            }
        },
        
        get: function(key, defaultValue = null) {
            try {
                const item = localStorage.getItem(key);
                return item ? JSON.parse(item) : defaultValue;
            } catch (e) {
                console.error('Storage error:', e);
                return defaultValue;
            }
        },
        
        remove: function(key) {
            try {
                localStorage.removeItem(key);
                return true;
            } catch (e) {
                console.error('Storage error:', e);
                return false;
            }
        },
        
        clear: function() {
            try {
                localStorage.clear();
                return true;
            } catch (e) {
                console.error('Storage error:', e);
                return false;
            }
        }
    }
};

// Inicializar quando o DOM estiver pronto
document.addEventListener('DOMContentLoaded', function() {
    MuscleTrack.init();
});

// Funções específicas para páginas

// Dashboard
if (window.location.pathname.includes('dashboard.php')) {
    document.addEventListener('DOMContentLoaded', function() {
        // Atualizar estatísticas periodicamente
        setInterval(function() {
            // Implementar atualização automática se necessário
        }, 300000); // 5 minutos
    });
}

// Progress
if (window.location.pathname.includes('progress.php')) {
    document.addEventListener('DOMContentLoaded', function() {
        // Animações para gráficos
        const progressBars = document.querySelectorAll('.progress-fill');
        progressBars.forEach(function(bar) {
            const width = bar.style.width;
            bar.style.width = '0%';
            setTimeout(function() {
                bar.style.transition = 'width 1s ease-in-out';
                bar.style.width = width;
            }, 100);
        });
    });
}

// Profile
if (window.location.pathname.includes('profile.php')) {
    document.addEventListener('DOMContentLoaded', function() {
        // Máscara para telefone
        const phoneInput = document.getElementById('phone');
        if (phoneInput) {
            phoneInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/\D/g, '');
                
                if (value.length >= 11) {
                    value = value.replace(/(\d{2})(\d{5})(\d{4})/, '($1) $2-$3');
                } else if (value.length >= 7) {
                    value = value.replace(/(\d{2})(\d{4})(\d{0,4})/, '($1) $2-$3');
                } else if (value.length >= 3) {
                    value = value.replace(/(\d{2})(\d{0,5})/, '($1) $2');
                }
                
                e.target.value = value;
            });
        }
        
        // Cálculo automático do IMC
        const heightInput = document.getElementById('height');
        const weightInput = document.getElementById('weight');
        
        function updateIMC() {
            const height = parseFloat(heightInput.value);
            const weight = parseFloat(weightInput.value);
            
            if (height && weight && height > 0) {
                const heightM = height / 100;
                const imc = weight / (heightM * heightM);
                
                // Atualizar display do IMC se existir
                const imcDisplay = document.querySelector('.imc-value');
                if (imcDisplay) {
                    imcDisplay.textContent = imc.toFixed(1);
                }
            }
        }
        
        if (heightInput && weightInput) {
            heightInput.addEventListener('input', updateIMC);
            weightInput.addEventListener('input', updateIMC);
        }
    });
}

// Utilitários globais para todas as páginas
window.utils = {
    debounce: function(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    },
    
    throttle: function(func, limit) {
        let inThrottle;
        return function() {
            const args = arguments;
            const context = this;
            if (!inThrottle) {
                func.apply(context, args);
                inThrottle = true;
                setTimeout(() => inThrottle = false, limit);
            }
        };
    },
    
    copyToClipboard: function(text) {
        if (navigator.clipboard) {
            return navigator.clipboard.writeText(text);
        } else {
            // Fallback para browsers mais antigos
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
            return Promise.resolve();
        }
    }
};


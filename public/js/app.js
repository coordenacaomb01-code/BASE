// Sistema de navegação e interface
class SistemaUI {
    constructor() {
        this.sidebarCollapsed = false;
        this.isMobile = window.innerWidth <= 768;
        this.init();
    }

    init() {
        this.bindEvents();
        this.checkMobile();
        this.loadSidebarState();
    }

    bindEvents() {
        // Menu toggle
        const menuToggle = document.querySelector('.menu-toggle');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => this.toggleSidebar());
        }

        // Window resize
        window.addEventListener('resize', () => this.handleResize());

        // Sidebar overlay (mobile)
        const overlay = document.querySelector('.sidebar-overlay');
        if (overlay) {
            overlay.addEventListener('click', () => this.closeMobileSidebar());
        }

        // Escape key to close mobile sidebar
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.isMobile) {
                this.closeMobileSidebar();
            }
        });

        // Active menu item
        this.setActiveMenuItem();
        
        // Menu hierárquico
        this.initHierarchicalMenu();
        
        // User dropdown
        this.initUserDropdown();
    }

    toggleSidebar() {
        if (this.isMobile) {
            this.toggleMobileSidebar();
        } else {
            this.toggleDesktopSidebar();
        }
    }

    toggleDesktopSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const header = document.querySelector('.header');
        const mainContent = document.querySelector('.main-content');

        this.sidebarCollapsed = !this.sidebarCollapsed;

        if (this.sidebarCollapsed) {
            sidebar.classList.add('collapsed');
            header.classList.remove('sidebar-expanded');
            header.classList.add('sidebar-collapsed');
            mainContent.classList.add('sidebar-collapsed');
        } else {
            sidebar.classList.remove('collapsed');
            header.classList.remove('sidebar-collapsed');
            header.classList.add('sidebar-expanded');
            mainContent.classList.remove('sidebar-collapsed');
        }

        // Salvar estado no localStorage
        localStorage.setItem('sidebarCollapsed', this.sidebarCollapsed);
    }

    toggleMobileSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.querySelector('.sidebar-overlay');

        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('active');
    }

    closeMobileSidebar() {
        const sidebar = document.querySelector('.sidebar');
        const overlay = document.querySelector('.sidebar-overlay');

        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('active');
    }

    handleResize() {
        const wasMobile = this.isMobile;
        this.isMobile = window.innerWidth <= 768;

        // Se mudou de mobile para desktop ou vice-versa
        if (wasMobile !== this.isMobile) {
            this.checkMobile();
        }
    }

    checkMobile() {
        const sidebar = document.querySelector('.sidebar');
        const header = document.querySelector('.header');
        const mainContent = document.querySelector('.main-content');
        const overlay = document.querySelector('.sidebar-overlay');

        if (this.isMobile) {
            // Mobile: resetar classes de desktop
            sidebar.classList.remove('collapsed');
            header.classList.remove('sidebar-collapsed', 'sidebar-expanded');
            mainContent.classList.remove('sidebar-collapsed');
            this.closeMobileSidebar();
        } else {
            // Desktop: aplicar estado salvo
            sidebar.classList.remove('mobile-open');
            overlay.classList.remove('active');
            this.loadSidebarState();
        }
    }

    loadSidebarState() {
        if (!this.isMobile) {
            const saved = localStorage.getItem('sidebarCollapsed');
            if (saved !== null) {
                this.sidebarCollapsed = saved === 'true';
                if (this.sidebarCollapsed) {
                    this.toggleDesktopSidebar();
                } else {
                    // Garantir estado expandido
                    const sidebar = document.querySelector('.sidebar');
                    const header = document.querySelector('.header');
                    const mainContent = document.querySelector('.main-content');
                    
                    sidebar.classList.remove('collapsed');
                    header.classList.add('sidebar-expanded');
                    mainContent.classList.remove('sidebar-collapsed');
                }
            }
        }
    }

    setActiveMenuItem() {
        const currentPath = window.location.pathname;
        const navLinks = document.querySelectorAll('.nav-link');

        navLinks.forEach(link => {
            link.classList.remove('active');
            
            const href = link.getAttribute('href');
            if (href && currentPath.includes(href.replace(/^.*\/public/, ''))) {
                link.classList.add('active');
                
                // Se é um submenu, expandir o grupo pai
                const navGroup = link.closest('.nav-group');
                if (navGroup) {
                    navGroup.classList.add('expanded');
                    const header = navGroup.querySelector('.nav-group-header');
                    if (header) {
                        header.classList.add('active');
                    }
                }
            }
        });
    }

    initHierarchicalMenu() {
        const navHeaders = document.querySelectorAll('.nav-group-header');
        
        navHeaders.forEach(header => {
            header.addEventListener('click', () => {
                const navGroup = header.closest('.nav-group');
                const isExpanded = navGroup.classList.contains('expanded');
                
                // Fechar outros grupos (opcional - remova se quiser múltiplos abertos)
                navHeaders.forEach(otherHeader => {
                    const otherGroup = otherHeader.closest('.nav-group');
                    if (otherGroup !== navGroup) {
                        otherGroup.classList.remove('expanded');
                        otherHeader.classList.remove('active');
                    }
                });
                
                // Toggle do grupo atual
                if (isExpanded) {
                    navGroup.classList.remove('expanded');
                    header.classList.remove('active');
                } else {
                    navGroup.classList.add('expanded');
                    header.classList.add('active');
                }
            });
        });
    }

    initUserDropdown() {
        const userInfo = document.querySelector('.user-info');
        const userDropdown = document.getElementById('userDropdown');
        
        if (userInfo && userDropdown) {
            // Toggle dropdown
            userInfo.addEventListener('click', (e) => {
                e.stopPropagation();
                userDropdown.classList.toggle('show');
            });
            
            // Fechar dropdown ao clicar fora
            document.addEventListener('click', (e) => {
                if (!userDropdown.contains(e.target) && !userInfo.contains(e.target)) {
                    userDropdown.classList.remove('show');
                }
            });
            
            // Fechar dropdown com ESC
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    userDropdown.classList.remove('show');
                }
            });
        }
    }
}

// Utilitários gerais
class Utils {
    // Mostrar/esconder loading
    static showLoading() {
        // Implementar loading spinner se necessário
    }

    static hideLoading() {
        // Esconder loading spinner
    }

    // Confirmar ação
    static confirm(message, callback) {
        if (confirm(message)) {
            callback();
        }
    }

    // Mostrar notificação
    static notify(message, type = 'info') {
        // Implementar sistema de notificações toast se necessário
        console.log(`${type.toUpperCase()}: ${message}`);
    }

    // Validar formulário
    static validateForm(formId) {
        const form = document.getElementById(formId);
        if (!form) return false;

        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('error');
                isValid = false;
            } else {
                field.classList.remove('error');
            }
        });

        return isValid;
    }

    // Formatear números
    static formatNumber(num) {
        return new Intl.NumberFormat('pt-BR').format(num);
    }

    // Formatear data
    static formatDate(date) {
        return new Intl.DateTimeFormat('pt-BR').format(new Date(date));
    }
}

// Inicializar quando DOM estiver pronto
document.addEventListener('DOMContentLoaded', () => {
    // Criar instância da UI
    window.sistemaUI = new SistemaUI();

    // Adicionar overlay para mobile se não existir
    if (!document.querySelector('.sidebar-overlay')) {
        const overlay = document.createElement('div');
        overlay.className = 'sidebar-overlay';
        document.body.appendChild(overlay);
    }

    // Interceptar links de navegação para adicionar animações
    const navLinks = document.querySelectorAll('.nav-link');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            // Adicionar classe ativa temporariamente para feedback visual
            this.style.transform = 'scale(0.95)';
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });

    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }, 5000);
    });
});
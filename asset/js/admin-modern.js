// T-Store Admin Modern JavaScript

(function() {
    'use strict';

    // Sidebar toggle for mobile
    var sidebarToggle = document.getElementById('sidebarToggle');
    var adminSidebar = document.getElementById('adminSidebar');
    var sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('active');
        });
    }

    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function() {
            adminSidebar.classList.remove('open');
            sidebarOverlay.classList.remove('active');
        });
    }

    // Treeview submenu toggle
    function toggleTreeview(menuId) {
        var sub = document.getElementById(menuId + 'Sub');
        var arrow = document.getElementById(menuId).querySelector('.arrow');
        var isOpen = sub.style.display === 'block';
        
        // Close all other submenus
        document.querySelectorAll('.treeview-menu').forEach(function(el) {
            el.style.display = 'none';
        });
        document.querySelectorAll('.arrow').forEach(function(el) {
            el.style.transform = 'rotate(0deg)';
        });
        
        if (!isOpen) {
            sub.style.display = 'block';
            arrow.style.transform = 'rotate(90deg)';
        }
    }

    // Expose to global for inline onclick handlers
    window.toggleTreeview = toggleTreeview;

    // Close sidebar on resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 1024) {
            adminSidebar.classList.remove('open');
            sidebarOverlay.classList.remove('active');
        }
    });

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.style.display = 'none';
            }, 500);
        });
    }, 5000);

    // Confirm actions via data-confirm (satu mekanisme saja, jangan digabung onclick inline)
    var deleteLinks = document.querySelectorAll('[data-confirm]');
    deleteLinks.forEach(function(link) {
        link.addEventListener('click', function(e) {
            if (!confirm(link.getAttribute('data-confirm'))) {
                e.preventDefault();
            }
        });
    });

    // Search functionality
    var searchInput = document.getElementById('adminSearch');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            var term = this.value.toLowerCase();
            var rows = document.querySelectorAll('.admin-table tbody tr');
            rows.forEach(function(row) {
                var text = row.textContent.toLowerCase();
                if (text.indexOf(term) > -1) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }

    // Format currency inputs — hanya untuk input teks. Input type="number" JANGAN
    // diformat: "30.000" pada type=number dibaca browser sebagai desimal 30
    // dan tampil sebagai "30,000" sehingga angka ribuan berubah menjadi 30.
    function normalizeNumber(val) {
        val = String(val).trim();
        if (/^-?\d{1,3}(\.\d{3})+(,\d+)?$/.test(val)) {
            return val.replace(/\./g, '').replace(',', '.');
        }
        if (/^-?\d+,\d+$/.test(val)) {
            return val.replace(',', '.');
        }
        return val;
    }
    var currencyInputs = document.querySelectorAll('input[name*="subsidi"], input[name*="potongan"], input[name*="nilai"], input[name*="minimum"], input[name*="kuota"], input[name*="harga"]');
    currencyInputs.forEach(function(input) {
        if (input.type === 'number') { return; }
        input.addEventListener('blur', function() {
            var normalized = normalizeNumber(this.value);
            if (/^\d+$/.test(normalized)) {
                this.value = parseInt(normalized, 10).toLocaleString('id-ID');
            } else if (normalized !== '') {
                this.value = normalized;
            }
        });
        var form = input.form;
        if (form && !form.dataset.currencyStripBound) {
            form.dataset.currencyStripBound = '1';
            form.addEventListener('submit', function() {
                currencyInputs.forEach(function(inp) {
                    if (inp.form === form && inp.type !== 'number') {
                        inp.value = normalizeNumber(inp.value);
                    }
                });
            });
        }
    });

})();

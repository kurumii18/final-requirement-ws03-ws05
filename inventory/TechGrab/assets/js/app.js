document.addEventListener('DOMContentLoaded', () => {
    const tabButtons = document.querySelectorAll('[data-tab-button]');
    if (tabButtons.length) {
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const target = button.dataset.tabButton;
                document.querySelectorAll('[data-tab-panel]').forEach(panel => {
                    panel.hidden = panel.dataset.tabPanel !== target;
                });
                tabButtons.forEach(btn => btn.classList.toggle('active', btn === button));
            });
        });
    }

    const searchInput = document.getElementById('inventory-search');
    const inventoryTable = document.getElementById('inventory-table');
    if (searchInput && inventoryTable) {
        searchInput.addEventListener('input', () => {
            const query = searchInput.value.toLowerCase();
            inventoryTable.querySelectorAll('tbody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    document.querySelectorAll('.reset-password-button').forEach(button => {
        button.addEventListener('click', () => {
            const hash = button.dataset.userHash || button.getAttribute('data-user-hash');
            if (!hash) {
                return;
            }
            const password = prompt('Enter a new password for this user:');
            if (!password) {
                return;
            }
            const form = document.getElementById('password-reset-form');
            if (!form) {
                return;
            }
            form.querySelector('[name="user_hash"]').value = hash;
            form.querySelector('[name="new_password"]').value = password;
            form.submit();
        });
    });
});
